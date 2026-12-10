<x-layouts.app :title="'Draf v'.$draf->versi">
    <x-page-header :title="'v'.$draf->versi.' · '.$draf->judul" :subtitle="'Tim '.$draf->tim->nama" :back="route('dosen.tim.show', $draf->tim)">
        <x-slot:actions>
            <x-button :href="route('draf.download', $draf)" variant="secondary" icon="download">Unduh Draf</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="space-y-6">
            <x-card title="Detail">
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-muted">Status review</dt><dd><x-status :value="$draf->status_review" /></dd></div>
                    <div><dt class="text-muted">Diunggah</dt><dd>{{ $draf->pengunggah->nama }}, {{ $draf->created_at->translatedFormat('d M Y H:i') }}</dd></div>
                    <div><dt class="text-muted">Berkas</dt><dd class="break-all">{{ $draf->nama_asli }}</dd></div>
                    <div><dt class="text-muted">Bimbingan terkait</dt><dd>{{ $draf->bimbingan?->jadwal->translatedFormat('d M Y H:i') ?? '-' }}</dd></div>
                </dl>
            </x-card>

            <x-card title="Beri umpan balik">
                <form method="POST" action="{{ route('dosen.draf.feedback', $draf) }}" class="space-y-4">
                    @csrf
                    <x-textarea label="Umpan balik" name="isi" rows="5" required placeholder="Tuliskan catatan revisi atau persetujuan..." />
                    <x-select label="Keputusan" name="status" :options="$statusOptions" required />
                    <p class="text-xs text-muted">Umpan balik tersimpan permanen dan tidak dapat dihapus agar riwayat revisi utuh.</p>
                    <x-button icon="chat">Kirim Umpan Balik</x-button>
                </form>
            </x-card>

            <x-card title="Riwayat umpan balik versi ini">
                @forelse ($draf->umpanBalik as $u)
                    <div class="border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0">
                        <div class="mb-1 flex flex-wrap items-center gap-2 text-xs text-muted">
                            <span class="font-semibold text-text">{{ $u->dosen->nama }}</span>
                            <span>{{ $u->created_at->translatedFormat('d M Y H:i') }}</span>
                            <x-status :value="$u->status" />
                        </div>
                        <p class="text-sm whitespace-pre-line">{{ $u->isi }}</p>
                    </div>
                @empty
                    <p class="text-sm text-muted">Belum ada umpan balik.</p>
                @endforelse
            </x-card>
        </div>

        <x-card title="Semua versi">
            <ol class="space-y-2">
                @foreach ($versiLain as $v)
                    <li>
                        <a href="{{ route('dosen.draf.show', $v->id) }}" @class([
                            'flex items-center justify-between gap-2 rounded-[10px] px-3 py-2 text-sm',
                            'bg-brand/15 ring-1 ring-brand' => $v->id === $draf->id,
                            'hover:bg-surface-raised' => $v->id !== $draf->id,
                        ])>
                            <span class="min-w-0"><span class="font-bold">v{{ $v->versi }}</span> <span class="truncate text-muted">{{ $v->judul }}</span></span>
                            <x-status :value="$v->status_review" />
                        </a>
                    </li>
                @endforeach
            </ol>
        </x-card>
    </div>
</x-layouts.app>
