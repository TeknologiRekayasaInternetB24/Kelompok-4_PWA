<x-layouts.publik title="Jadwal Lomba" overlay>
    @php
        $utama = $terdekat->first();
        $berikutnya = $terdekat->skip(1);
        $bulanIni = now()->startOfMonth();
    @endphp

    {{--
        1. Prioritas: agenda terdekat di atas panggung biru (sama dengan hero beranda). Kartu utama
        menonjolkan satu agenda paling dekat, sisanya berderet di bawahnya.
    --}}
    <section class="bg-panggung">
        <div class="container-lebar pt-[calc(72px+2.5rem)] pb-14 lg:pt-[calc(72px+3.5rem)] lg:pb-20">
            <p class="halte">Jadwal</p>
            <h1 class="max-w-3xl text-[clamp(2.25rem,1.3rem+3.6vw,4.5rem)] leading-[1.02] text-white">Agenda <span class="stabilo">terdekat</span></h1>
            <p class="mt-4 max-w-xl text-lg text-white">Yang paling dekat ada di depan. Siapkan berkasnya sebelum tanggalnya tiba.</p>

            @if ($utama)
                <div class="mt-10 grid grid-cols-1 gap-4 lg:grid-cols-[1.15fr_1fr]">
                    <a href="{{ route('lomba.show', $utama->lomba) }}" style="--lomba: {{ $utama->lomba->bidang->warna }}"
                        class="group relative grid gap-5 overflow-hidden rounded-[28px] bg-surface p-6 text-text transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-1 sm:grid-cols-[auto_1fr] sm:p-8">
                        <span class="flex w-28 flex-col items-center justify-center rounded-[20px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-4 text-ink">
                            <span class="text-5xl leading-none font-extrabold tabular-nums">{{ $utama->mulai->format('d') }}</span>
                            <span class="mt-1 text-sm font-bold">{{ $utama->mulai->translatedFormat('M Y') }}</span>
                        </span>
                        <span class="min-w-0 pr-0 sm:pr-24">
                            <span class="inline-flex rounded-full bg-aksara px-3 py-1 text-xs font-extrabold text-ink">{{ $utama->labelJarak() }}</span>
                            <span class="mt-3 block text-2xl leading-tight font-extrabold lg:text-3xl">{{ $utama->nama_tahap }}</span>
                            <span class="mt-1 block text-muted">{{ $utama->lomba->nama }}</span>
                            <span class="mt-4 flex flex-wrap items-center gap-2">
                                <x-bidang-badge :bidang="$utama->lomba->bidang" />
                                @if ($utama->is_tenggat)<x-badge tone="warning" icon="clock">Tenggat</x-badge>@endif
                                @if ($utama->selesai && ! $utama->selesai->isSameDay($utama->mulai))
                                    <span class="text-sm text-muted">sampai {{ $utama->selesai->translatedFormat('d M') }}</span>
                                @endif
                            </span>
                        </span>
                        <x-maskot :slug="$utama->lomba->bidang->slug" class="absolute right-5 bottom-4 hidden w-24 transition duration-300 group-hover:-rotate-6 sm:block" />
                    </a>

                    @if ($berikutnya->isNotEmpty())
                        <ol class="grid grid-cols-1 gap-3">
                            @foreach ($berikutnya as $a)
                                <li style="--lomba: {{ $a->lomba->bidang->warna }}">
                                    <a href="{{ route('lomba.show', $a->lomba) }}"
                                        class="flex h-full items-center gap-4 rounded-[20px] bg-white/10 p-3 pr-5 text-white ring-1 ring-white/25 transition hover:bg-white/20">
                                        <span class="flex w-16 shrink-0 flex-col items-center rounded-[14px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-2 text-ink">
                                            <span class="text-2xl leading-none font-extrabold tabular-nums">{{ $a->mulai->format('d') }}</span>
                                            <span class="text-xs font-bold">{{ $a->mulai->translatedFormat('M') }}</span>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate font-bold">{{ $a->nama_tahap }}</span>
                                            <span class="block truncate text-sm text-white/80">{{ $a->lomba->nama }}</span>
                                        </span>
                                        <span class="shrink-0 text-xs font-bold">{{ $a->labelJarak() }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>
            @else
                <div class="mt-10 flex items-center gap-5 rounded-[28px] bg-surface p-6 text-text">
                    <x-aksa class="w-20 shrink-0" aria-hidden="true" />
                    <p><span class="block font-bold">Belum ada agenda mendatang.</span>
                        <span class="text-sm text-muted">Jadwal yang diumumkan admin akan muncul di sini paling dulu.</span></p>
                </div>
            @endif
        </div>
    </section>

    {{-- 2. Setahun penuh: dua belas kalender mini. Klik bulan untuk membuka agendanya, klik tanggal bertanda untuk langsung ke agendanya. --}}
    <section class="container-lebar py-14 lg:py-20">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="halte">Setahun penuh</p>
                <h2 class="text-[clamp(2rem,1.2rem+2.6vw,3.25rem)] leading-[1.05]">Kalender {{ $tahun }}</h2>
            </div>
            <nav aria-label="Pilih tahun" class="flex items-center gap-2">
                <a href="{{ route('kalender', ['bulan' => $tahunSebelumnya]) }}" class="grid size-11 place-items-center rounded-full border-2 border-line transition hover:border-brand" aria-label="Tahun sebelumnya"><x-icon name="chevron-left" class="size-5" /></a>
                <span class="min-w-20 text-center text-xl font-extrabold tabular-nums">{{ $tahun }}</span>
                <a href="{{ route('kalender', ['bulan' => $tahunBerikutnya]) }}" class="grid size-11 place-items-center rounded-full border-2 border-line transition hover:border-brand" aria-label="Tahun berikutnya"><x-icon name="chevron-right" class="size-5" /></a>
                @unless ($bulan->isSameMonth($bulanIni))
                    <x-tombol-pil :href="route('kalender')" variant="garis" class="ml-2">Bulan ini</x-tombol-pil>
                @endunless
            </nav>
        </div>

        <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($ringkasan as $r)
                @php
                    $dipilih = $r['bulan']->isSameMonth($bulan);
                    $sekarang = $r['bulan']->isSameMonth($bulanIni);
                    $tautanBulan = route('kalender', ['bulan' => $r['bulan']->format('Y-m')]).'#agenda-bulan';
                @endphp
                <li @class([
                    'relative rounded-[24px] border-2 p-4 transition duration-300',
                    'border-ink bg-surface dark:border-white' => $dipilih,
                    'border-line bg-surface hover:-translate-y-1 hover:border-brand' => ! $dipilih,
                    'opacity-70' => $r['jumlah'] === 0 && ! $dipilih,
                ])>
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <a href="{{ $tautanBulan }}" @if ($dipilih) aria-current="true" @endif
                            class="text-lg font-extrabold capitalize after:absolute after:inset-0 after:rounded-[24px]">{{ $r['bulan']->translatedFormat('F') }}</a>
                        <span @class([
                            'rounded-full px-2.5 py-0.5 text-xs font-extrabold',
                            'bg-brand text-white' => $r['jumlah'] > 0,
                            'bg-surface-raised text-muted' => $r['jumlah'] === 0,
                        ])>{{ $r['jumlah'] > 0 ? $r['jumlah'].' agenda' : ($r['bulan']->endOfMonth()->isPast() ? 'Kosong' : 'Menyusul') }}</span>
                    </div>
                    @if ($sekarang)
                        <span class="absolute -top-3 left-4 rounded-full bg-aksara px-2.5 py-0.5 text-xs font-extrabold text-ink">Bulan ini</span>
                    @endif

                    <table class="w-full table-fixed text-center text-xs">
                        <caption class="sr-only">{{ $r['bulan']->translatedFormat('F Y') }}</caption>
                        <thead>
                            <tr class="text-muted">
                                @foreach (['S', 'S', 'R', 'K', 'J', 'S', 'M'] as $h)
                                    <th scope="col" class="pb-1 font-bold">{{ $h }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($r['minggu'] as $baris)
                                <tr>
                                    @foreach ($baris as $hari)
                                        <td class="p-0.5">
                                            @if ($hari === null)
                                                <span class="block h-7"></span>
                                            @elseif ($hari['acara']->isNotEmpty())
                                                @php $pertama = $hari['acara']->first(); @endphp
                                                <a href="{{ route('kalender', ['bulan' => $r['bulan']->format('Y-m')]) }}#agenda-{{ $pertama->id }}"
                                                    style="--lomba: {{ $pertama->lomba->bidang->warna }}"
                                                    title="{{ $hari['acara']->map(fn ($a) => $a->nama_tahap.' · '.$a->lomba->nama)->implode(', ') }}"
                                                    class="relative z-10 mx-auto grid size-7 place-items-center rounded-full bg-[color-mix(in_oklab,var(--lomba)_65%,white)] font-extrabold text-ink tabular-nums transition hover:scale-110">
                                                    {{ $hari['tanggal']->day }}
                                                    <span class="sr-only">: {{ $hari['acara']->count() }} agenda</span>
                                                </a>
                                            @elseif ($hari['kegiatan']->isNotEmpty())
                                                <a href="{{ $tautanBulan }}" style="--lomba: {{ $hari['kegiatan']->first()['warna'] }}" title="{{ $hari['kegiatan']->pluck('nama')->implode(', ') }}"
                                                    class="relative z-10 mx-auto grid size-7 place-items-center rounded-full bg-[color-mix(in_oklab,var(--lomba)_65%,white)] font-extrabold text-ink tabular-nums transition hover:scale-110">
                                                    {{ $hari['tanggal']->day }}
                                                    <span class="sr-only">: {{ $hari['kegiatan']->pluck('nama')->implode(', ') }}</span>
                                                </a>
                                            @else
                                                <span @class([
                                                    'mx-auto grid size-7 place-items-center rounded-full tabular-nums',
                                                    'bg-ink font-bold text-white dark:bg-white dark:text-ink' => $hari['hariIni'],
                                                    'text-text/75' => ! $hari['hariIni'],
                                                ])>{{ $hari['tanggal']->day }}</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </li>
            @endforeach
        </ul>

        <ul class="mt-6 flex flex-wrap gap-x-5 gap-y-2 text-sm text-muted" aria-label="Legenda warna bidang">
            @foreach ($bidang as $b)
                <li class="flex items-center gap-2"><span class="size-3 rounded-full" style="background: color-mix(in oklab, {{ $b->warna }} 65%, white)"></span>{{ $b->nama }}</li>
            @endforeach
            <li class="flex items-center gap-2"><span class="size-3 rounded-full bg-aksara ring-1 ring-ink"></span>Kegiatan umum AKSARA</li>
        </ul>
    </section>

    {{-- 3. Agenda bulan yang dipilih, di atas latar laut supaya terpisah jelas dari kalender setahun. --}}
    <section id="agenda-bulan" class="bg-laut scroll-mt-24">
        <div class="container-lebar py-14 lg:py-20">
            <p class="halte">Isi bulan</p>
            <h2 class="text-[clamp(2rem,1.2rem+2.6vw,3.25rem)] leading-[1.05] capitalize">Agenda {{ $bulan->translatedFormat('F Y') }}</h2>

            @if ($daftar->isEmpty() && $kegiatan->isEmpty())
                <div class="mt-8 flex flex-col items-start gap-5 rounded-[28px] bg-surface p-6 sm:flex-row sm:items-center">
                    <x-aksa class="w-20 shrink-0" aria-hidden="true" />
                    <div class="flex-1">
                        <p class="font-bold">{{ $bulan->endOfMonth()->isPast() ? 'Tidak ada agenda di bulan ini.' : 'Jadwal bulan ini menyusul.' }}</p>
                        <p class="text-sm text-muted">Pilih bulan bertanda angka di kalender di atas, atau lihat agenda terdekat.</p>
                    </div>
                    @if ($utama)
                        <x-tombol-pil :href="route('kalender', ['bulan' => $utama->mulai->format('Y-m')]).'#agenda-bulan'">Ke bulan agenda terdekat</x-tombol-pil>
                    @endif
                </div>
            @else
                <ol class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($kegiatan as $k)
                        <li><x-kegiatan-aksara :kegiatan="$k" class="h-full rounded-[24px] bg-surface p-5" /></li>
                    @endforeach
                    @foreach ($daftar as $a)
                        <li id="agenda-{{ $a->id }}" style="--lomba: {{ $a->lomba->bidang->warna }}" class="group/agenda scroll-mt-28">
                            <a href="{{ route('lomba.show', $a->lomba) }}"
                                class="group relative flex h-full items-center gap-5 overflow-hidden rounded-[24px] border-2 border-transparent bg-surface p-5 pr-24 transition duration-300 hover:-translate-y-1 hover:border-[color:var(--lomba)] group-target/agenda:border-ink">
                                <span class="flex w-20 shrink-0 flex-col items-center rounded-[18px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-3 text-ink">
                                    <span class="text-3xl leading-none font-extrabold tabular-nums">{{ $a->mulai->format('d') }}</span>
                                    <span class="mt-0.5 text-xs font-bold">{{ $a->mulai->translatedFormat('M Y') }}</span>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="text-xs font-extrabold text-lomba">{{ $a->labelJarak() }}</span>
                                    <span class="mt-1 block text-lg leading-snug font-bold">{{ $a->nama_tahap }}</span>
                                    <span class="block truncate text-sm text-muted">{{ $a->lomba->nama }}</span>
                                    <span class="mt-2 flex flex-wrap items-center gap-2">
                                        <x-bidang-badge :bidang="$a->lomba->bidang" />
                                        @if ($a->is_tenggat)<x-badge tone="warning" icon="clock">Tenggat</x-badge>@endif
                                        @if ($a->selesai && ! $a->selesai->isSameDay($a->mulai))
                                            <span class="text-xs text-muted">sampai {{ $a->selesai->translatedFormat('d M') }}</span>
                                        @endif
                                    </span>
                                </span>
                                <x-maskot :slug="$a->lomba->bidang->slug" class="absolute right-4 bottom-3 w-16 transition duration-300 group-hover:-translate-y-1 group-hover:-rotate-6" />
                            </a>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>
</x-layouts.publik>
