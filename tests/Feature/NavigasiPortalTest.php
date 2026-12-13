<?php

use App\Enums\Peran;
use App\Models\User;

/*
| Header portal (components/nav-portal) untuk Mahasiswa & Dosen; Admin tetap memakai sidebar.
*/

it('menampilkan header portal mahasiswa di beranda dan halaman publik', function (string $url) {
    $this->actingAs(buatPengguna(Peran::Mahasiswa))
        ->get($url)
        ->assertOk()
        ->assertSee('Navigasi Mahasiswa')
        ->assertSeeInOrder(['Beranda', 'Lomba', 'Tim Saya', 'Pendaftaran', 'Bimbingan'])
        ->assertSee('Katalog Lomba')
        ->assertDontSee('Minta Akun');
})->with(['/mahasiswa', '/lomba', '/kalender']);

it('menampilkan header portal dosen dengan dropdown bimbingan', function () {
    $this->actingAs(buatPengguna(Peran::Dosen))
        ->get('/dosen')
        ->assertOk()
        ->assertSee('Navigasi Dosen')
        ->assertSeeInOrder(['Tim Binaan', 'Jadwal Bimbingan', 'Review Draf', 'Verifikasi Berkas']);
});

it('tetap memakai sidebar untuk admin', function () {
    $this->actingAs(buatPengguna(Peran::Admin))
        ->get('/admin')
        ->assertOk()
        ->assertSee('Log Aktivitas')
        ->assertDontSee('Navigasi Admin');
});

it('menyapa dengan nama panggilan tanpa gelar', function (string $nama, string $sapaan) {
    expect((new User)->forceFill(['nama' => $nama])->namaSapaan())->toBe($sapaan);
})->with([
    ['Siti Aminah', 'Siti'],
    ['Dr. Rina Pratiwi, S.T., M.T.', 'Rina'],
    ['Prof. Dr. Ir. Hendra Wijaya', 'Hendra'],
    ['Budi', 'Budi'],
]);
