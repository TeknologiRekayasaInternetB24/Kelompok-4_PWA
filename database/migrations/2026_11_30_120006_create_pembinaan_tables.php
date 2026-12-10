<?php

use App\Enums\BimbinganStatus;
use App\Enums\BimbinganTipe;
use App\Enums\StatusReview;
use App\Enums\UmpanBalikStatus;
use App\Support\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bimbingan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->index()->constrained('tim')->restrictOnDelete();
            $table->foreignId('dosen_id')->constrained('users')->restrictOnDelete();
            $table->timestampTz('jadwal')->index();
            $table->string('tipe', 20);
            $table->string('lokasi_atau_link', 255)->nullable();
            $table->string('status', 20)->default(BimbinganStatus::Dijadwalkan->value);
            $table->text('catatan')->nullable();
            $table->timestampsTz();
        });

        SchemaHelper::checkIn('bimbingan', 'tipe', BimbinganTipe::values());
        SchemaHelper::checkIn('bimbingan', 'status', BimbinganStatus::values());

        Schema::create('draf', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->constrained('tim')->restrictOnDelete();
            $table->foreignId('bimbingan_id')->nullable()->constrained('bimbingan')->restrictOnDelete();
            $table->smallInteger('versi');
            $table->string('judul', 200);
            $table->string('nama_asli', 255);
            $table->string('path', 255);
            $table->string('mime', 100);
            $table->bigInteger('ukuran');
            $table->foreignId('diunggah_oleh')->constrained('users')->restrictOnDelete();
            $table->string('status_review', 20)->default(StatusReview::Menunggu->value);
            $table->timestampsTz();

            $table->unique(['tim_id', 'versi']);
        });

        SchemaHelper::checkIn('draf', 'status_review', StatusReview::values());

        Schema::create('umpan_balik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('draf_id')->index()->constrained('draf')->restrictOnDelete();
            $table->foreignId('dosen_id')->constrained('users')->restrictOnDelete();
            $table->text('isi');
            $table->string('status', 20);
            $table->timestampsTz();
        });

        SchemaHelper::checkIn('umpan_balik', 'status', UmpanBalikStatus::values());
    }

    public function down(): void
    {
        Schema::dropIfExists('umpan_balik');
        Schema::dropIfExists('draf');
        Schema::dropIfExists('bimbingan');
    }
};
