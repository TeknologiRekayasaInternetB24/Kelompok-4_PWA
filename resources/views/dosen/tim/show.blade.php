<x-layouts.app :title="$tim->nama">
    <x-page-header :title="$tim->nama" :back="route('dosen.tim.index')">
        <x-slot:actions>
            <x-button :href="route('dosen.bimbingan.create', ['tim' => $tim->id])" icon="calendar">Jadwalkan Bimbingan</x-button>
        </x-slot:actions>
    </x-page-header>
    <div class="mb-6 flex flex-wrap items-center gap-3"><x-bidang-badge :bidang="$tim->bidang" size="md" /><x-status :value="$tim->status" /></div>

    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        <div class="space-y-6">
            <x-card title="Anggota">
                <ul class="space-y-3">
                    @foreach ($tim->anggota->where('status_undangan', \App\Enums\StatusUndangan::Diterima) as $a)
                        <li class="flex items-center justify-between gap-2">
                            <span>
                                <span class="block font-semibold">{{ $a->user->nama }}</span>
                                <span class="block text-xs text-muted">{{ $a->user->nim_nip }} · {{ $a->user->email }}</span>
                            </span>
                            <x-status :value="$a->peran_tim" />
                        </li>
                    @endforeach
                </ul>
            </x-card>
            <x-card title="Pendaftaran">
                @forelse ($tim->pendaftaran as $p)
                    <a href="{{ route('dosen.pendaftaran.show', $p) }}" class="flex items-center justify-between gap-2 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                        <span class="truncate text-sm font-semibold">{{ $p->lomba->nama }}</span>
                        <x-status :value="$p->status" />
                    </a>
                @empty
                    <p class="text-sm text-muted">Belum ada pendaftaran.</p>
                @endforelse
            </x-card>
        </div>
        <div class="space-y-6">
            <x-card title="Draf berversi">
                @include('partials.draf-list', ['draf' => $tim->draf, 'linkReview' => true])
            </x-card>
            <x-card title="Riwayat bimbingan">
                @forelse ($tim->bimbingan as $b)
                    @include('mahasiswa.bimbingan._item', ['b' => $b])
                @empty
                    <p class="text-sm text-muted">Belum ada bimbingan.</p>
                @endforelse
            </x-card>
        </div>
    </div>
</x-layouts.app>
