<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penulis_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('lomba_id')->nullable()->constrained('lomba')->restrictOnDelete();
            $table->string('judul', 200);
            $table->text('isi');
            $table->timestampTz('terbit_pada')->nullable()->index();
            $table->boolean('disematkan')->default(false);
            $table->timestampsTz();
            $table->softDeletesTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
