<?php

use App\Enums\Peran;
use App\Enums\PeranTim;
use App\Enums\StatusUndangan;
use App\Models\BidangLomba;
use App\Models\Tim;

it('menjadikan pembuat tim sebagai ketua', function () {
    $mhs = buatPengguna(Peran::Mahasiswa);
    $bidang = BidangLomba::factory()->create();

    $this->actingAs($mhs)->post(route('mahasiswa.tim.store'), ['nama' => 'Tim Hebat', 'bidang_id' => $bidang->id])
        ->assertRedirect();

    $tim = Tim::where('nama', 'Tim Hebat')->firstOrFail();
    expect($tim->ketua_id)->toBe($mhs->id)
        ->and($tim->anggota()->first()->peran_tim)->toBe(PeranTim::Ketua);
});

it('mewajibkan nama tim unik per bidang', function () {
    $bidang = BidangLomba::factory()->create();
    Tim::factory()->for($bidang, 'bidang')->create(['nama' => 'Sama']);

    $this->actingAs(buatPengguna(Peran::Mahasiswa))
        ->post(route('mahasiswa.tim.store'), ['nama' => 'Sama', 'bidang_id' => $bidang->id])
        ->assertSessionHasErrors('nama');

    $this->actingAs(buatPengguna(Peran::Mahasiswa))
        ->post(route('mahasiswa.tim.store'), ['nama' => 'Sama', 'bidang_id' => BidangLomba::factory()->create()->id])
        ->assertSessionHasNoErrors();
});

it('mengundang mahasiswa aktif lewat NIM dan menolak undangan ganda', function () {
    $tim = Tim::factory()->create();
    $calon = buatPengguna(Peran::Mahasiswa, ['nim_nip' => '3122000111']);

    $this->actingAs($tim->ketua)->post(route('mahasiswa.tim.anggota.store', $tim), ['identitas' => '3122000111'])
        ->assertSessionHasNoErrors();
    expect($tim->anggota()->where('user_id', $calon->id)->first()->status_undangan)->toBe(StatusUndangan::Menunggu);

    $this->actingAs($tim->ketua)->post(route('mahasiswa.tim.anggota.store', $tim), ['identitas' => $calon->email])
        ->assertSessionHasErrors('identitas');
});

it('tidak dapat mengundang dosen atau akun menunggu', function () {
    $tim = Tim::factory()->create();
    $dosen = buatPengguna(Peran::Dosen);

    $this->actingAs($tim->ketua)->post(route('mahasiswa.tim.anggota.store', $tim), ['identitas' => $dosen->email])
        ->assertSessionHasErrors('identitas');
});

it('membatasi jumlah anggota sesuai config', function () {
    config(['aksara.tim.max_anggota' => 2]);
    $tim = Tim::factory()->anggota(buatPengguna(Peran::Mahasiswa))->create();

    $this->actingAs($tim->ketua)->post(route('mahasiswa.tim.anggota.store', $tim), ['identitas' => buatPengguna(Peran::Mahasiswa)->email])
        ->assertSessionHasErrors('identitas');
});

it('hanya ketua yang dapat mengundang anggota', function () {
    $anggota = buatPengguna(Peran::Mahasiswa);
    $tim = Tim::factory()->anggota($anggota)->create();

    $this->actingAs($anggota)->post(route('mahasiswa.tim.anggota.store', $tim), ['identitas' => buatPengguna(Peran::Mahasiswa)->email])
        ->assertForbidden();
});

it('mengizinkan undangan diterima hanya oleh yang diundang', function () {
    $calon = buatPengguna(Peran::Mahasiswa);
    $tim = Tim::factory()->anggota($calon, StatusUndangan::Menunggu)->create();
    $undangan = $tim->anggota()->where('user_id', $calon->id)->first();

    $this->actingAs(buatPengguna(Peran::Mahasiswa))->post(route('mahasiswa.undangan.respond', $undangan), ['jawaban' => 'terima'])->assertForbidden();
    $this->actingAs($calon)->post(route('mahasiswa.undangan.respond', $undangan), ['jawaban' => 'terima'])->assertRedirect();

    expect($undangan->fresh()->status_undangan)->toBe(StatusUndangan::Diterima);
});

it('melarang mahasiswa membuka tim milik orang lain', function () {
    $tim = Tim::factory()->create();
    $undangan = buatPengguna(Peran::Mahasiswa);
    $tim->anggota()->create(['user_id' => $undangan->id, 'peran_tim' => PeranTim::Anggota, 'status_undangan' => StatusUndangan::Menunggu]);

    $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('mahasiswa.tim.show', $tim))->assertForbidden();
    $this->actingAs($undangan)->get(route('mahasiswa.tim.show', $tim))->assertForbidden();
    $this->actingAs($tim->ketua)->get(route('mahasiswa.tim.show', $tim))->assertOk();
});

it('melarang dosen membuka tim yang bukan binaannya', function () {
    $dosen = buatPengguna(Peran::Dosen);
    $binaan = Tim::factory()->create(['dosen_pembimbing_id' => $dosen->id]);
    $lain = Tim::factory()->create();

    $this->actingAs($dosen)->get(route('dosen.tim.show', $binaan))->assertOk();
    $this->actingAs($dosen)->get(route('dosen.tim.show', $lain))->assertForbidden();
});

it('hanya mengizinkan admin menetapkan pembimbing berperan dosen', function () {
    $admin = buatPengguna(Peran::Admin);
    $tim = Tim::factory()->create();
    $dosen = buatPengguna(Peran::Dosen);

    $this->actingAs($admin)->put(route('admin.tim.pembimbing', $tim), ['dosen_pembimbing_id' => buatPengguna(Peran::Mahasiswa)->id])
        ->assertSessionHasErrors('dosen_pembimbing_id');

    $this->actingAs($admin)->put(route('admin.tim.pembimbing', $tim), ['dosen_pembimbing_id' => $dosen->id])
        ->assertSessionHasNoErrors();

    expect($tim->fresh()->dosen_pembimbing_id)->toBe($dosen->id);
});
