<?php

use App\Support\SchemaHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bidang_lomba', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->text('deskripsi')->nullable();
            $table->char('warna', 7);
            $table->string('departemen_pj', 100)->nullable();
            $table->smallInteger('urutan')->default(0);
            $table->timestampsTz();
        });

        SchemaHelper::check('bidang_lomba', 'bidang_lomba_warna_check', "warna ~ '^#[0-9A-Fa-f]{6}$'");
    }

    public function down(): void
    {
        Schema::dropIfExists('bidang_lomba');
    }
};
