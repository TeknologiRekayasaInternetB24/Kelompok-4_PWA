<?php

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Support\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('nim_nip', 30)->nullable()->unique();
            $table->string('peran_diminta', 20);
            $table->string('status_akun', 20)->default(StatusAkun::Menunggu->value)->index();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestampTz('disetujui_pada')->nullable();
            $table->rememberToken();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        SchemaHelper::checkIn('users', 'status_akun', StatusAkun::values());
        SchemaHelper::checkIn('users', 'peran_diminta', [Peran::Mahasiswa->value, Peran::Dosen->value]);

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
