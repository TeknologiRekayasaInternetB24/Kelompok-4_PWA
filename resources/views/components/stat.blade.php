@props(['label', 'value', 'icon' => 'chart', 'href' => null])
<{{ $href ? 'a' : 'div' }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'flex items-center gap-4 rounded-[16px] border border-line bg-surface p-4 transition '.($href ? 'hover:border-brand' : '')]) }}>
    <span class="grid size-11 shrink-0 place-items-center rounded-[10px] bg-brand/15 text-brand">
        <x-icon :name="$icon" class="size-6" />
    </span>
    <span class="min-w-0">
        <span class="block text-2xl font-bold tabular-nums">{{ $value }}</span>
        <span class="block text-sm text-muted">{{ $label }}</span>
    </span>
</{{ $href ? 'a' : 'div' }}>
