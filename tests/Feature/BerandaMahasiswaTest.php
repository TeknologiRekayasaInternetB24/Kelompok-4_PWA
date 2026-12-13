<?php

use App\Enums\Peran;
use App\Models\Lomba;
use App\Models\TahapanLomba;

/*
| Beranda mahasiswa: perkenalan + data diri, teks berjalan & timeline 12 bulan, dan status.
*/

it('menyapa mahasiswa dengan program studi dan angkatannya', function () {
    $mahasiswa = buatPengguna(Peran::Mahasiswa, ['nama' => 'Siti Aminah', 'program_studi' => 'D4 Teknik Informatika', 'angkatan' => 2022]);

    $this->actingAs($mahasiswa)->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Siti')
        ->assertSee('D4 Teknik Informatika')
        ->assertSee('Angkatan 2022')
        ->assertSee('Kampus Tradisi Juara')
        ->assertDontSee('Lengkapi program studi');
});

it('mengajak melengkapi data diri bila prodi atau angkatan kosong', function () {
    $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Lengkapi program studi');
});

it('menampilkan tenggat terdekat dan timeline dua belas bulan', function () {
    $lomba = Lomba::factory()->create(['nama' => 'Gemastik Nasional']);
    TahapanLomba::factory()->for($lomba)->tenggat()->create(['nama_tahap' => 'Batas Proposal', 'mulai' => now()->addDays(3)]);

    $response = $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSee('Tenggat terdekat')
        ->assertSee('Batas Proposal')
        ->assertSee('Gemastik Nasional')
        ->assertSee('Jeda teks berjalan');

    $response->assertSee(now()->translatedFormat('F'))
        ->assertSee(now()->addMonths(11)->translatedFormat('F').' <span class="text-muted">'.now()->addMonths(11)->year, false);
});

it('menampilkan empat ringkasan status dan detailnya', function () {
    $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['Tim diikuti', 'Pendaftaran lomba', 'Lolos verifikasi internal', 'Bimbingan terjadwal'])
        ->assertSee('Lihat semua status')
        ->assertSeeInOrder(['Tim yang diikuti', 'Status pendaftaran', 'Verifikasi lolos internal', 'Bimbingan terjadwal']);
});

it('menyimpan program studi dan angkatan dari halaman profil', function () {
    $mahasiswa = buatPengguna(Peran::Mahasiswa);

    $this->actingAs($mahasiswa)->put(route('profil.update'), [
        'nama' => $mahasiswa->nama,
        'email' => $mahasiswa->email,
        'program_studi' => 'D4 Sains Data Terapan',
        'angkatan' => 2023,
    ])->assertSessionHasNoErrors();

    expect($mahasiswa->fresh())
        ->program_studi->toBe('D4 Sains Data Terapan')
        ->angkatan->toBe(2023);
});

it('menolak angkatan di luar rentang wajar', function () {
    $mahasiswa = buatPengguna(Peran::Mahasiswa);

    $this->actingAs($mahasiswa)->put(route('profil.update'), [
        'nama' => $mahasiswa->nama,
        'email' => $mahasiswa->email,
        'angkatan' => 1990,
    ])->assertSessionHasErrors('angkatan');
});
