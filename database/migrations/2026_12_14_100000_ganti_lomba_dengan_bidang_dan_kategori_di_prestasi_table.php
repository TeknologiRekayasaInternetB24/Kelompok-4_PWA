<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * @fitur Prestasi dicatat per bidang dan kategori resmi, tidak bergantung pada lomba di katalog.
 * Data lama dipertahankan: bidang diambil dari lombanya dan nama lomba menjadi kategori.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prestasi', function (Blueprint $table) {
            $table->foreignId('bidang_id')->nullable()->after('id')->constrained('bidang_lomba')->restrictOnDelete();
            $table->string('kategori', 120)->nullable()->after('bidang_id');
        });

        DB::table('prestasi')
            ->join('lomba', 'lomba.id', '=', 'prestasi.lomba_id')
            ->get(['prestasi.id', 'lomba.bidang_id', 'lomba.nama'])
            ->each(fn (object $p) => DB::table('prestasi')->where('id', $p->id)->update([
                'bidang_id' => $p->bidang_id,
                'kategori' => mb_substr($p->nama, 0, 120),
            ]));

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('lomba_id');
        });
        Schema::table('prestasi', function (Blueprint $table) {
            $table->unsignedBigInteger('bidang_id')->nullable(false)->change();
        });
    }

    /**
     * `lomba_id` diisi lomba yang namanya sama dengan kategori, atau lomba pertama di bidang itu bila tidak ada yang cocok.
     */
    public function down(): void
    {
        Schema::table('prestasi', function (Blueprint $table) {
            $table->foreignId('lomba_id')->nullable()->after('id')->constrained('lomba')->restrictOnDelete();
        });

        DB::table('prestasi')->get(['id', 'bidang_id', 'kategori'])->each(function (object $p): void {
            $lomba = DB::table('lomba')->where('bidang_id', $p->bidang_id)->orderBy('id')->get(['id', 'nama']);
            DB::table('prestasi')->where('id', $p->id)->update(['lomba_id' => ($lomba->firstWhere('nama', $p->kategori) ?? $lomba->first())?->id]);
        });

        Schema::table('prestasi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bidang_id');
            $table->dropColumn('kategori');
        });
    }
};
