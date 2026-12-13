<?php

use App\Enums\Peran;
use App\Models\AuditLog;
use App\Models\Pengaturan;
use App\Services\PengaturanService;

/**
 * @fitur Pengaturan sistem (Super Admin)
 */
function isianPengaturan(array $ubah = []): array
{
    $service = app(PengaturanService::class);
    $isian = [];
    foreach ($service->nilai() as $kunci => $nilai) {
        $isian[$service->namaField($kunci)] = is_bool($nilai) ? (int) $nilai : $nilai;
    }

    return array_merge($isian, $ubah);
}

it('hanya bisa dibuka super admin', function (Peran $peran, int $status) {
    $this->actingAs(buatPengguna($peran))->get(route('admin.pengaturan.index'))->assertStatus($status);
})->with([
    'super admin' => [Peran::SuperAdmin, 200],
    'admin' => [Peran::Admin, 403],
    'mahasiswa' => [Peran::Mahasiswa, 403],
]);

it('menyimpan pengaturan yang berubah, langsung berlaku, dan tercatat di log', function () {
    $super = buatPengguna(Peran::SuperAdmin);

    $this->actingAs($super)
        ->put(route('admin.pengaturan.update'), isianPengaturan(['tim__max_anggota' => 7, 'berkas__maks_mb' => 5]))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Pengaturan::find('tim.max_anggota')->nilai)->toBe('7')
        ->and(config('aksara.tim.max_anggota'))->toBe(7)
        ->and(config('aksara.berkas.maks_kb'))->toBe(5 * 1024)
        ->and(Pengaturan::count())->toBe(2)
        ->and(AuditLog::where('aksi', 'pengaturan.diubah')->first()->detail)->toHaveKey('tim.max_anggota');
});

it('menerapkan nilai tersimpan ke config saat aplikasi menyala', function () {
    Pengaturan::create(['kunci' => 'keamanan.sesi_menit', 'nilai' => '45']);
    Pengaturan::create(['kunci' => 'privasi.foto_profil', 'nilai' => '0']);

    app(PengaturanService::class)->terapkan();

    expect(config('session.lifetime'))->toBe(45)
        ->and(config('aksara.privasi.foto_profil'))->toBeFalse();
});

it('menolak nilai di luar batas', function () {
    $this->actingAs(buatPengguna(Peran::SuperAdmin))
        ->put(route('admin.pengaturan.update'), isianPengaturan(['keamanan__password_min' => 4]))
        ->assertSessionHasErrors('keamanan__password_min');

    expect(Pengaturan::count())->toBe(0);
});

it('memakai panjang minimal password dari pengaturan saat registrasi', function () {
    config(['aksara.keamanan.password_min' => 12]);

    $this->post('/register', [
        'nama' => 'Dosen Baru', 'email' => 'dosen@pens.ac.id', 'nim_nip' => '1977', 'peran_diminta' => 'dosen',
        'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
    ])->assertSessionHasErrors('password');
});

it('menutup permintaan akun saat registrasi dimatikan', function () {
    config(['aksara.akun.registrasi_dibuka' => false]);

    $this->get('/register')->assertOk()->assertSee('Penerimaan akun baru sedang ditutup');
    $this->post('/register', [
        'nama' => 'Dosen Baru', 'email' => 'dosen@pens.ac.id', 'nim_nip' => '1977', 'peran_diminta' => 'dosen',
        'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
    ])->assertRedirect(route('register'));

    $this->assertDatabaseMissing('users', ['email' => 'dosen@pens.ac.id']);
});

it('mengeluarkan sesi pengguna lain dengan mengganti remember token', function () {
    $super = buatPengguna(Peran::SuperAdmin);
    $lain = buatPengguna(Peran::Mahasiswa, ['remember_token' => 'token-lama']);

    $this->actingAs($super)->post(route('admin.pengaturan.sesi'))->assertSessionHas('success');

    expect($lain->fresh()->remember_token)->not->toBe('token-lama')
        ->and(AuditLog::where('aksi', 'pengaturan.sesi_dikeluarkan')->exists())->toBeTrue();
});

it('membersihkan log aktivitas yang melewati masa simpan', function () {
    config(['aksara.privasi.log_simpan_hari' => 30]);
    $lama = AuditLog::create(['aksi' => 'contoh.lama']);
    $lama->forceFill(['created_at' => now()->subDays(31)])->save();
    AuditLog::create(['aksi' => 'contoh.baru']);

    $this->artisan('aksara:bersihkan-log')->assertSuccessful();

    expect(AuditLog::where('aksi', 'contoh.lama')->exists())->toBeFalse()
        ->and(AuditLog::where('aksi', 'contoh.baru')->exists())->toBeTrue();
});
