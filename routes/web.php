<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dosen;
use App\Http\Controllers\FotoProfilController;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Publik;
use App\Http\Controllers\UnduhController;
use Illuminate\Support\Facades\Route;

/*
| Publik (tanpa login)
*/
Route::get('/', Publik\BerandaController::class)->name('beranda');
Route::get('/lomba', [Publik\LombaController::class, 'index'])->name('lomba.index');
Route::get('/lomba/{lomba}', [Publik\LombaController::class, 'show'])->name('lomba.show');
Route::get('/kalender', Publik\KalenderController::class)->name('kalender');
Route::get('/pengumuman', [Publik\PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{pengumuman}', [Publik\PengumumanController::class, 'show'])->name('pengumuman.show');
Route::get('/juara/{prestasi}/media', Publik\MediaPrestasiController::class)->name('prestasi.media');

/*
| Autentikasi
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:register');
    Route::get('/lupa-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'store'])->middleware('throttle:lupa-password')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
| Area terautentikasi
*/
Route::middleware(['auth', 'aktif', 'throttle:umum'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'password'])->name('profil.password');
    Route::put('/profil/foto', [FotoProfilController::class, 'update'])->middleware('throttle:unggah')->name('profil.foto.update');
    Route::delete('/profil/foto', [FotoProfilController::class, 'destroy'])->name('profil.foto.destroy');
    Route::get('/foto/{user}', [FotoProfilController::class, 'show'])->name('foto.show');

    Route::get('/berkas/{berkas}/unduh', [UnduhController::class, 'berkas'])->name('berkas.download');
    Route::get('/draf/{draf}/unduh', [UnduhController::class, 'draf'])->name('draf.download');

    /*
    | Mahasiswa
    */
    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/', Mahasiswa\DashboardController::class)->name('dashboard');

        Route::resource('tim', Mahasiswa\TimController::class)->only(['index', 'create', 'store', 'show', 'update']);
        Route::post('tim/{tim}/anggota', [Mahasiswa\AnggotaTimController::class, 'store'])->name('tim.anggota.store');
        Route::delete('tim/{tim}/anggota/{anggota}', [Mahasiswa\AnggotaTimController::class, 'destroy'])->name('tim.anggota.destroy');
        Route::post('undangan/{anggota}', [Mahasiswa\AnggotaTimController::class, 'respond'])->name('undangan.respond');

        Route::resource('pendaftaran', Mahasiswa\PendaftaranController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('pendaftaran/{pendaftaran}/ajukan', [Mahasiswa\PendaftaranController::class, 'submit'])->name('pendaftaran.submit');
        Route::post('pendaftaran/{pendaftaran}/berkas', [Mahasiswa\BerkasController::class, 'store'])->middleware('throttle:unggah')->name('pendaftaran.berkas.store');
        Route::delete('berkas/{berkas}', [Mahasiswa\BerkasController::class, 'destroy'])->name('berkas.destroy');

        Route::get('bimbingan', [Mahasiswa\BimbinganController::class, 'index'])->name('bimbingan.index');
        Route::post('tim/{tim}/draf', [Mahasiswa\BimbinganController::class, 'storeDraf'])->middleware('throttle:unggah')->name('draf.store');
    });

    /*
    | Dosen
    */
    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/', Dosen\DashboardController::class)->name('dashboard');

        Route::get('tim', [Dosen\TimController::class, 'index'])->name('tim.index');
        Route::get('tim/{tim}', [Dosen\TimController::class, 'show'])->name('tim.show');

        Route::get('draf', [Dosen\DrafController::class, 'index'])->name('draf.index');
        Route::get('draf/{draf}', [Dosen\DrafController::class, 'show'])->name('draf.show');
        Route::post('draf/{draf}/umpan-balik', [Dosen\DrafController::class, 'feedback'])->name('draf.feedback');

        Route::resource('bimbingan', Dosen\BimbinganController::class)->only(['index', 'create', 'store', 'edit', 'update']);

        Route::get('pendaftaran', [Dosen\PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('pendaftaran/{pendaftaran}', [Dosen\PendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::post('pendaftaran/{pendaftaran}/verifikasi', [Dosen\PendaftaranController::class, 'verify'])->name('pendaftaran.verify');
    });

    /*
    | Admin dan Super Admin
    */
    Route::middleware('role:admin|super_admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('bidang', Admin\BidangLombaController::class)->except('show')->parameters(['bidang' => 'bidang']);
        Route::post('lomba/ai/deskripsi', [Admin\LombaAiController::class, 'deskripsi'])->middleware('throttle:ai')->name('lomba.ai.deskripsi');
        Route::post('lomba/ai/jenjang', [Admin\LombaAiController::class, 'jenjang'])->middleware('throttle:ai')->name('lomba.ai.jenjang');
        Route::resource('lomba', Admin\LombaController::class);
        Route::post('lomba/{lomba}/tahapan', [Admin\TahapanLombaController::class, 'store'])->name('lomba.tahapan.store');
        Route::put('tahapan/{tahapan}', [Admin\TahapanLombaController::class, 'update'])->name('tahapan.update');
        Route::delete('tahapan/{tahapan}', [Admin\TahapanLombaController::class, 'destroy'])->name('tahapan.destroy');

        Route::resource('agenda', Admin\AgendaController::class)->except('show')->parameters(['agenda' => 'agenda']);
        Route::resource('pengumuman', Admin\PengumumanController::class)->except('show')->parameters(['pengumuman' => 'pengumuman']);
        Route::resource('prestasi', Admin\PrestasiController::class)->except('show')->parameters(['prestasi' => 'prestasi']);

        Route::get('pengguna', [Admin\PenggunaController::class, 'index'])->name('pengguna.index');
        Route::get('pengguna/{pengguna}/edit', [Admin\PenggunaController::class, 'edit'])->name('pengguna.edit');
        Route::put('pengguna/{pengguna}', [Admin\PenggunaController::class, 'update'])->name('pengguna.update');
        Route::post('pengguna/{pengguna}/setujui', [Admin\PenggunaController::class, 'approve'])->name('pengguna.approve');
        Route::post('pengguna/{pengguna}/tolak', [Admin\PenggunaController::class, 'reject'])->name('pengguna.reject');
        Route::get('pengguna/{pengguna}/ktm', [Admin\PenggunaController::class, 'ktm'])->name('pengguna.ktm');

        Route::get('pendaftaran', [Admin\PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('pendaftaran/ekspor', [Admin\PendaftaranController::class, 'export'])->name('pendaftaran.export');
        Route::get('pendaftaran/{pendaftaran}', [Admin\PendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::post('pendaftaran/{pendaftaran}/verifikasi', [Admin\PendaftaranController::class, 'verify'])->name('pendaftaran.verify');

        Route::get('tim', [Admin\TimController::class, 'index'])->name('tim.index');
        Route::get('tim/{tim}', [Admin\TimController::class, 'show'])->name('tim.show');
        Route::put('tim/{tim}/pembimbing', [Admin\TimController::class, 'assignPembimbing'])->name('tim.pembimbing');

        Route::get('log', Admin\LogController::class)->name('log.index');

        // @fitur Pengaturan sistem dan hapus akun: khusus Super Admin.
        Route::middleware('role:super_admin')->group(function () {
            Route::get('pengaturan', [Admin\PengaturanController::class, 'index'])->name('pengaturan.index');
            Route::put('pengaturan', [Admin\PengaturanController::class, 'update'])->name('pengaturan.update');
            Route::post('pengaturan/keluarkan-sesi', [Admin\PengaturanController::class, 'keluarkanSesi'])->name('pengaturan.sesi');
            Route::post('pengaturan/bersihkan-log', [Admin\PengaturanController::class, 'bersihkanLog'])->name('pengaturan.log');

            Route::delete('pengguna/{pengguna}', [Admin\PenggunaController::class, 'destroy'])->name('pengguna.destroy');
            Route::post('pengguna/{pengguna}/pulihkan', [Admin\PenggunaController::class, 'restore'])->withTrashed()->name('pengguna.restore');
        });
    });
});
