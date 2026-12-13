<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * @fitur Data diri mahasiswa (program studi dan angkatan) untuk sapaan di beranda mahasiswa.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('program_studi', 100)->nullable()->after('nim_nip');
            $table->unsignedSmallInteger('angkatan')->nullable()->after('program_studi');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['program_studi', 'angkatan']);
        });
    }
};
