<?php

use App\Enums\PeranTim;
use App\Enums\StatusUndangan;
use App\Enums\TimStatus;
use App\Support\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tim', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->foreignId('bidang_id')->constrained('bidang_lomba')->restrictOnDelete();
            $table->foreignId('ketua_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('dosen_pembimbing_id')->nullable()->index()->constrained('users')->restrictOnDelete();
            $table->string('status', 20)->default(TimStatus::Aktif->value);
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        SchemaHelper::uniqueActive('tim', ['bidang_id', 'nama']);
        SchemaHelper::checkIn('tim', 'status', TimStatus::values());

        Schema::create('anggota_tim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->constrained('tim')->cascadeOnDelete();
            $table->foreignId('user_id')->index()->constrained('users')->restrictOnDelete();
            $table->string('peran_tim', 20);
            $table->string('status_undangan', 20)->default(StatusUndangan::Menunggu->value);
            $table->timestampsTz();

            $table->unique(['tim_id', 'user_id']);
        });

        SchemaHelper::checkIn('anggota_tim', 'peran_tim', PeranTim::values());
        SchemaHelper::checkIn('anggota_tim', 'status_undangan', StatusUndangan::values());
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_tim');
        Schema::dropIfExists('tim');
    }
};
