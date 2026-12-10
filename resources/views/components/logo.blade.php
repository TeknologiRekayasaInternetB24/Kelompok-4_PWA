{{--
    Logo AKSARA di dalam kapsul putih (DESIGN.md §4) sampai versi transparan tersedia.
    Jika berkas resmi tersedia di public/images/logo-aksara.png, otomatis dipakai.
--}}
@props(['size' => 'md'])
@php
    $resmi = file_exists(public_path('images/logo-aksara.png'));
    $tinggi = $size === 'lg' ? 'h-12' : 'h-8';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-white px-3 py-1.5 ring-1 ring-ink/10']) }}>
    @if ($resmi)
        <img src="{{ asset('images/logo-aksara.png') }}" alt="Logo Komunitas Penalaran AKSARA PENS" class="{{ $tinggi }} w-auto">
    @else
        <span class="inline-flex {{ $tinggi }} items-center gap-2" role="img" aria-label="AKSARA PENS">
            <svg viewBox="0 0 32 32" class="h-full w-auto" aria-hidden="true">
                <path d="M16 3 4 29h6l6-14 6 14h6L16 3Z" fill="#104878" />
                <path d="M11.5 22h9l-1.6 3.5h-5.8L11.5 22Z" fill="#F0C810" />
            </svg>
            <span class="font-serif text-lg leading-none font-bold tracking-wide text-[#104878]">AKSARA</span>
        </span>
    @endif
</span>
