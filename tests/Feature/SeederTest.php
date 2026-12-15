<?php

use App\Models\Agenda;
use App\Models\BidangLomba;
use App\Models\Bimbingan;
use App\Models\Draf;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
    config(['aksara.demo_password' => 'rahasia-demo']);
    $this->seed();
});

it('menjalankan seluruh seeder demo dengan bersih', function () {
    expect(BidangLomba::count())->toBe(6)
        ->and(Tim::count())->toBe(4)
        ->and(Pendaftaran::count())->toBe(4)
        ->and(Lomba::count())->toBeGreaterThanOrEqual(12)
        ->and(Draf::count())->toBeGreaterThan(0);

    Lomba::with('bidang')->get()->each(fn (Lomba $l) => expect($l->kategori)->toBeIn($l->bidang->kategoriSah()));
});

it('merender seluruh halaman publik dengan data demo', function () {
    $lomba = Lomba::publik()->first();
    $pengumuman = Pengumuman::terbit()->first();

    foreach (['/', '/lomba', '/lomba?bidang=pkm&status=dibuka', '/kalender', '/kalender?bulan='.now()->addMonth()->format('Y-m'), route('lomba.show', $lomba), '/login', '/register'] as $url) {
        $this->get($url)->assertOk();
    }
    foreach (['/pengumuman', route('pengumuman.show', $pengumuman)] as $url) {
        $this->get($url)->assertRedirect();
    }
});

it('merender seluruh halaman mahasiswa demo', function () {
    $user = User::where('email', 'mahasiswa@aksara.test')->firstOrFail();
    $tim = Tim::milikAnggota($user)->first();
    $pendaftaran = $tim->pendaftaran()->first();

    foreach ([
        route('mahasiswa.dashboard'), route('mahasiswa.tim.index'), route('mahasiswa.tim.create'), route('mahasiswa.tim.show', $tim),
        route('mahasiswa.pendaftaran.index'), route('mahasiswa.pendaftaran.create'), route('mahasiswa.pendaftaran.show', $pendaftaran),
        route('mahasiswa.bimbingan.index'), route('profil.edit'), route('lomba.show', Lomba::dibuka()->first()),
    ] as $url) {
        $this->actingAs($user)->get($url)->assertOk();
    }
});

it('merender seluruh halaman dosen demo', function () {
    $user = User::where('email', 'dosen@aksara.test')->firstOrFail();
    $tim = Tim::binaan($user)->first();

    foreach ([
        route('dosen.dashboard'), route('dosen.tim.index'), route('dosen.tim.index', ['bidang' => 'pkm']), route('dosen.tim.show', $tim),
        route('dosen.draf.index'), route('dosen.draf.show', $tim->draf()->first()),
        route('dosen.bimbingan.index'), route('dosen.bimbingan.create'), route('dosen.bimbingan.edit', Bimbingan::where('dosen_id', $user->id)->first()),
        route('dosen.pendaftaran.index'), route('dosen.pendaftaran.show', $tim->pendaftaran()->first()),
    ] as $url) {
        $this->actingAs($user)->get($url)->assertOk();
    }
});

it('merender seluruh halaman admin demo', function (string $email) {
    $user = User::where('email', $email)->firstOrFail();
    $lomba = Lomba::first();
    $mahasiswa = User::where('email', 'mahasiswa@aksara.test')->first();

    foreach ([
        route('admin.dashboard'), route('admin.bidang.index'), route('admin.bidang.create'), route('admin.bidang.edit', BidangLomba::first()),
        route('admin.lomba.index'), route('admin.lomba.create'), route('admin.lomba.show', $lomba), route('admin.lomba.edit', $lomba),
        route('admin.agenda.index'), route('admin.agenda.index', ['tahun' => 2027]), route('admin.agenda.create'), route('admin.agenda.edit', Agenda::first()),
        route('admin.pengumuman.index'), route('admin.pengumuman.create'), route('admin.pengumuman.edit', Pengumuman::first()),
        route('admin.pengguna.index'), route('admin.pengguna.index', ['status' => 'menunggu']), route('admin.pengguna.edit', $mahasiswa),
        route('admin.pendaftaran.index'), route('admin.pendaftaran.show', Pendaftaran::first()),
        route('admin.tim.index'), route('admin.tim.show', Tim::first()), route('admin.log.index'),
    ] as $url) {
        $this->actingAs($user)->get($url)->assertOk();
    }
})->with(['admin@aksara.test', 'superadmin@aksara.test']);
