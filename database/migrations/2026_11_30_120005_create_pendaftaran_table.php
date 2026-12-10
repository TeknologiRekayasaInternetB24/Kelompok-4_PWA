<?php

use App\Enums\PendaftaranStatus;
use App\Support\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->constrained('tim')->restrictOnDelete();
            $table->foreignId('lomba_id')->constrained('lomba')->restrictOnDelete();
            $table->string('status', 20)->default(PendaftaranStatus::Draf->value);
            $table->text('catatan')->nullable();
            $table->timestampTz('diajukan_pada')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('diverifikasi_pada')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['lomba_id', 'status']);
        });

        SchemaHelper::uniqueActive('pendaftaran', ['tim_id', 'lomba_id']);
        SchemaHelper::checkIn('pendaftaran', 'status', PendaftaranStatus::values());

        Schema::create('berkas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->index()->constrained('pendaftaran')->restrictOnDelete();
            $table->string('jenis', 50);
            $table->string('nama_asli', 255);
            $table->string('path', 255);
            $table->string('mime', 100);
            $table->bigInteger('ukuran');
            $table->foreignId('diunggah_oleh')->constrained('users')->restrictOnDelete();
            $table->timestampsTz();
            $table->softDeletesTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas');
        Schema::dropIfExists('pendaftaran');
    }
};
