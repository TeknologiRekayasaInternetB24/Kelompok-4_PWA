<?php

use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('mengarahkan pengguna aktif ke dashboard sesuai peran', function (Peran $peran, string $tujuan) {
    $user = buatPengguna($peran);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard'));

    $this->get(route('dashboard'))->assertRedirect(route($tujuan));
})->with([
    [Peran::Mahasiswa, 'mahasiswa.dashboard'],
    [Peran::Dosen, 'dosen.dashboard'],
    [Peran::Admin, 'admin.dashboard'],
    [Peran::SuperAdmin, 'admin.dashboard'],
]);

it('menolak login akun menunggu dan nonaktif', function (string $state) {
    $user = User::factory()->mahasiswa()->{$state}()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
})->with(['menunggu', 'nonaktif']);

it('tidak membedakan email tidak ada dan password salah', function () {
    $user = buatPengguna(Peran::Mahasiswa);

    $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
        ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
    $this->post('/login', ['email' => 'tidakada@contoh.test', 'password' => 'salah'])
        ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
});

it('membatasi laju percobaan login', function () {
    $user = buatPengguna(Peran::Mahasiswa);

    foreach (range(1, 5) as $i) {
        $this->post('/login', ['email' => $user->email, 'password' => 'salah']);
    }

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors(['email' => 'Terlalu banyak percobaan login. Coba lagi dalam 60 detik.']);
    $this->assertGuest();
});

it('membuat permintaan akun berstatus menunggu tanpa role, mengabaikan field role dari form', function () {
    Storage::fake(config('aksara.berkas.disk'));

    $this->post('/register', [
        'nama' => 'Calon Admin',
        'email' => 'calon@pens.ac.id',
        'nim_nip' => '3122600099',
        'peran_diminta' => 'mahasiswa',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        'ktm' => UploadedFile::fake()->image('ktm.jpg'),
        'role' => 'admin',
        'status_akun' => 'aktif',
    ])->assertRedirect(route('login'));

    $user = User::where('email', 'calon@pens.ac.id')->firstOrFail();
    expect($user->status_akun)->toBe(StatusAkun::Menunggu)
        ->and($user->roles)->toHaveCount(0);
});

it('menolak peran_diminta selain mahasiswa atau dosen', function () {
    $this->post('/register', [
        'nama' => 'X', 'email' => 'x@pens.ac.id', 'nim_nip' => '1', 'peran_diminta' => 'admin',
        'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
    ])->assertSessionHasErrors('peran_diminta');
});

it('mengeluarkan pengguna yang akunnya dinonaktifkan saat sesi berjalan', function () {
    $user = buatPengguna(Peran::Mahasiswa);
    $this->actingAs($user);

    $user->status_akun = StatusAkun::Nonaktif;
    $user->save();

    $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();
});

it('meminta password lama saat mengganti password', function () {
    $user = buatPengguna(Peran::Mahasiswa);

    $this->actingAs($user)->put(route('profil.password'), [
        'password_lama' => 'keliru', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
    ])->assertSessionHasErrorsIn('password', 'password_lama');

    $this->actingAs($user)->put(route('profil.password'), [
        'password_lama' => 'password', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
    ])->assertSessionHasNoErrors();

    expect(AuditLog::where('aksi', 'akun.password_diubah')->exists())->toBeTrue();
});
