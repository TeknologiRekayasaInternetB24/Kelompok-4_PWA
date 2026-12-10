<x-layouts.app title="Bimbingan">
    <x-page-header title="Bimbingan" subtitle="Jadwal bimbingan dari dosen pembimbing dan draf karya tim." />

    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <x-card title="Jadwal bimbingan">
            @forelse ($jadwal as $b)
                @include('mahasiswa.bimbingan._item', ['b' => $b])
            @empty
                <x-empty-state icon="calendar" title="Belum ada jadwal" message="Jadwal dibuat oleh dosen pembimbing tim Anda." />
            @endforelse
        </x-card>

        <x-card title="Unggah draf per tim">
            @forelse ($tim as $t)
                <a href="{{ route('mahasiswa.tim.show', $t) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span>
                        <span class="block font-semibold">{{ $t->nama }}</span>
                        <span class="block text-xs text-muted">Pembimbing: {{ $t->dosenPembimbing?->nama ?? 'belum ada' }}</span>
                    </span>
                    <x-icon name="chevron-right" class="size-4" />
                </a>
            @empty
                <p class="text-sm text-muted">Anda belum tergabung dalam tim.</p>
            @endforelse
            <p class="mt-4 text-xs text-muted">Draf diunggah dan riwayat umpan balik dilihat dari halaman detail tim.</p>
        </x-card>
    </div>
</x-layouts.app>
