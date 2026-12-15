<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * @fitur Lomba dicatat per bidang dan kategori resmi. Pada data lama, nama lomba menjadi kategorinya
 * sampai admin memilih kategori resmi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lomba', function (Blueprint $table) {
            $table->string('kategori', 200)->nullable()->after('bidang_id');
        });

        DB::table('lomba')->update(['kategori' => DB::raw('nama')]);
    }

    public function down(): void
    {
        Schema::table('lomba', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
