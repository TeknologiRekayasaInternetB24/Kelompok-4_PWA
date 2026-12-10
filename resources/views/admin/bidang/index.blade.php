<x-layouts.app title="Bidang Lomba">
    <x-page-header title="Bidang Lomba" subtitle="Bidang beserta warna yang dipakai di kartu, kalender, dan badge.">
        <x-slot:actions><x-button :href="route('admin.bidang.create')" icon="plus">Tambah Bidang</x-button></x-slot:actions>
    </x-page-header>

    @if ($bidang->isEmpty())
        <x-empty-state icon="tag" title="Belum ada bidang" />
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($bidang as $b)
                <div style="--lomba: {{ $b->warna }}" class="rounded-[16px] border border-line border-l-4 border-l-[color:var(--lomba)] bg-surface p-5">
                    <div class="mb-3 flex items-start justify-between gap-2">
                        <x-bidang-badge :bidang="$b" size="md" />
                        <span class="font-mono text-xs text-muted">{{ $b->warna }}</span>
                    </div>
                    <p class="line-clamp-2 text-sm text-muted">{{ $b->deskripsi ?? 'Tanpa deskripsi' }}</p>
                    <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                        <div><dt class="text-muted">Lomba</dt><dd class="font-semibold">{{ $b->lomba_count }}</dd></div>
                        <div><dt class="text-muted">Urutan</dt><dd class="font-semibold">{{ $b->urutan }}</dd></div>
                        <div class="col-span-2"><dt class="text-muted">Departemen PJ</dt><dd class="font-semibold">{{ $b->departemen_pj ?? '-' }}</dd></div>
                    </dl>
                    <div class="mt-4 flex gap-2">
                        <x-button :href="route('admin.bidang.edit', $b)" variant="secondary" size="sm" icon="pencil">Ubah</x-button>
                        <form method="POST" action="{{ route('admin.bidang.destroy', $b) }}" data-confirm="Hapus bidang {{ $b->nama }}?">
                            @csrf @method('DELETE')
                            <x-button variant="ghost" size="sm" icon="trash">Hapus</x-button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
