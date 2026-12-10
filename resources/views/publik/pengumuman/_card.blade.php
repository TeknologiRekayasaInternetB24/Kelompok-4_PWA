{{-- Kartu pengumuman. `utama` (opsional) menonjolkan pengumuman terbaru dengan judul lebih besar. --}}
@php $utama = $utama ?? false; @endphp
<article @class([
    'group relative flex flex-col gap-3 rounded-[16px] border border-line bg-surface p-5 transition duration-300 hover:-translate-y-0.5 hover:border-brand',
    'md:row-span-1 md:p-6' => $utama,
])>
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-muted">
        @if ($p->disematkan)
            <x-badge tone="warning" icon="pin">Disematkan</x-badge>
        @endif
        @if ($p->lomba)
            <x-bidang-badge :bidang="$p->lomba->bidang" />
        @endif
        <time datetime="{{ $p->terbit_pada->toIso8601String() }}">{{ $p->terbit_pada->translatedFormat('d M Y') }}</time>
    </div>
    <h3 @class(['leading-snug font-bold', 'text-xl' => $utama, 'text-lg' => ! $utama])>
        <a href="{{ route('pengumuman.show', $p) }}" class="after:absolute after:inset-0 after:rounded-[16px] group-hover:underline group-hover:underline-offset-4">{{ $p->judul }}</a>
    </h3>
    <p class="line-clamp-3 text-sm text-muted">{{ $p->isi }}</p>
</article>
