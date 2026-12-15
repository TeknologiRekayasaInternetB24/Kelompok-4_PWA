<?php

use App\Enums\Peran;

/*
| Matriks akses RBAC.md Â§8
*/
$area = [
    '/mahasiswa' => ['mahasiswa'],
    '/mahasiswa/tim' => ['mahasiswa'],
    '/mahasiswa/pendaftaran' => ['mahasiswa'],
    '/mahasiswa/bimbingan' => ['mahasiswa'],
    '/dosen' => ['dosen'],
    '/dosen/tim' => ['dosen'],
    '/dosen/draf' => ['dosen'],
    '/dosen/bimbingan' => ['dosen'],
    '/dosen/pendaftaran' => ['dosen'],
    '/admin' => ['admin', 'super_admin'],
    '/admin/lomba' => ['admin', 'super_admin'],
    '/admin/agenda' => ['admin', 'super_admin'],
    '/admin/bidang' => ['admin', 'super_admin'],
    '/admin/pengumuman' => ['admin', 'super_admin'],
    '/admin/pengguna' => ['admin', 'super_admin'],
    '/admin/pendaftaran' => ['admin', 'super_admin'],
    '/admin/tim' => ['admin', 'super_admin'],
    '/admin/log' => ['admin', 'super_admin'],
    '/admin/pengaturan' => ['super_admin'],
];

it('mengalihkan tamu ke login', function (string $url) {
    $this->get($url)->assertRedirect(route('login'));
})->with(array_keys($area));

it('menerapkan matriks akses per peran', function (string $url, array $boleh) {
    foreach (Peran::cases() as $peran) {
        $this->actingAs(buatPengguna($peran))
            ->get($url)
            ->assertStatus(in_array($peran->value, $boleh, true) ? 200 : 403);
    }
})->with(collect($area)->map(fn ($boleh, $url) => [$url, $boleh])->values()->all());

it('membuka halaman publik tanpa login', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/', '/lomba', '/kalender', '/login', '/register', '/lupa-password']);

it('membuka halaman profil untuk semua peran', function (Peran $peran) {
    $this->actingAs(buatPengguna($peran))->get(route('profil.edit'))->assertOk();
})->with(Peran::cases());
