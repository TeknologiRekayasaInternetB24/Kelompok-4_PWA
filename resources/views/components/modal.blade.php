{{-- Modal Alpine: buka dengan $dispatch('open-modal', 'nama'). Esc menutup, fokus dijebak. --}}
@props(['name', 'title'])
<div x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') { open = true; $nextTick(() => $refs.panel.querySelector('input,select,textarea,button')?.focus()) }"
    x-on:keydown.escape.window="open = false"
    x-show="open" x-cloak
    class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
    role="dialog" aria-modal="true" aria-labelledby="modal-{{ $name }}-title">
    <div class="absolute inset-0 bg-ink/60" x-on:click="open = false" x-show="open" x-transition.opacity></div>
    <div x-ref="panel" x-show="open" x-transition x-trap.noscroll="open"
        class="relative w-full max-w-lg rounded-[16px] border border-line bg-surface p-5 shadow-[0_24px_60px_-20px_rgb(1_12_43_/_0.45)]">
        <div class="mb-4 flex items-start justify-between gap-4">
            <h2 id="modal-{{ $name }}-title" class="text-lg font-semibold">{{ $title }}</h2>
            <button type="button" x-on:click="open = false" class="text-muted hover:text-text" aria-label="Tutup"><x-icon name="x" /></button>
        </div>
        {{ $slot }}
    </div>
</div>
