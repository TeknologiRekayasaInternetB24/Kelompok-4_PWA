# Tugas: Hero section 3D maskot Aksa di beranda

Instruksi untuk Claude Code di repo AKSARA. Baca `context/CLAUDE.md`, `context/ARCHITECTURE.md`, dan `context/DESIGN.md` lebih dulu. Bila isi dokumen atau kode berbeda dengan asumsi di bawah, laporkan selisihnya sebelum mengubah kode.

## Keputusan yang sudah disetujui

1. Tidak memakai React, shadcn, atau TypeScript. Tetap Blade dan Alpine (monolit server rendered).
2. Paket baru yang disetujui hanya `@splinetool/runtime` (vanilla, bukan `@splinetool/react-spline`).
3. Model 3D Aksa belum ada. Pakai scene contoh `https://prod.spline.design/kZDDjO5HuC9GJUM2/scene.splinecode` sebagai placeholder, diatur lewat config dan env `AKSARA_HERO_SCENE`.
4. Runtime Spline berat, jadi wajib diimpor dinamis dan hanya dimuat di beranda saat hero terlihat.
5. Scene 3D dilewati (cukup gambar statis) bila layar di bawah 768 px, `prefers-reduced-motion: reduce` aktif, atau koneksi `saveData`/2g/3g.
6. Komponen menangani keadaan statis, memuat, berhasil, dan galat.

## Asumsi yang wajib dicek di kode

1. Nama route beranda (draf memakai `beranda`).
2. Nama token warna Tailwind di `resources/css/app.css` (draf memakai `bg-base`, `brand`, `aksara`).
3. Lokasi gambar maskot Aksa yang sudah ada di desain beranda (draf memakai `public/images/maskot-aksa.webp`). Pakai file yang sudah ada, jangan membuat aset baru.
4. Apakah `[x-cloak] { display: none }` sudah ada di CSS. Bila belum, tambahkan.
5. Hero beranda yang sudah ada: pertahankan teks dan tombolnya, cukup ganti bagian gambar maskot dengan `<x-hero-3d />`.

## Langkah

1. `npm install @splinetool/runtime`
2. Tambahkan kunci `hero` ke `config/aksara.php`.
3. Buat `resources/js/hero-3d.js` dan daftarkan di `resources/js/app.js`.
4. Buat `resources/views/components/hero-3d.blade.php`.
5. Pasang komponen di hero beranda.
6. Tambahkan `AKSARA_HERO_SCENE=` ke `.env.example` (kosong berarti memakai default config).
7. Buat `tests/Feature/Hero3dTest.php`.
8. Jalankan `npm run build`, pastikan runtime Spline menjadi chunk terpisah, bukan masuk `app.js`.
9. Jalankan `php artisan test` dan `./vendor/bin/pint --test`.
10. Cek tampilan di lebar 360 px dan desktop.
11. Catat keputusan ini di bagian "Riwayat keputusan" `context/DESIGN.md`.

## `config/aksara.php` (tambahan)

Gabungkan kunci `hero` ke array yang sudah ada.

```php
<?php

// Tambahkan kunci 'hero' ini ke array di config/aksara.php.
return [
    'hero' => [
        // Ganti dengan URL .splinecode maskot Aksa bila model sudah siap.
        'spline_scene' => env('AKSARA_HERO_SCENE', 'https://prod.spline.design/kZDDjO5HuC9GJUM2/scene.splinecode'),
        'fallback_image' => 'images/maskot-aksa.webp',
        // Di bawah lebar ini (px) scene 3D tidak dimuat, cukup gambar statis.
        'min_width_3d' => 768,
    ],
];
```

## `resources/js/hero-3d.js`

Komponen Alpine. Import dinamis membuat Vite memisahkan runtime Spline.

```js
const SLOW_CONNECTIONS = ['slow-2g', '2g', '3g'];

function canRender3d(minWidth) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const wideEnough = window.matchMedia(`(min-width: ${minWidth}px)`).matches;
    const connection = navigator.connection;
    const slowConnection = Boolean(connection?.saveData) || SLOW_CONNECTIONS.includes(connection?.effectiveType);

    return wideEnough && !reducedMotion && !slowConnection;
}

export default function hero3d({ scene, minWidth }) {
    let application = null;
    let observer = null;

    return {
        status: 'static', // static | loading | ready | error

        init() {
            if (!scene || !canRender3d(minWidth)) {
                return;
            }

            observer = new IntersectionObserver(([entry]) => {
                if (entry.isIntersecting) {
                    observer.disconnect();
                    this.load();
                }
            });
            observer.observe(this.$el);
        },

        async load() {
            this.status = 'loading';

            try {
                // Import dinamis: Vite memisahkan runtime Spline ke chunk sendiri,
                // jadi hanya diunduh saat hero terlihat di layar yang memenuhi syarat.
                const { Application } = await import('@splinetool/runtime');
                application = new Application(this.$refs.canvas);
                await application.load(scene);
                this.status = 'ready';
            } catch (error) {
                console.error('[hero-3d] Gagal memuat scene', error);
                this.status = 'error';
            }
        },

        destroy() {
            observer?.disconnect();
            application?.dispose();
        },
    };
}
```

## `resources/js/app.js` (tambahan)

Letakkan sebelum `Alpine.start()`.

```js
// Tambahkan ke resources/js/app.js sebelum Alpine.start()
import hero3d from './hero-3d';

Alpine.data('hero3d', hero3d);
```

## `resources/views/components/hero-3d.blade.php`

Gambar statis tampil lebih dulu, canvas 3D memudar masuk setelah siap.

```blade
@props([
    'scene' => config('aksara.hero.spline_scene'),
    'fallback' => config('aksara.hero.fallback_image'),
    'minWidth' => config('aksara.hero.min_width_3d'),
    'alt' => 'Maskot Aksa',
])

<div
    x-data="hero3d({ scene: @js($scene), minWidth: @js($minWidth) })"
    data-hero-scene="{{ $scene }}"
    {{ $attributes->class('relative aspect-square w-full overflow-hidden md:aspect-auto md:h-full') }}
>
    {{-- Gambar statis: tampil di HP, koneksi lambat, reduced motion, galat, dan selama memuat --}}
    <img
        src="{{ asset($fallback) }}"
        alt="{{ $alt }}"
        width="640"
        height="640"
        fetchpriority="high"
        class="absolute inset-0 h-full w-full object-contain transition-opacity duration-500"
        :class="status === 'ready' ? 'opacity-0' : 'opacity-100'"
    >

    <canvas
        x-ref="canvas"
        aria-hidden="true"
        class="absolute inset-0 h-full w-full opacity-0 transition-opacity duration-500"
        :class="status === 'ready' && 'opacity-100'"
    ></canvas>

    <div
        x-cloak
        x-show="status === 'loading'"
        role="status"
        class="absolute bottom-4 left-1/2 flex -translate-x-1/2 items-center gap-2 rounded-full bg-base/80 px-3 py-1 text-xs text-white/70"
    >
        <span class="size-3 animate-spin rounded-full border-2 border-brand border-t-transparent"></span>
        Memuat model 3D
    </div>

    <p
        x-cloak
        x-show="status === 'error'"
        role="alert"
        class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-base/80 px-3 py-1 text-xs text-white/60"
    >
        Model 3D tidak dapat dimuat.
    </p>
</div>
```

## Contoh hero di beranda

Hanya contoh. Sesuaikan dengan hero yang sudah ada.

```blade
{{-- Contoh pemakaian di resources/views/beranda.blade.php (sesuaikan dengan hero yang sudah ada) --}}
<section class="relative overflow-hidden bg-base">
    <div class="pointer-events-none absolute -top-40 left-0 size-[36rem] rounded-full bg-brand/20 blur-3xl md:left-60"></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-8 px-4 py-12 md:min-h-[520px] md:grid-cols-2 md:py-0">
        <div class="z-10">
            <h1 class="text-3xl font-bold text-white md:text-5xl">
                Satu portal untuk <span class="text-aksara">lomba penalaran</span> PENS
            </h1>
            <p class="mt-4 max-w-lg text-white/70">
                Informasi lomba, pendaftaran tim, pembinaan dosen, dan arsip prestasi enam bidang dalam satu tempat.
            </p>
        </div>

        <x-hero-3d class="md:h-[520px]" />
    </div>
</section>
```

## `tests/Feature/Hero3dTest.php`

Sesuaikan nama route bila berbeda.

```php
<?php

it('menampilkan hero 3D dengan scene dari config di beranda', function () {
    config(['aksara.hero.spline_scene' => 'https://prod.spline.design/contoh/scene.splinecode']);

    $this->get(route('beranda'))
        ->assertOk()
        ->assertSee('data-hero-scene="https://prod.spline.design/contoh/scene.splinecode"', false)
        ->assertSee('alt="Maskot Aksa"', false);
});

it('tetap menampilkan gambar statis saat scene kosong', function () {
    config(['aksara.hero.spline_scene' => null]);

    $this->get(route('beranda'))
        ->assertOk()
        ->assertSee(asset(config('aksara.hero.fallback_image')), false);
});
```

## Mengganti placeholder dengan maskot Aksa

Setelah model Aksa dibuat di Spline, ekspor sebagai Code Export lalu salin URL `.splinecode` ke `.env`:

```
AKSARA_HERO_SCENE=https://prod.spline.design/XXXX/scene.splinecode
```

Lalu `php artisan config:clear`. Tidak ada kode yang perlu diubah.
