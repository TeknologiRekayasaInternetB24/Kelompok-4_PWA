{{--
    Judul seksi seragam untuk beranda portal: penanda halte, judul besar, deskripsi, dan aksi di kanan.
    `terang` dipakai di atas blok biru panggung (teks putih). Di bawah desktop, aksi selalu turun ke bawah judul (rata kiri).
--}}
@props(['penanda', 'judul', 'deskripsi' => null, 'terang' => false, 'id' => null])
<div {{ $attributes->class(['flex flex-col items-start gap-5 lg:flex-row lg:items-end lg:justify-between lg:gap-6']) }}>
    <div class="max-w-2xl">
        <p class="halte">{{ $penanda }}</p>
        <h2 @if ($id) id="{{ $id }}" @endif @class(['text-[clamp(2rem,1.2rem+2.4vw,3.25rem)] leading-[1.05]', 'text-white' => $terang])>{{ $judul }}</h2>
        @if ($deskripsi)
            <p @class(['mt-3 text-lg', 'text-white' => $terang, 'text-text/85' => ! $terang])>{{ $deskripsi }}</p>
        @endif
    </div>
    @isset($aksi)
        <div class="flex flex-wrap items-center gap-3">{{ $aksi }}</div>
    @endisset
</div>
