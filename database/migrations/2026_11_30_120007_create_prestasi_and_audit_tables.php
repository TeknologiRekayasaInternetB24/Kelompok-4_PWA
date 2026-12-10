<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lomba_id')->constrained('lomba')->restrictOnDelete();
            $table->foreignId('tim_id')->nullable()->constrained('tim')->restrictOnDelete();
            $table->string('judul_karya', 200)->nullable();
            $table->string('peringkat', 60);
            $table->smallInteger('tahun')->index();
            $table->string('bukti_path', 255)->nullable();
            $table->boolean('ditampilkan')->default(false);
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('aksi', 60)->index();
            $table->string('subjek_type', 100)->nullable();
            $table->unsignedBigInteger('subjek_id')->nullable();
            $table->jsonb('detail')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestampTz('created_at')->useCurrent()->index();

            $table->index(['subjek_type', 'subjek_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('prestasi');
    }
};
