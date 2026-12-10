<x-layouts.app title="Tim Saya">
    <x-page-header title="Tim Saya" subtitle="Tim tempat Anda menjadi ketua atau anggota.">
        <x-slot:actions>
            <x-button :href="route('mahasiswa.tim.create')" icon="plus">Buat Tim</x-button>
        </x-slot:actions>
    </x-page-header>

    @include('mahasiswa._undangan')

    @if ($tim->isEmpty())
        <x-empty-state icon="users" title="Belum ada tim" message="Buat tim baru atau tunggu undangan dari ketua tim.">
            <x-button :href="route('mahasiswa.tim.create')" icon="plus">Buat Tim</x-button>
        </x-empty-state>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($tim as $t)
                <a href="{{ route('mahasiswa.tim.show', $t) }}" style="--lomba: {{ $t->bidang->warna }}"
                    class="flex flex-col gap-3 rounded-[16px] border border-line border-t-4 border-t-[color:var(--lomba)] bg-surface p-5 transition hover:border-brand/60">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-bidang-badge :bidang="$t->bidang" />
                        @if ($t->isKetua(auth()->user()))
                            <x-badge tone="info" icon="shield">Ketua</x-badge>
                        @endif
                    </div>
                    <h2 class="text-lg font-bold lg:text-lg">{{ $t->nama }}</h2>
                    <dl class="grid grid-cols-2 gap-2 text-sm">
                        <div><dt class="text-muted">Anggota</dt><dd class="font-semibold">{{ $t->anggota_diterima_count }}</dd></div>
                        <div><dt class="text-muted">Pendaftaran</dt><dd class="font-semibold">{{ $t->pendaftaran_count }}</dd></div>
                        <div class="col-span-2"><dt class="text-muted">Pembimbing</dt><dd class="font-semibold">{{ $t->dosenPembimbing?->nama ?? 'Belum ditetapkan' }}</dd></div>
                    </dl>
                </a>
            @endforeach
        </div>
    @endif
</x-layouts.app>
