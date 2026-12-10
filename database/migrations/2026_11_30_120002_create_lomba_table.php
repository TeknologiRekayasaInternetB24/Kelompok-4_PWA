<?php

use App\Enums\LombaStatus;
use App\Support\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lomba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bidang_id')->index()->constrained('bidang_lomba')->restrictOnDelete();
            $table->string('nama', 200);
            $table->string('slug', 220)->unique();
            $table->string('penyelenggara', 150)->nullable();
            $table->string('jenjang', 50)->nullable();
            $table->smallInteger('tahun')->index();
            $table->text('deskripsi');
            $table->text('syarat')->nullable();
            $table->text('panduan')->nullable();
            $table->string('link_resmi', 255)->nullable();
            $table->jsonb('atribut')->nullable();
            $table->string('status', 20)->default(LombaStatus::Draf->value);
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['bidang_id', 'status']);
        });

        SchemaHelper::checkIn('lomba', 'status', LombaStatus::values());

        Schema::create('tahapan_lomba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lomba_id')->index()->constrained('lomba')->cascadeOnDelete();
            $table->string('nama_tahap', 120);
            $table->date('mulai')->index();
            $table->date('selesai')->nullable();
            $table->boolean('is_tenggat')->default(false);
            $table->smallInteger('urutan')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestampsTz();

            $table->index(['lomba_id', 'urutan']);
        });

        SchemaHelper::check('tahapan_lomba', 'tahapan_lomba_rentang_check', 'selesai IS NULL OR selesai >= mulai');
    }

    public function down(): void
    {
        Schema::dropIfExists('tahapan_lomba');
        Schema::dropIfExists('lomba');
    }
};
