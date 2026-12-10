<x-layouts.app title="Tim Binaan">
    <x-page-header title="Tim Binaan" subtitle="Tim yang Anda bimbing, per bidang lomba." />

    <form method="GET" class="mb-6 flex flex-wrap items-end gap-3">
        <x-select label="Bidang" name="bidang" :options="$bidang->pluck('nama', 'slug')" :value="$bidangTerpilih" placeholder="Semua bidang" class="w-full sm:w-64" onchange="this.form.submit()" />
        <noscript><x-button>Filter</x-button></noscript>
    </form>

    @if ($tim->isEmpty())
        <x-empty-state icon="users" title="Belum ada tim binaan" message="Tim akan muncul setelah admin menetapkan Anda sebagai pembimbing." />
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($tim as $t)
                <a href="{{ route('dosen.tim.show', $t) }}" style="--lomba: {{ $t->bidang->warna }}"
                    class="flex flex-col gap-3 rounded-[16px] border border-line border-t-4 border-t-[color:var(--lomba)] bg-surface p-5 transition hover:border-brand/60">
                    <x-bidang-badge :bidang="$t->bidang" />
                    <h2 class="text-lg font-bold lg:text-lg">{{ $t->nama }}</h2>
                    <p class="text-sm text-muted">Ketua: {{ $t->ketua->nama }}</p>
                    <div class="mt-auto flex flex-wrap gap-2 text-xs">
                        <span class="rounded-full bg-surface-raised px-2.5 py-1">{{ $t->anggota_diterima_count }} anggota</span>
                        <span class="rounded-full bg-surface-raised px-2.5 py-1">{{ $t->draf_count }} draf</span>
                        @if ($t->draf_menunggu_count)
                            <x-badge tone="warning">{{ $t->draf_menunggu_count }} menunggu review</x-badge>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</x-layouts.app>
