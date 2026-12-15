<x-layouts.app title="Agenda">
    <x-page-header title="Agenda" subtitle="Agenda tampil di timeline beranda dan kalender pada bulannya.">
        <x-slot:actions><x-button :href="route('admin.agenda.create')" icon="plus">Tambah Agenda</x-button></x-slot:actions>
    </x-page-header>

    <nav aria-label="Tahun agenda" class="mb-6 flex items-center gap-3">
        <x-button :href="route('admin.agenda.index', ['tahun' => $tahun - 1])" variant="secondary" size="sm">{{ $tahun - 1 }}</x-button>
        <span class="text-xl font-bold tabular-nums" aria-current="true">{{ $tahun }}</span>
        <x-button :href="route('admin.agenda.index', ['tahun' => $tahun + 1])" variant="secondary" size="sm">{{ $tahun + 1 }}</x-button>
    </nav>

    @if ($menyusul->isNotEmpty())
        <x-card title="Jadwal menyusul" class="mb-6">
            <p class="mb-3 text-sm text-muted">Agenda ini belum tampil di halaman publik. Isi bulan atau tanggalnya agar tampil.</p>
            <ul class="divide-y divide-line">
                @foreach ($menyusul as $k)<x-baris-agenda :agenda="$k" />@endforeach
            </ul>
        </x-card>
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($setahun as ['bulan' => $bulan, 'acara' => $acara, 'kegiatan' => $kegiatan])
            <x-card :title="$bulan->translatedFormat('F')" @class(['ring-2 ring-brand' => $bulan->isSameMonth(now())])>
                <x-slot:actions>
                    <x-button :href="route('admin.agenda.create', ['bulan' => $bulan->format('Y-m')])" variant="ghost" size="sm" icon="plus" aria-label="Tambah agenda {{ $bulan->translatedFormat('F Y') }}">Tambah</x-button>
                </x-slot:actions>
                @if ($acara->isEmpty() && $kegiatan->isEmpty())
                    <p class="text-sm text-muted">{{ $bulan->endOfMonth()->isPast() ? 'Kosong' : 'Menyusul' }}</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($kegiatan as $k)<x-baris-agenda :agenda="$k" />@endforeach
                        @foreach ($acara as $t)
                            <li style="--lomba: {{ $t->lomba->bidang->warna }}" class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="size-3 shrink-0 rounded-full bg-[color:var(--lomba)]" aria-hidden="true"></span>
                                <span class="min-w-0 flex-1 text-sm">
                                    <span class="block font-semibold">{{ $t->nama_tahap }}</span>
                                    <span class="block text-xs text-muted">{{ $t->mulai->translatedFormat('d F Y') }}, jadwal {{ $t->lomba->nama }}</span>
                                </span>
                                <x-button :href="route('admin.lomba.show', $t->lomba)" variant="ghost" size="sm" aria-label="Kelola jadwal {{ $t->lomba->nama }}">Kelola</x-button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        @endforeach
    </div>
</x-layouts.app>
