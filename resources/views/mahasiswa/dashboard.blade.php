<x-layouts.app title="Dashboard">
    <x-page-header :title="'Halo, '.auth()->user()->nama" subtitle="Pantau lomba, tim, dan bimbingan Anda.">
        <x-slot:actions>
            <x-button :href="route('mahasiswa.pendaftaran.create')" icon="plus">Daftar Lomba</x-button>
        </x-slot:actions>
    </x-page-header>

    @include('mahasiswa._undangan')

    <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-stat label="Tim saya" :value="$tim->count()" icon="users" :href="route('mahasiswa.tim.index')" />
        <x-stat label="Pendaftaran" :value="$pendaftaran->count()" icon="clipboard" :href="route('mahasiswa.pendaftaran.index')" />
        <x-stat label="Terverifikasi" :value="$pendaftaran->where('status', \App\Enums\PendaftaranStatus::Terverifikasi)->count()" icon="check-circle" />
        <x-stat label="Bimbingan mendatang" :value="$bimbingan->count()" icon="academic" :href="route('mahasiswa.bimbingan.index')" />
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
        <div class="space-y-6">
            <x-card title="Status pendaftaran">
                <x-slot:actions><a href="{{ route('mahasiswa.pendaftaran.index') }}" class="text-sm text-brand hover:underline">Semua</a></x-slot:actions>
                @forelse ($pendaftaran->take(5) as $p)
                    <a href="{{ route('mahasiswa.pendaftaran.show', $p) }}" class="flex flex-wrap items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                        <span class="min-w-0">
                            <span class="block truncate font-semibold">{{ $p->lomba->nama }}</span>
                            <span class="block text-sm text-muted">Tim {{ $p->tim->nama }}</span>
                        </span>
                        <x-status :value="$p->status" />
                    </a>
                @empty
                    <x-empty-state icon="clipboard" title="Belum ada pendaftaran" message="Buat tim lalu daftarkan ke lomba yang dibuka.">
                        <x-button :href="route('lomba.index')" variant="secondary" size="sm">Lihat lomba</x-button>
                    </x-empty-state>
                @endforelse
            </x-card>

            <x-card title="Tim saya">
                <x-slot:actions><x-button :href="route('mahasiswa.tim.create')" variant="secondary" size="sm" icon="plus">Buat tim</x-button></x-slot:actions>
                @forelse ($tim as $t)
                    <a href="{{ route('mahasiswa.tim.show', $t) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                        <span class="min-w-0">
                            <span class="block truncate font-semibold">{{ $t->nama }}</span>
                            <span class="block text-sm text-muted">{{ $t->anggota_diterima_count }} anggota · Pembimbing: {{ $t->dosenPembimbing?->nama ?? 'belum ada' }}</span>
                        </span>
                        <x-bidang-badge :bidang="$t->bidang" />
                    </a>
                @empty
                    <x-empty-state icon="users" title="Anda belum memiliki tim" />
                @endforelse
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Tenggat terdekat">
                @forelse ($tenggat as $t)
                    <a href="{{ route('lomba.show', $t->lomba) }}" style="--lomba: {{ $t->lomba->bidang->warna }}" class="flex items-center gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0">
                        <span class="w-12 shrink-0 rounded-[10px] border-l-4 border-[color:var(--lomba)] bg-base/60 py-1 text-center">
                            <span class="block font-bold">{{ $t->mulai->format('d') }}</span>
                            <span class="block text-[11px] text-muted uppercase">{{ $t->mulai->translatedFormat('M') }}</span>
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-semibold">{{ $t->nama_tahap }}</span>
                            <span class="block truncate text-xs text-muted">{{ $t->lomba->nama }} · {{ $t->mulai->diffForHumans() }}</span>
                        </span>
                    </a>
                @empty
                    <p class="text-sm text-muted">Tidak ada tenggat mendatang.</p>
                @endforelse
            </x-card>

            <x-card title="Jadwal bimbingan">
                @forelse ($bimbingan as $b)
                    @include('mahasiswa.bimbingan._item', ['b' => $b])
                @empty
                    <p class="text-sm text-muted">Belum ada jadwal bimbingan.</p>
                @endforelse
            </x-card>
        </div>
    </div>
</x-layouts.app>
