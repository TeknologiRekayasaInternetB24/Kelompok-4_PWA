<x-layouts.app title="Bidang Lomba">
    <x-page-header title="Bidang Lomba" subtitle="Lomba yang tercatat di tiap bidang, beserta agenda AKSARA dan dosen pembinanya.">
        <x-slot:actions>
            <x-button :href="route('admin.lomba.index')" variant="secondary" icon="trophy">Kelola Lomba</x-button>
            <x-button :href="route('admin.bidang.create')" icon="plus">Tambah Bidang</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($bidang->isEmpty())
        <x-empty-state icon="tag" title="Belum ada bidang" />
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($bidang as $b)
                <div style="--lomba: {{ $b->warna }}" class="flex flex-col rounded-[16px] border border-line border-l-4 border-l-[color:var(--lomba)] bg-surface p-5">
                    <div class="mb-3 flex items-start justify-between gap-2">
                        <x-bidang-badge :bidang="$b" size="md" />
                        <span class="font-mono text-xs text-muted">{{ $b->warna }}</span>
                    </div>
                    <p class="line-clamp-2 text-sm text-muted">{{ $b->deskripsi ?? 'Tanpa deskripsi' }}</p>
                    <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                        <div><dt class="text-muted">Kategori resmi</dt><dd class="font-semibold">{{ count($b->kategoriSah()) ?: '-' }}</dd></div>
                        <div><dt class="text-muted">Urutan</dt><dd class="font-semibold">{{ $b->urutan }}</dd></div>
                        <div class="col-span-2"><dt class="text-muted">Departemen PJ</dt><dd class="font-semibold">{{ $b->departemen_pj ?? '-' }}</dd></div>
                    </dl>
                    <div class="mt-4 border-t border-line pt-4 text-sm">
                        <p class="text-xs text-muted">Lomba di portal ({{ $b->lomba_count }})</p>
                        @if ($b->lomba->isEmpty())
                            <p>Belum ada lomba.</p>
                        @else
                            <ul class="mt-1 space-y-1.5">
                                @foreach ($b->lomba->take(5) as $l)
                                    <li><a href="{{ route('admin.lomba.show', $l) }}" class="font-semibold hover:text-brand">{{ $l->nama }}</a><span class="block text-xs text-muted">{{ $l->tahun }}, {{ $l->status->label() }}</span></li>
                                @endforeach
                            </ul>
                            @if ($b->lomba_count > 5)
                                <a href="{{ route('admin.lomba.index', ['bidang' => $b->slug]) }}" class="mt-2 inline-block font-semibold text-brand hover:underline">Lihat semua lomba</a>
                            @endif
                        @endif
                    </div>
                    <x-kegiatan-bidang class="mt-4 border-t border-line pt-4" :kegiatan="$kegiatan->filter(fn ($k) => in_array($b->slug, $k['bidang'], true))" :pembina="config('aksara.dosen_pembina.'.$b->slug, [])" />
                    <div class="mt-auto flex gap-2 pt-4">
                        <x-button :href="route('admin.bidang.edit', $b)" variant="secondary" size="sm" icon="pencil">Ubah</x-button>
                        <form method="POST" action="{{ route('admin.bidang.destroy', $b) }}" data-confirm="Hapus bidang {{ $b->nama }}?">
                            @csrf @method('DELETE')
                            <x-button variant="ghost" size="sm" icon="trash">Hapus</x-button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        @if (($umum = $kegiatan->filter(fn ($k) => $k['bidang'] === []))->isNotEmpty())
            <x-card title="Agenda untuk semua bidang" class="mt-6">
                <x-kegiatan-bidang :kegiatan="$umum" />
            </x-card>
        @endif
    @endif
</x-layouts.app>
