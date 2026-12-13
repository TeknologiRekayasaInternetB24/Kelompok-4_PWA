<?php

use App\Enums\AlasanHapusAkun;
use App\Support\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * @fitur Foto profil, KTM saat minta akun, dan hapus akun oleh Super Admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('nim_nip');
            $table->string('ktm_path')->nullable()->after('foto');
            $table->string('alasan_hapus', 30)->nullable()->after('deleted_at');
            $table->string('catatan_hapus', 255)->nullable()->after('alasan_hapus');
            $table->foreignId('dihapus_oleh')->nullable()->after('catatan_hapus')->constrained('users')->nullOnDelete();
        });

        SchemaHelper::check('users', 'users_alasan_hapus_check', 'alasan_hapus IS NULL OR alasan_hapus IN ('
            .implode(', ', array_map(fn (string $v): string => "'{$v}'", AlasanHapusAkun::values())).')');
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dihapus_oleh');
            $table->dropColumn(['foto', 'ktm_path', 'alasan_hapus', 'catatan_hapus']);
        });
    }
};
