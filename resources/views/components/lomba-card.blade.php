{{--
    Kartu katalog. Pita atas memakai warna bidang 65% (sama dengan kotak tanggal di beranda) dan maskot
    bidangnya menyembul, supaya kartu langsung terbaca bidangnya. Tenggat berikutnya di kaki kartu.
--}}
@props(['lomba'])
<article style="--lomba: {{ $lomba->bidang->warna }}"
    class="group relative flex flex-col overflow-hidden rounded-[24px] bg-surface ring-1 ring-line transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-1.5 hover:ring-2 hover:ring-[color:var(--lomba)]">
    <div class="relative h-24 bg-[color-mix(in_oklab,var(--lomba)_65%,white)] px-5 pt-4 text-ink">
        <span class="text-sm font-extrabold">{{ $lomba->bidang->nama }}</span>
        <x-maskot :slug="$lomba->bidang->slug" class="absolute right-4 -bottom-5 w-20 drop-shadow-[0_4px_0_rgb(1_12_43_/_0.15)] transition duration-300 group-hover:-translate-y-1 group-hover:-rotate-6" />
    </div>
    <div class="flex flex-1 flex-col gap-3 p-5 pt-6">
        <x-status :value="$lomba->status" class="self-start" />
        <h3 class="pr-6 text-xl leading-snug font-extrabold">
            <a href="{{ route('lomba.show', $lomba) }}" class="after:absolute after:inset-0 after:rounded-[24px]">{{ $lomba->nama }}</a>
        </h3>
        <p class="line-clamp-2 text-sm text-muted">{{ $lomba->deskripsi }}</p>
        <p class="mt-auto truncate pt-1 text-xs text-muted">{{ $lomba->penyelenggara ?? 'Kemendiktisaintek' }} · {{ $lomba->jenjang ?? '-' }} · {{ $lomba->tahun }}</p>
    </div>
    <div class="flex items-center gap-3 border-t border-line px-5 py-3">
        @if ($lomba->tenggatBerikutnya)
            <span class="flex w-12 shrink-0 flex-col items-center rounded-[12px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-1 text-ink">
                <span class="text-lg leading-none font-extrabold tabular-nums">{{ $lomba->tenggatBerikutnya->mulai->format('d') }}</span>
                <span class="text-[10px] font-bold">{{ $lomba->tenggatBerikutnya->mulai->translatedFormat('M') }}</span>
            </span>
            <span class="min-w-0 text-sm">
                <span class="block truncate font-bold">{{ $lomba->tenggatBerikutnya->nama_tahap }}</span>
                <span class="block text-xs text-muted">{{ $lomba->tenggatBerikutnya->labelJarak() }}</span>
            </span>
        @else
            <x-icon name="clock" class="size-4 shrink-0 text-muted" />
            <span class="text-sm text-muted">Belum ada tenggat mendatang</span>
        @endif
    </div>
</article>
