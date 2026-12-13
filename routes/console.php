<?php

use App\Services\PengaturanService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
 * @fitur Pengaturan > Privasi: hapus log aktivitas yang melewati masa simpan.
 * Dijalankan otomatis setiap hari lewat scheduler (php artisan schedule:work).
 */
Artisan::command('aksara:bersihkan-log', function (PengaturanService $pengaturan) {
    $this->info($pengaturan->bersihkanLog().' log aktivitas lama dihapus.');
})->purpose('Hapus log aktivitas yang lebih tua dari masa simpan di Pengaturan');

Schedule::command('aksara:bersihkan-log')->daily();
