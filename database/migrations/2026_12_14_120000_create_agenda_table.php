<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * @fitur Agenda AKSARA yang dikelola admin. `mulai` terisi bila tanggalnya pasti, `bulan` (tanggal 1) bila baru
 * diketahui bulannya. Keduanya kosong berarti jadwalnya menyusul.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->date('mulai')->nullable()->index();
            $table->date('selesai')->nullable();
            $table->date('bulan')->nullable()->index();
            $table->string('waktu', 60)->nullable();
            $table->timestampsTz();
        });

        Schema::create('agenda_bidang', function (Blueprint $table) {
            $table->foreignId('agenda_id')->constrained('agenda')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidang_lomba')->restrictOnDelete();
            $table->primary(['agenda_id', 'bidang_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_bidang');
        Schema::dropIfExists('agenda');
    }
};
