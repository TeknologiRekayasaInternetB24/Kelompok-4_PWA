<x-layouts.publik title="Kalender Lomba">
    <div class="container-page py-10">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="halte">Jadwal</p>
                <h1>Kalender Lomba</h1>
                <p class="mt-2 text-muted">Tahapan dan tenggat seluruh lomba yang sedang berjalan.</p>
            </div>
            <div class="flex items-center gap-2">
                <x-button :href="route('kalender', ['bulan' => $sebelumnya])" variant="secondary" size="sm" aria-label="Bulan sebelumnya"><x-icon name="chevron-left" class="size-4" /></x-button>
                <p class="min-w-40 text-center text-lg font-bold capitalize">{{ $bulan->translatedFormat('F Y') }}</p>
                <x-button :href="route('kalender', ['bulan' => $berikutnya])" variant="secondary" size="sm" aria-label="Bulan berikutnya"><x-icon name="chevron-right" class="size-4" /></x-button>
                <x-button :href="route('kalender')" variant="ghost" size="sm">Hari ini</x-button>
            </div>
        </div>

        {{-- Legenda --}}
        <ul class="mb-4 flex flex-wrap gap-x-5 gap-y-2 text-sm" aria-label="Legenda warna bidang">
            @foreach ($bidang as $b)
                <li class="flex items-center gap-2"><span class="size-3 rounded-full" style="background: {{ $b->warna }}"></span>{{ $b->nama }}</li>
            @endforeach
            <li class="flex items-center gap-2"><x-icon name="clock" class="size-4 text-warning" /> Tenggat</li>
        </ul>

        {{-- Grid bulan (tablet & desktop) --}}
        <div class="hidden overflow-hidden rounded-[16px] border border-line bg-surface md:block">
            <div class="grid grid-cols-7 border-b border-line text-center text-xs font-bold text-muted">
                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)
                    <div class="py-2">{{ $h }}</div>
                @endforeach
            </div>
            @foreach ($minggu as $baris)
                <div class="grid grid-cols-7">
                    @foreach ($baris as $hari)
                        <div @class([
                            'min-h-28 border-r border-b border-line/60 p-1.5 last:border-r-0',
                            'bg-base/60 text-muted' => ! $hari['bulanIni'],
                        ])>
                            <p @class([
                                'mb-1 grid size-7 place-items-center rounded-full text-sm',
                                'bg-primary font-bold text-white' => $hari['hariIni'],
                            ])>{{ $hari['tanggal']->day }}</p>
                            <ul class="space-y-1">
                                @foreach ($hari['acara']->take(3) as $a)
                                    <li>
                                        <a href="{{ route('lomba.show', $a->lomba) }}" style="--lomba: {{ $a->lomba->bidang->warna }}"
                                            title="{{ $a->lomba->nama }}: {{ $a->nama_tahap }}"
                                            @class([
                                                'flex items-center gap-1 truncate rounded px-1.5 py-0.5 text-[11px] font-semibold',
                                                'bg-[color:var(--lomba)] text-ink' => $a->is_tenggat,
                                                'border-l-2 border-[color:var(--lomba)] bg-surface-raised text-text' => ! $a->is_tenggat,
                                            ])>
                                            @if ($a->is_tenggat)<x-icon name="clock" class="size-3 shrink-0" />@endif
                                            <span class="truncate">{{ $a->nama_tahap }}</span>
                                        </a>
                                    </li>
                                @endforeach
                                @if ($hari['acara']->count() > 3)
                                    <li class="px-1 text-[11px] text-muted">+{{ $hari['acara']->count() - 3 }} lainnya</li>
                                @endif
                            </ul>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        {{-- Daftar (HP) dan ringkasan --}}
        <section class="mt-8">
            <h2 class="mb-4 text-xl">Agenda {{ $bulan->translatedFormat('F Y') }}</h2>
            @if ($daftar->isEmpty())
                <x-empty-state icon="calendar" title="Tidak ada agenda bulan ini" />
            @else
                <ul class="space-y-3">
                    @foreach ($daftar as $a)
                        <li>
                            <a href="{{ route('lomba.show', $a->lomba) }}" style="--lomba: {{ $a->lomba->bidang->warna }}"
                                class="flex items-center gap-4 rounded-[16px] border border-line border-l-4 border-l-[color:var(--lomba)] bg-surface p-4 transition hover:border-brand">
                                <span class="w-16 shrink-0 text-center">
                                    <span class="block text-2xl leading-none font-bold">{{ $a->mulai->format('d') }}</span>
                                    <span class="text-xs text-muted uppercase">{{ $a->mulai->translatedFormat('M') }}</span>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex flex-wrap items-center gap-2">
                                        <span class="font-semibold">{{ $a->nama_tahap }}</span>
                                        @if ($a->is_tenggat)<x-badge tone="warning" icon="clock">Tenggat</x-badge>@endif
                                    </span>
                                    <span class="block truncate text-sm text-muted">{{ $a->lomba->nama }}
                                        @if ($a->selesai && ! $a->selesai->isSameDay($a->mulai)) · s.d. {{ $a->selesai->translatedFormat('d M') }} @endif
                                    </span>
                                </span>
                                <x-bidang-badge :bidang="$a->lomba->bidang" class="hidden sm:inline-flex" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-layouts.publik>
