{{--
    Tombol pil beranda. Varian: accent (kuning, satu ajakan utama per layar), brand (biru), garis,
    garis-terang (di atas blok biru panggung).
    Ikon di kanan hanya tampil bila diminta lewat `icon`; panah tidak dipasang otomatis di semua tombol.
--}}
@props(['href', 'variant' => 'accent', 'icon' => null])
@php
    $varian = [
        'accent' => 'bg-aksara text-ink ring-2 ring-ink ring-inset hover:bg-[#f0ec00] dark:ring-0',
        'sorot' => 'bg-aksara text-ink hover:bg-[#f0ec00]',
        'brand' => 'bg-primary text-white hover:bg-primary-hover',
        'garis' => 'border border-line bg-surface text-text hover:border-brand hover:bg-surface-raised',
        'garis-terang' => 'border-2 border-white/70 text-white hover:border-white hover:bg-white/10',
    ][$variant];
@endphp
<a href="{{ $href }}" {{ $attributes->class(['group inline-flex min-h-12 items-center justify-center gap-2.5 rounded-full px-6 font-bold transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-0.5 active:translate-y-0', $varian]) }}>
    {{ $slot }}
    @if ($icon)
        <x-icon :name="$icon" class="size-[18px] transition duration-300 ease-[var(--ease-lembut)] group-hover:translate-x-0.5" />
    @endif
</a>
