{{-- Badge status: selalu teks + ikon, tidak hanya warna. --}}
@props(['tone' => 'neutral', 'icon' => null])
@php
    $tones = [
        'success' => 'bg-success/15 text-success ring-success/30',
        'warning' => 'bg-warning/15 text-warning ring-warning/30',
        'danger' => 'bg-danger/15 text-danger ring-danger/30',
        'info' => 'bg-info/15 text-info ring-info/30',
        'neutral' => 'bg-muted/10 text-muted ring-muted/25',
    ];
    $icons = ['success' => 'check-circle', 'warning' => 'clock', 'danger' => 'x-circle', 'info' => 'info', 'neutral' => 'minus-circle'];
    $icon ??= $icons[$tone] ?? 'info';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset whitespace-nowrap '.($tones[$tone] ?? $tones['neutral'])]) }}>
    <x-icon :name="$icon" class="size-3.5" />
    {{ $slot }}
</span>
