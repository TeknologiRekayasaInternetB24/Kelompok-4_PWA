<?php

use App\Enums\LombaStatus;
use App\Models\BidangLomba;
use App\Models\Lomba;
use App\Models\Pengumuman;
use App\Models\Prestasi;
use App\Models\TahapanLomba;
use Database\Seeders\AgendaSeeder;

it('menampilkan bidang, tenggat, dan pengumuman di beranda', function () {
    $bidang = BidangLomba::factory()->create(['nama' => 'Gemastik', 'warna' => '#2DDBB2']);
    $lomba = Lomba::factory()->for($bidang, 'bidang')->create(['nama' => 'Lomba Terdekat']);
    TahapanLomba::factory()->for($lomba)->tenggat()->create(['nama_tahap' => 'Batas Proposal', 'mulai' => now()->addDays(3)]);
    Pengumuman::factory()->create(['judul' => 'Kabar Terbaru']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Gemastik')
        ->assertSee('#2DDBB2')
        ->assertSee('Lomba Terdekat')
        ->assertSee('Kabar Terbaru');
});

it('menampilkan jalur tiap bidang, cara ikut, dan FAQ di beranda', function () {
    config(['aksara.maskot.pkm.tautan' => 'https://contoh.test/pkm']);
    BidangLomba::factory()->create(['nama' => 'PKM', 'slug' => 'pkm']);
    BidangLomba::factory()->create(['nama' => 'Pilmapres', 'slug' => 'pilmapres']);
    BidangLomba::factory()->create(['nama' => 'Gemastik', 'slug' => 'gemastik']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Cara mendaftar lomba')
        ->assertSee('Cara ikut: Daftar di situs penyelenggara')
        ->assertSee('https://contoh.test/pkm')
        ->assertSee('Cara ikut: Seleksi Liga Mawapres')
        ->assertSee('Cara ikut: Bimbingan di portal AKSARA')
        ->assertSee('Pertanyaan yang sering diajukan')
        ->assertSee('Bersama <span class="stabilo not-italic">AKSARA</span> jadi pemenang.', false);
});

it('menampilkan KMIPN sebagai pembinaan internal dengan catatan dosen mitra', function () {
    BidangLomba::factory()->create(['nama' => 'KMIPN', 'slug' => 'kmipn']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Cara ikut: Bimbingan di portal AKSARA')
        ->assertDontSee('Cara ikut: Daftar di portal AKSARA')
        ->assertSee('Informasi KMIPN dari dosen mitra diumumkan di portal AKSARA.')
        ->assertSeeInOrder(['Dosen pembina', 'David', 'Irianti', 'Dea', 'Widita', 'Yesta', 'Weny']);
});

it('tidak menampilkan dosen pembina pada bidang yang belum memilikinya', function () {
    BidangLomba::factory()->create(['nama' => 'PKM', 'slug' => 'pkm']);

    $this->get('/')->assertOk()->assertDontSee('Dosen pembina');
});

it('tidak menampilkan tombol tautan langsung bila tautan bidang belum diisi', function () {
    config(['aksara.maskot.pkm.tautan' => null]);
    BidangLomba::factory()->create(['nama' => 'PKM', 'slug' => 'pkm']);

    $this->get('/')->assertOk()->assertSee('Cara ikut: Daftar di situs penyelenggara')->assertDontSee('Buka website PKM');
});

it('menampilkan hanya prestasi yang ditandai tampil di beranda', function () {
    Prestasi::factory()->create(['peringkat' => 'Medali Emas', 'kategori' => 'Keamanan Siber']);
    Prestasi::factory()->disembunyikan()->create(['peringkat' => 'Prestasi Tersembunyi']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Keamanan Siber')
        ->assertSee('Medali Emas')
        ->assertDontSee('Prestasi Tersembunyi')
        ->assertDontSee('Belum ada data prestasi');
});

it('menampilkan panggung kosong dan info dana kompetisi bila belum ada prestasi', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Belum ada data prestasi')
        ->assertSee('Bantuan dana lomba');
});

it('menyembunyikan lomba draf dari katalog dan detail publik', function () {
    $draf = Lomba::factory()->status(LombaStatus::Draf)->create(['nama' => 'Lomba Rahasia']);
    Lomba::factory()->status(LombaStatus::Dibuka)->create(['nama' => 'Lomba Terbuka']);

    $this->get('/lomba')->assertOk()->assertSee('Lomba Terbuka')->assertDontSee('Lomba Rahasia');
    $this->get(route('lomba.show', $draf))->assertNotFound();
});

it('memfilter katalog berdasarkan bidang dan kata kunci', function () {
    $pkm = BidangLomba::factory()->create(['slug' => 'pkm']);
    Lomba::factory()->for($pkm, 'bidang')->create(['nama' => 'PKM Karsa']);
    Lomba::factory()->create(['nama' => 'Gemastik CTF']);

    $this->get('/lomba?bidang=pkm')->assertSee('PKM Karsa')->assertDontSee('Gemastik CTF');
    $this->get('/lomba?q=ctf')->assertSee('Gemastik CTF')->assertDontSee('PKM Karsa');
});

it('mengarahkan tombol daftar ke login bagi tamu', function () {
    $lomba = Lomba::factory()->create();

    $this->get(route('lomba.show', $lomba))->assertOk()->assertSee(route('login'))->assertSee('Masuk untuk Mendaftar');
});

it('hanya menampilkan pengumuman yang sudah terbit, yang disematkan teratas', function () {
    Pengumuman::factory()->create(['judul' => 'Biasa', 'terbit_pada' => now()->subHour()]);
    Pengumuman::factory()->create(['judul' => 'Sematan', 'terbit_pada' => now()->subDays(5), 'disematkan' => true]);
    $terjadwal = Pengumuman::factory()->terjadwal()->create(['judul' => 'Terjadwal']);

    $this->get('/')->assertOk()->assertSeeInOrder(['Sematan', 'Biasa'])->assertDontSee('Terjadwal');
    $this->get(route('pengumuman.show', $terjadwal))->assertNotFound();
});

it('mengarahkan tautan pengumuman lama ke bagian pengumuman di beranda', function () {
    $pengumuman = Pengumuman::factory()->create();

    $this->get('/pengumuman')->assertRedirect(route('beranda').'#pengumuman');
    $this->get(route('pengumuman.show', $pengumuman))->assertRedirect(route('beranda').'#pengumuman-'.$pengumuman->id);
});

it('menampilkan tahapan di kalender bulan berjalan', function () {
    $lomba = Lomba::factory()->create();
    TahapanLomba::factory()->for($lomba)->tenggat()->create(['nama_tahap' => 'Tenggat Kalender', 'mulai' => now()->startOfMonth()->addDays(10)]);
    $lombaDraf = Lomba::factory()->status(LombaStatus::Draf)->create();
    TahapanLomba::factory()->for($lombaDraf)->create(['nama_tahap' => 'Tahap Draf', 'mulai' => now()->startOfMonth()->addDays(5)]);

    $this->get('/kalender')->assertOk()->assertSee('Tenggat Kalender')->assertDontSee('Tahap Draf');
    $this->get('/kalender?bulan=bukan-bulan')->assertOk();
});

it('menampilkan agenda terdekat di atas dan dua belas bulan di kalender', function () {
    $lomba = Lomba::factory()->create();
    TahapanLomba::factory()->for($lomba)->create(['nama_tahap' => 'Agenda Jauh', 'mulai' => now()->addDays(20), 'selesai' => null]);
    TahapanLomba::factory()->for($lomba)->create(['nama_tahap' => 'Agenda Dekat', 'mulai' => now()->addDays(2), 'selesai' => null]);
    TahapanLomba::factory()->for($lomba)->create(['nama_tahap' => 'Agenda Lewat', 'mulai' => now()->subDays(40), 'selesai' => null]);

    $respons = $this->get('/kalender')->assertOk()->assertSeeInOrder(['Agenda Dekat', 'Agenda Jauh', 'Kalender '.now()->year]);

    foreach (range(1, 12) as $bulan) {
        $respons->assertSee(route('kalender', ['bulan' => now()->setMonth($bulan)->format('Y-m')]), false);
    }
    expect($respons->viewData('terdekat')->pluck('nama_tahap')->all())->not->toContain('Agenda Lewat');
});

it('menampilkan kegiatan AKSARA bertanggal, perkiraan bulan, dan bulan yang jadwalnya menyusul', function () {
    $this->travelTo('2026-12-14');
    $this->seed(AgendaSeeder::class);

    $this->get('/')
        ->assertOk()
        ->assertSee('Desember 2026, 1 kegiatan')
        ->assertSee('Januari 2027, 4 kegiatan')
        ->assertSee('Akhir Desember 2026, tanggal menyusul')
        ->assertSeeInOrder(['Sosialisasi PKM', 'Liga Mawapres', '16 Januari 2027', 'Bantuan Kompetisi', 'Sosialisasi Gemastik dan KMIPN', 'Menyusul'])
        ->assertDontSee(['Tanggal belum ditentukan', 'Sosialisasi Pilmapres']);

    $this->get('/kalender?bulan=2027-01')
        ->assertOk()
        ->assertSee('4 agenda')
        ->assertSee('title="Liga Mawapres"', false)
        ->assertSee('Sosialisasi Penalaran dan Bantuan Kompetisi')
        ->assertDontSee('Tidak ada agenda di bulan ini.');
});
