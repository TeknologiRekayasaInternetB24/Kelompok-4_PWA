{{--
    Logo resmi AKSARA (horizontal) dari asset/Logo Aksara Horizontal.jpeg, dipotong ke public/images/logo-aksara.png.
    Berkas berlatar putih, jadi selalu tampil di dalam kapsul putih (DESIGN.md §4) di kedua tema.
    Ukuran: md (40 px), responsif (navbar portal: 32 px di layar sedang, 40 px di desktop), atau lg (footer, 48 px).
    Tinggi minimum logo horizontal 32 px.
--}}
@props(['size' => 'md'])
@php
    $tinggi = match ($size) {
        'lg' => 'h-12',
        'responsif' => 'h-8 lg:h-10',
        default => 'h-10',
    };
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-white px-3.5 py-1.5 ring-1 ring-ink/10']) }}>
    <img src="{{ asset('images/logo-aksara.png') }}" alt="AKSARA, Komunitas Penalaran Mahasiswa PENS" width="503" height="160" class="{{ $tinggi }} w-auto">
</span>
