<?php

use App\Enums\Peran;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * @fitur KTM saat minta akun
 */
beforeEach(fn () => Storage::fake(config('aksara.berkas.disk')));

function isianRegistrasi(array $ubah = []): array
{
    return array_merge([
        'nama' => 'Mahasiswa Baru', 'email' => 'baru@pens.ac.id', 'nim_nip' => '3124600001', 'peran_diminta' => 'mahasiswa',
        'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
    ], $ubah);
}

it('mewajibkan KTM untuk mahasiswa', function () {
    $this->post('/register', isianRegistrasi())->assertSessionHasErrors('ktm');
});

it('tidak mewajibkan KTM untuk dosen atau saat dimatikan di pengaturan', function () {
    $this->post('/register', isianRegistrasi(['peran_diminta' => 'dosen', 'email' => 'dosen@pens.ac.id', 'nim_nip' => '197001']))->assertSessionHasNoErrors();

    config(['aksara.akun.ktm_wajib' => false]);
    $this->post('/register', isianRegistrasi())->assertSessionHasNoErrors();
});

it('menyimpan KTM di disk privat dan hanya admin yang bisa melihatnya', function () {
    $this->post('/register', isianRegistrasi(['ktm' => UploadedFile::fake()->image('ktm.jpg')]))->assertRedirect(route('login'));
    $calon = User::where('email', 'baru@pens.ac.id')->firstOrFail();
    Storage::disk(config('aksara.berkas.disk'))->assertExists($calon->ktm_path);

    $this->actingAs(buatPengguna(Peran::Admin))->get(route('admin.pengguna.ktm', $calon))->assertOk();
    $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('admin.pengguna.ktm', $calon))->assertForbidden();
});

it('menampilkan tautan Lihat KTM di daftar pengguna', function () {
    $this->post('/register', isianRegistrasi(['ktm' => UploadedFile::fake()->image('ktm.jpg')]));

    $this->actingAs(buatPengguna(Peran::Admin))->get(route('admin.pengguna.index', ['status' => 'menunggu']))
        ->assertOk()->assertSee('Lihat KTM');
});
