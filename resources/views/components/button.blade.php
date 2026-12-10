@props(['variant' => 'primary', 'href' => null, 'icon' => null, 'size' => 'md', 'type' => 'submit'])
@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-[10px] font-bold transition duration-200 active:translate-y-px disabled:cursor-not-allowed disabled:opacity-50 data-[loading=true]:pointer-events-none data-[loading=true]:opacity-70';
    $sizes = [
        'sm' => 'min-h-9 px-3 text-sm',
        'md' => 'min-h-11 px-4 text-sm',
        'lg' => 'min-h-12 px-6 text-[16px]',
    ];
    /*
     * primary: biru tombol (#3448E6, teks putih 6.5:1). accent: kuning AKSARA untuk satu ajakan utama per layar,
     * dengan bingkai tinta di tema terang agar tidak tenggelam di latar kertas.
     */
    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-hover',
        'accent' => 'bg-aksara text-ink ring-2 ring-ink ring-inset hover:bg-[#f0ec00] dark:ring-0',
        'secondary' => 'border border-line bg-surface text-text hover:border-brand hover:bg-surface-raised',
        'danger' => 'bg-danger text-white hover:brightness-110 dark:text-ink',
        'success' => 'bg-success text-white hover:brightness-110 dark:text-ink',
        'ghost' => 'text-muted hover:bg-surface-raised hover:text-text',
    ];
    $classes = $base.' '.$sizes[$size].' '.$variants[$variant];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="size-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="size-4" />@endif
        {{ $slot }}
    </button>
@endif
