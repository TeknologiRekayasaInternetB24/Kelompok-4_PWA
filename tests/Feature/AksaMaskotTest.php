<?php

use App\Enums\Peran;
use App\Models\BidangLomba;
use App\Models\Lomba;
use Illuminate\Support\Facades\Blade;

it('mengarahkan komponen maskot untuk slug aksa dan fallback ke Aksa 3D tanpa aksa.png', function () {
    $html = Blade::render('<x-maskot slug="aksa" alt="" class="aksa-ide w-40" />');

    expect($html)
        ->toContain('data-aksa-3d')
        ->toContain('Aksa_2D.glb')
        ->toContain('aksa-ide')
        ->toContain('w-40')
        ->toContain('aria-hidden="true"')
        ->not->toContain('images/maskot/aksa.png')
        ->not->toContain('data-statis')
        ->not->toContain('alt=');

    $fallback = Blade::render('<x-maskot slug="tidak-ada" class="w-20" />');

    expect($fallback)
        ->toContain('data-aksa-3d')
        ->toContain('w-20')
        ->not->toContain('images/maskot/aksa.png')
        ->not->toContain('data-statis');
});

it('merender keenam maskot bidang lomba sebagai maskot 3D dengan model dan aspek masing-masing', function () {
    $bidang = [
        'pkm' => ['Pika_2D.glb', 'pika.png', 'aspect-[4/5]'],
        'pilmapres' => ['Pilo_2D.glb', 'pilo.png', 'aspect-square'],
        'satria-data' => ['Sata_2D.glb', 'sata.png', 'aspect-[10/9]'],
        'olivia' => ['Oliv_2D.glb', 'oliv.png', 'aspect-[4/5]'],
        'kmipn' => ['Emi_2D.glb', 'emi.png', 'aspect-square'],
        'gemastik' => ['Gema_2D.glb', 'gema.png', 'aspect-square'],
    ];

    foreach ($bidang as $slug => [$glb, $png, $aspek]) {
        $html = Blade::render('<x-maskot :slug="$slug" class="w-32" />', ['slug' => $slug]);

        expect($html)
            ->toContain('data-maskot-3d')
            ->toContain("data-maskot=\"{$slug}\"")
            ->toContain($glb)
            ->toContain($aspek)
            ->toContain('role="img"')
            ->not->toContain("images/maskot/{$png}")
            ->not->toContain('alt=');
    }

    $dekoratif = Blade::render('<x-maskot slug="pkm" alt="" class="size-11" />');
    expect($dekoratif)
        ->toContain('data-maskot-3d')
        ->toContain('aria-hidden="true"')
        ->not->toContain('role="img"')
        ->not->toContain('alt=');
});

it('merender seluruh Aksa di beranda, kalender, dan katalog lomba dalam mode 3D aktif', function () {
    $beranda = $this->get('/')->assertOk()->getContent();

    expect($beranda)
        ->toContain('data-aksa-3d')
        ->toContain('aksa-senang')
        ->toContain('aksa-mikir')
        ->toContain('aksa-ide')
        ->not->toContain('images/maskot/aksa.png')
        ->not->toContain('data-statis');

    // Hero, podium kosong, pengumuman kosong, FAQ, dan penutup = 5 Aksa 3D di beranda saat data kosong.
    expect(substr_count($beranda, 'data-aksa-3d='))->toBe(5);

    $kalender = $this->get('/kalender')->assertOk()->getContent();
    expect($kalender)
        ->toContain('data-aksa-3d')
        ->not->toContain('data-statis')
        ->not->toContain('images/maskot/aksa.png');

    $katalog = $this->get('/lomba')->assertOk()->getContent();
    expect($katalog)
        ->toContain('data-aksa-3d')
        ->not->toContain('data-statis')
        ->not->toContain('images/maskot/aksa.png');
});

it('merender Aksa menyambut yang aktif di dashboard dosen', function () {
    $dosen = buatPengguna(Peran::Dosen);
    $html = $this->actingAs($dosen)->get(route('dosen.dashboard'))->assertOk()->getContent();

    expect($html)
        ->toContain('data-aksa-3d')
        ->toContain('aksa-menyambut')
        ->not->toContain('data-statis')
        ->not->toContain('images/maskot/aksa.png');
});

it('merender seluruh maskot bidang dalam mode 3D pada beranda, katalog, dan detail lomba', function () {
    $daftar = [
        'pkm' => ['PKM', 'Pika_2D.glb', 'pika.png'],
        'pilmapres' => ['Pilmapres', 'Pilo_2D.glb', 'pilo.png'],
        'satria-data' => ['Satria Data', 'Sata_2D.glb', 'sata.png'],
        'olivia' => ['Olivia', 'Oliv_2D.glb', 'oliv.png'],
        'kmipn' => ['KMIPN', 'Emi_2D.glb', 'emi.png'],
        'gemastik' => ['Gemastik', 'Gema_2D.glb', 'gema.png'],
    ];

    $lombaPerSlug = [];
    foreach ($daftar as $slug => [$nama]) {
        $bidang = BidangLomba::factory()->create(['nama' => $nama, 'slug' => $slug]);
        $lombaPerSlug[$slug] = Lomba::factory()->for($bidang, 'bidang')->create(['nama' => "Lomba {$nama}"]);
    }

    $beranda = $this->get('/')->assertOk()->getContent();
    $katalog = $this->get('/lomba')->assertOk()->getContent();

    foreach ($daftar as $slug => [$nama, $glb, $png]) {
        expect($beranda)->toContain($glb)->not->toContain("images/maskot/{$png}");
        expect($katalog)->toContain($glb)->not->toContain("images/maskot/{$png}");

        $this->get(route('lomba.show', $lombaPerSlug[$slug]))
            ->assertOk()
            ->assertSee($glb)
            ->assertDontSee("images/maskot/{$png}");
    }
});

it('menampilkan Aksa 3D dengan ekspresi sesuai kode galat pada halaman error', function (string $kode, string $ekspresi) {
    $html = view("errors.{$kode}")->render();

    expect($html)
        ->toContain('data-aksa-3d')
        ->toContain('Aksa_2D.glb')
        ->toContain($ekspresi)
        ->not->toContain('data-statis');
})->with([
    ['403', 'aksa-kaget'],
    ['404', 'aksa-mikir'],
    ['419', 'aksa-ngantuk'],
    ['429', 'aksa-pusing'],
    ['500', 'aksa-sedih'],
]);
