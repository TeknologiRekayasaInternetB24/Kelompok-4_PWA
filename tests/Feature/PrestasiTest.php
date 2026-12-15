<?php

use App\Models\BidangLomba;
use App\Models\Prestasi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
    $this->admin = User::factory()->admin()->create();
    $this->bidang = BidangLomba::factory()->create(['nama' => 'Gemastik', 'slug' => 'gemastik']);
    $this->isian = ['bidang_id' => $this->bidang->id, 'kategori' => 'Keamanan Siber', 'peringkat' => 'Juara 1', 'tahun' => now()->year, 'ditampilkan' => '1'];
});

it('menyimpan prestasi dengan foto lalu menampilkannya di galeri beranda', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.prestasi.store'), [...$this->isian, 'media' => UploadedFile::fake()->image('juara.jpg', 800, 600)])
        ->assertRedirect(route('admin.prestasi.index'));

    $prestasi = Prestasi::sole();
    Storage::disk('private')->assertExists($prestasi->media_path);
    expect($prestasi->isVideo())->toBeFalse()->and($prestasi->diverifikasi_oleh)->toBe($this->admin->id);

    auth()->logout();
    $this->get(route('beranda'))->assertOk()->assertSee('Gemastik, Keamanan Siber')->assertSee($prestasi->urlMedia());
    $this->get($prestasi->urlMedia())->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
});

it('menerima video dan mendukung permintaan Range', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.prestasi.store'), [...$this->isian, 'media' => UploadedFile::fake()->create('juara.mp4', 500, 'video/mp4')])
        ->assertSessionHasNoErrors();

    $prestasi = Prestasi::sole();
    expect($prestasi->isVideo())->toBeTrue();

    Storage::disk('private')->put($prestasi->media_path, str_repeat('a', 1000));
    $this->get($prestasi->urlMedia(), ['Range' => 'bytes=0-99'])->assertStatus(206);
});

it('menolak berkas yang bukan foto atau video dan yang terlalu besar', function (Closure $berkas) {
    $this->actingAs($this->admin)
        ->post(route('admin.prestasi.store'), [...$this->isian, 'media' => $berkas()])
        ->assertSessionHasErrors('media');

    expect(Prestasi::count())->toBe(0);
})->with([
    'pdf' => [fn () => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')],
    'foto terlalu besar' => [fn () => UploadedFile::fake()->create('a.jpg', 5000, 'image/jpeg')],
    'video terlalu besar' => [fn () => UploadedFile::fake()->create('a.mp4', 21000, 'video/mp4')],
]);

it('menghapus media lama saat diganti atau dihapus', function () {
    $this->actingAs($this->admin)->post(route('admin.prestasi.store'), [...$this->isian, 'media' => UploadedFile::fake()->image('a.jpg')]);
    $prestasi = Prestasi::sole();
    $lama = $prestasi->media_path;

    $this->put(route('admin.prestasi.update', $prestasi), [...$this->isian, 'media' => UploadedFile::fake()->image('b.png')]);
    $baru = $prestasi->refresh()->media_path;
    Storage::disk('private')->assertMissing($lama)->assertExists($baru);

    $this->put(route('admin.prestasi.update', $prestasi), [...$this->isian, 'peringkat' => 'Juara 2']);
    expect($prestasi->refresh()->media_path)->toBe($baru)->and($prestasi->peringkat)->toBe('Juara 2');

    $this->put(route('admin.prestasi.update', $prestasi), [...$this->isian, 'hapus_media' => '1']);
    expect($prestasi->refresh()->media_path)->toBeNull();
    Storage::disk('private')->assertMissing($baru);
});

it('menyembunyikan media prestasi yang tidak ditampilkan dari publik', function () {
    $path = UploadedFile::fake()->image('a.jpg')->store('juara', 'private');
    $prestasi = Prestasi::factory()->disembunyikan()->create(['media_path' => $path]);

    $this->get($prestasi->urlMedia())->assertNotFound();
    $this->actingAs($this->admin)->get($prestasi->urlMedia())->assertOk();
});

it('menolak selain admin mengelola prestasi', function (string $peran) {
    $prestasi = Prestasi::factory()->create();
    $this->actingAs(User::factory()->{$peran}()->create());

    $this->get(route('admin.prestasi.index'))->assertForbidden();
    $this->post(route('admin.prestasi.store'), $this->isian)->assertForbidden();
    $this->delete(route('admin.prestasi.destroy', $prestasi))->assertForbidden();
})->with(['mahasiswa', 'dosen']);

it('menghapus prestasi dan merender halaman admin', function () {
    $prestasi = Prestasi::factory()->for($this->bidang, 'bidang')->create();
    $this->actingAs($this->admin);

    foreach ([route('admin.prestasi.index'), route('admin.prestasi.create'), route('admin.prestasi.edit', $prestasi)] as $url) {
        $this->get($url)->assertOk();
    }
    $this->delete(route('admin.prestasi.destroy', $prestasi))->assertRedirect(route('admin.prestasi.index'));
    $this->assertSoftDeleted($prestasi);
});

it('tetap merender beranda untuk berapa pun jumlah juara', function () {
    foreach (range(1, 11) as $n) {
        Prestasi::factory()->create();
        $this->get(route('beranda'))->assertOk();
    }
});

it('mengarahkan menu Katalog dan Jadwal ke bagian beranda dan menampilkan timeline setahun', function () {
    BidangLomba::factory()->create();

    $this->get(route('beranda'))
        ->assertSee('href="'.route('beranda').'#lomba"', false)
        ->assertSee('href="'.route('beranda').'#timeline"', false)
        ->assertSee(route('lomba.index'))
        ->assertSee(route('kalender'))
        ->assertSee(now()->startOfMonth()->addMonths(11)->translatedFormat('F Y').', 0 kegiatan');
});

it('menolak kategori kosong atau milik bidang lain', function (?string $kategori) {
    $this->actingAs($this->admin)
        ->post(route('admin.prestasi.store'), [...$this->isian, 'kategori' => $kategori])
        ->assertSessionHasErrors('kategori');

    expect(Prestasi::count())->toBe(0);
})->with([null, 'PKM Karya Inovatif (PKM-KI)']);

it('menerima kategori lama saat prestasi diubah', function () {
    $prestasi = Prestasi::factory()->for($this->bidang, 'bidang')->create(['kategori' => 'Gemastik Edisi Lama']);

    $this->actingAs($this->admin)
        ->put(route('admin.prestasi.update', $prestasi), [...$this->isian, 'kategori' => 'Gemastik Edisi Lama', 'peringkat' => 'Finalis'])
        ->assertSessionHasNoErrors();

    expect($prestasi->refresh()->peringkat)->toBe('Finalis');
});

it('menyediakan kategori resmi untuk keenam bidang di formulir', function () {
    foreach (['pkm' => 'PKM', 'pilmapres' => 'Pilmapres', 'satria-data' => 'Satria Data', 'olivia' => 'Olivia', 'kmipn' => 'KMIPN'] as $slug => $nama) {
        BidangLomba::factory()->create(compact('slug', 'nama'));
    }

    $respons = $this->actingAs($this->admin)->get(route('admin.prestasi.create'))->assertOk();

    foreach (['PKM Karya Inovatif (PKM-KI)', 'Program Diploma', 'Big Data Challenge (BDC)', 'Smart Systems (IoT)', 'Cipta Inovasi Bidang TIK', 'Kota Cerdas'] as $kategori) {
        $respons->assertSee($kategori);
    }
});
