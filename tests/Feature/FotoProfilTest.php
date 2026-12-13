<?php

use App\Enums\Peran;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * @fitur Foto profil
 */
beforeEach(fn () => Storage::fake(config('aksara.berkas.disk')));

it('mengunggah foto profil ke disk privat dan menggantinya', function () {
    $user = buatPengguna(Peran::Mahasiswa);

    $this->actingAs($user)->put(route('profil.foto.update'), ['foto' => UploadedFile::fake()->image('a.jpg', 200, 200)])
        ->assertSessionHas('success');
    $lama = $user->fresh()->foto;
    Storage::disk(config('aksara.berkas.disk'))->assertExists($lama);

    $this->actingAs($user)->put(route('profil.foto.update'), ['foto' => UploadedFile::fake()->image('b.png', 200, 200)]);

    Storage::disk(config('aksara.berkas.disk'))->assertMissing($lama);
    expect($user->fresh()->foto)->not->toBe($lama);
});

it('menolak berkas yang bukan gambar', function () {
    $this->actingAs(buatPengguna(Peran::Dosen))
        ->put(route('profil.foto.update'), ['foto' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])
        ->assertSessionHasErrors('foto');
});

it('menampilkan foto hanya untuk pengguna yang sudah masuk', function () {
    $user = buatPengguna(Peran::Mahasiswa);
    $this->actingAs($user)->put(route('profil.foto.update'), ['foto' => UploadedFile::fake()->image('a.jpg', 200, 200)]);

    $this->actingAs(buatPengguna(Peran::Dosen))->get(route('foto.show', $user))->assertOk();
    auth()->logout();
    $this->get(route('foto.show', $user))->assertRedirect(route('login'));
});

it('menutup unggahan dan menyembunyikan foto saat dimatikan di pengaturan', function () {
    $user = buatPengguna(Peran::Mahasiswa, ['foto' => 'foto/a.jpg']);
    config(['aksara.privasi.foto_profil' => false]);

    expect($user->urlFoto())->toBeNull();
    $this->actingAs($user)->put(route('profil.foto.update'), ['foto' => UploadedFile::fake()->image('a.jpg', 200, 200)])
        ->assertForbidden();
});

it('menghapus foto kembali ke inisial', function () {
    $user = buatPengguna(Peran::Mahasiswa);
    $this->actingAs($user)->put(route('profil.foto.update'), ['foto' => UploadedFile::fake()->image('a.jpg', 200, 200)]);

    $this->actingAs($user)->delete(route('profil.foto.destroy'))->assertSessionHas('success');

    expect($user->fresh()->foto)->toBeNull();
});
