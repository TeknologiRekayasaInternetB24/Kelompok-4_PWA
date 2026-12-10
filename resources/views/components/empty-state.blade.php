@props(['icon' => 'info', 'title', 'message' => null])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center gap-3 rounded-[16px] border border-dashed border-line bg-surface/50 px-6 py-10 text-center']) }}>
    <span class="grid size-12 place-items-center rounded-full bg-brand/15 text-brand">
        <x-icon :name="$icon" class="size-6" />
    </span>
    <p class="font-semibold">{{ $title }}</p>
    @if ($message)
        <p class="max-w-md text-sm text-muted">{{ $message }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-2 flex flex-wrap justify-center gap-2">{{ $slot }}</div>
    @endif
</div>
