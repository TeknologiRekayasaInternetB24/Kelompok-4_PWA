{{--
    @fitur Lapisan Aksa 3D di atas Aksa 2D (config aksara.hero, logika di resources/js/hero-3d.js).
    Tanpa AKSARA_HERO_SCENE komponen ini tidak merender apa pun. Pasang tepat sebelum elemen 2D dengan
    kelas `peer`: elemen 2D memudar lewat peer-data-[status=siap].
--}}
@props([
    'scene' => config('aksara.hero.scene'),
    'lebarMinimal' => config('aksara.hero.lebar_minimal'),
])
@if ($scene)
    <div x-data="hero3d(@js($scene), @js($lebarMinimal))" data-hero-scene="{{ $scene }}" data-status="statis" x-bind:data-status="status"
        {{ $attributes->class('pointer-events-none absolute') }}>
        <canvas x-ref="kanvas" aria-hidden="true" class="block size-full opacity-0 transition-opacity duration-500" x-bind:class="status === 'siap' && 'opacity-100'"></canvas>

        <div role="status" class="absolute inset-x-0 bottom-0 flex justify-center">
            <p x-cloak x-show="status === 'memuat'" class="rounded-full bg-ink px-3 py-1.5 text-sm text-white">Memuat Aksa 3D</p>
            <p x-cloak x-show="status === 'galat'" class="rounded-full bg-ink px-3 py-1.5 text-sm text-white">Aksa 3D gagal dimuat. Versi 2D tetap ditampilkan.</p>
        </div>
    </div>
@endif
