{{-- Tombol ganti tema terang/gelap. Logika di Alpine.data('tema') pada resources/js/app.js. --}}
<button type="button" x-data="tema" x-on:click="ganti()"
    :aria-label="gelap ? 'Ganti ke tema terang' : 'Ganti ke tema gelap'" :title="gelap ? 'Tema terang' : 'Tema gelap'"
    aria-label="Ganti tema"
    {{ $attributes->class(['relative grid size-11 shrink-0 place-items-center rounded-full border border-line text-text transition hover:border-brand hover:bg-surface-raised active:scale-95']) }}>
    <x-icon name="moon" class="size-5 dark:hidden" />
    <x-icon name="sun" class="hidden size-5 dark:block" />
</button>
