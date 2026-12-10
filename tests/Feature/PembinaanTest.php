<?php

use App\Enums\BimbinganTipe;
use App\Enums\Peran;
use App\Enums\StatusReview;
use App\Models\Draf;
use App\Models\Tim;
use App\Models\UmpanBalik;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
    $this->dosen = buatPengguna(Peran::Dosen);
    $this->anggota = buatPengguna(Peran::Mahasiswa);
    $this->tim = Tim::factory()->anggota($this->anggota)->create(['dosen_pembimbing_id' => $this->dosen->id]);
});

it('menaikkan versi draf otomatis tanpa menimpa draf lama', function () {
    foreach ([$this->tim->ketua, $this->anggota] as $user) {
        $this->actingAs($user)->post(route('mahasiswa.draf.store', $this->tim), [
            'judul' => 'Draf', 'berkas' => UploadedFile::fake()->create('draf.pdf', 50, 'application/pdf'),
        ])->assertSessionHasNoErrors();
    }

    $draf = $this->tim->draf()->orderBy('versi')->get();
    expect($draf->pluck('versi')->all())->toBe([1, 2])
        ->and($draf[0]->path)->not->toBe($draf[1]->path);
});

it('melarang mahasiswa luar tim mengunggah draf', function () {
    $this->actingAs(buatPengguna(Peran::Mahasiswa))->post(route('mahasiswa.draf.store', $this->tim), [
        'judul' => 'Draf', 'berkas' => UploadedFile::fake()->create('draf.pdf', 50, 'application/pdf'),
    ])->assertForbidden();
});

it('mengizinkan dosen pembimbing memberi umpan balik dan mengubah status draf', function () {
    $draf = Draf::factory()->create(['tim_id' => $this->tim->id, 'diunggah_oleh' => $this->anggota->id]);

    $this->actingAs($this->dosen)->post(route('dosen.draf.feedback', $draf), ['isi' => 'Perbaiki bab 2', 'status' => 'revisi'])
        ->assertSessionHasNoErrors();

    expect($draf->fresh()->status_review)->toBe(StatusReview::PerluRevisi)
        ->and($draf->umpanBalik()->count())->toBe(1);
});

it('melarang dosen lain mereview draf tim yang bukan binaannya', function () {
    $draf = Draf::factory()->create(['tim_id' => $this->tim->id, 'diunggah_oleh' => $this->anggota->id]);
    $lain = buatPengguna(Peran::Dosen);

    $this->actingAs($lain)->get(route('dosen.draf.show', $draf))->assertForbidden();
    $this->actingAs($lain)->post(route('dosen.draf.feedback', $draf), ['isi' => 'x', 'status' => 'revisi'])->assertForbidden();
});

it('tidak mengizinkan siapa pun menghapus umpan balik, termasuk super admin', function () {
    $draf = Draf::factory()->create(['tim_id' => $this->tim->id, 'diunggah_oleh' => $this->anggota->id]);
    $ub = UmpanBalik::create(['draf_id' => $draf->id, 'dosen_id' => $this->dosen->id, 'isi' => 'ok', 'status' => 'disetujui']);

    foreach ([buatPengguna(Peran::SuperAdmin), buatPengguna(Peran::Admin), $this->dosen] as $user) {
        expect(Gate::forUser($user)->allows('delete', $ub))->toBeFalse();
    }
});

it('mengizinkan dosen menjadwalkan bimbingan hanya untuk tim binaan', function () {
    $data = ['jadwal' => now()->addDay()->format('Y-m-d H:i'), 'tipe' => BimbinganTipe::Online->value, 'lokasi_atau_link' => 'https://meet.test'];

    $this->actingAs($this->dosen)->post(route('dosen.bimbingan.store'), [...$data, 'tim_id' => $this->tim->id])
        ->assertRedirect(route('dosen.bimbingan.index'));

    $this->actingAs($this->dosen)->post(route('dosen.bimbingan.store'), [...$data, 'tim_id' => Tim::factory()->create()->id])
        ->assertForbidden();

    expect($this->tim->bimbingan()->count())->toBe(1);
    $this->actingAs($this->anggota)->get(route('mahasiswa.dashboard'))->assertOk()->assertSee('meet.test');
});

it('membatasi unduhan draf ke anggota, pembimbing, dan admin', function () {
    Storage::disk('private')->put('draf/contoh.pdf', '%PDF-1.4');
    $draf = Draf::factory()->create(['tim_id' => $this->tim->id, 'diunggah_oleh' => $this->anggota->id]);

    $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('draf.download', $draf))->assertForbidden();
    $this->actingAs($this->anggota)->get(route('draf.download', $draf))->assertOk();
    $this->actingAs($this->dosen)->get(route('draf.download', $draf))->assertOk();
});
