{{--
    @fitur Deret kartu 12 bulan (KalenderService::duaBelasBulan), digeser per bulan. Dipakai di beranda publik
    dan beranda mahasiswa. Pembungkusnya wajib punya x-data; deretnya tersedia sebagai $refs.deret.
--}}
@props(['timeline'])
<ol x-ref="deret" {{ $attributes->class('-mx-[clamp(1rem,4vw,4rem)] flex snap-x snap-mandatory scroll-px-[clamp(1rem,4vw,4rem)] gap-4 overflow-x-auto px-[clamp(1rem,4vw,4rem)] pb-2 [scrollbar-width:thin]') }}>
    @foreach ($timeline as ['bulan' => $bulan, 'acara' => $acara, 'kegiatan' => $kegiatan])
        <li @class([
            'flex w-[82%] text-text shrink-0 snap-start flex-col rounded-[24px] border p-5 sm:w-[calc((100%-1rem)/2)] min-[900px]:w-[calc((100%-2rem)/3)] lg:w-[calc((100%-3rem)/4)]',
            'border-brand bg-surface ring-2 ring-brand/25' => $loop->first,
            'border-line bg-surface' => ! $loop->first,
        ])>
            <div class="mb-4 flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                <h3 class="text-xl whitespace-nowrap">{{ $bulan->translatedFormat('F') }} <span class="text-muted">{{ $bulan->year }}</span></h3>
                @if ($loop->first)
                    <span class="rounded-full bg-primary px-2.5 py-1 text-xs font-bold whitespace-nowrap text-white">Bulan ini</span>
                @elseif ($acara->isNotEmpty() || $kegiatan->isNotEmpty())
                    <span class="text-xs font-bold whitespace-nowrap text-muted">{{ $acara->count() + $kegiatan->count() }} kegiatan</span>
                @endif
            </div>
            @foreach ($acara->take(4) as $t)
                <a href="{{ route('lomba.show', $t->lomba) }}" style="--lomba: {{ $t->lomba->bidang->warna }}"
                    class="flex items-center gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span class="flex w-12 shrink-0 flex-col items-center rounded-[12px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-1.5 text-ink">
                        <span class="text-lg leading-none font-extrabold tabular-nums">{{ $t->mulai->format('d') }}</span>
                        <span class="text-[11px] font-bold">{{ $t->mulai->translatedFormat('M') }}</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold">{{ $t->nama_tahap }}</span>
                        <span class="block truncate text-xs text-muted">{{ $t->lomba->nama }}</span>
                    </span>
                </a>
            @endforeach
            @foreach ($kegiatan as $k)
                <x-kegiatan-aksara :kegiatan="$k" @class(['py-3 last:pb-0', 'border-t border-line/60' => ! $loop->first || $acara->isNotEmpty(), 'pt-0' => $loop->first && $acara->isEmpty()]) />
            @endforeach
            @if ($acara->isEmpty() && $kegiatan->isEmpty())
                <p class="my-auto flex flex-col items-center gap-2 py-6 text-center text-sm text-muted"><x-icon name="calendar" class="text-lomba size-6" /> Menyusul</p>
            @endif
            @if ($acara->count() > 4)
                <a href="{{ route('kalender', ['bulan' => $bulan->format('Y-m')]) }}" class="mt-3 text-sm font-bold text-brand hover:underline">+{{ $acara->count() - 4 }} jadwal lomba lainnya</a>
            @endif
        </li>
    @endforeach
</ol>
