{{--
    @fitur Satu baris kegiatan AKSARA (dikelola di /admin/agenda, KalenderService::kegiatan). Kegiatan tanpa tanggal pasti
    hanya menampilkan bulannya, disertai keterangan bahwa tanggalnya menyusul.
--}}
@props(['kegiatan'])
<div style="--lomba: {{ $kegiatan['warna'] }}" {{ $attributes->class('flex items-center gap-3') }}>
    <span class="flex w-12 shrink-0 flex-col items-center rounded-[12px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-1.5 text-ink" aria-hidden="true">
        @if ($kegiatan['tanggal'])
            <span class="text-lg leading-none font-extrabold tabular-nums">{{ $kegiatan['tanggal']->format('d') }}</span>
        @else
            <x-icon name="calendar" class="size-[18px]" />
        @endif
        <span class="text-[11px] font-bold">{{ $kegiatan['bulan']->translatedFormat('M') }}</span>
    </span>
    <span class="min-w-0">
        <span class="block text-sm leading-snug font-bold">{{ $kegiatan['nama'] }}</span>
        <span class="block text-xs text-muted">{{ $kegiatan['waktu'] }}{{ $kegiatan['tanggal'] ? '' : ', tanggal menyusul' }}</span>
    </span>
</div>
