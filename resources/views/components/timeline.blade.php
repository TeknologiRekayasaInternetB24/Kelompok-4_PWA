{{-- Timeline tahapan lomba. --}}
@props(['tahapan', 'warna' => '#536DFE'])
<ol class="relative space-y-5 border-l-2 border-line pl-6" style="--lomba: {{ $warna }}">
    @foreach ($tahapan as $tahap)
        @php $lewat = ($tahap->selesai ?? $tahap->mulai)->isPast() && ! ($tahap->selesai ?? $tahap->mulai)->isToday(); @endphp
        <li class="relative">
            <span @class([
                'absolute -left-[33px] top-1 grid size-4 place-items-center rounded-full ring-4 ring-surface',
                'bg-[color:var(--lomba)]' => ! $lewat,
                'bg-line' => $lewat,
            ])></span>
            <div class="flex flex-wrap items-center gap-2">
                <p @class(['font-semibold', 'text-muted' => $lewat])>{{ $tahap->nama_tahap }}</p>
                @if ($tahap->is_tenggat)
                    <x-badge tone="warning" icon="clock">Tenggat</x-badge>
                @endif
                @if ($lewat)
                    <x-badge tone="neutral" icon="check">Lewat</x-badge>
                @endif
            </div>
            <p class="mt-0.5 text-sm text-muted">
                <time datetime="{{ $tahap->mulai->toDateString() }}">{{ $tahap->mulai->translatedFormat('d M Y') }}</time>
                @if ($tahap->selesai && ! $tahap->selesai->isSameDay($tahap->mulai))
                    – <time datetime="{{ $tahap->selesai->toDateString() }}">{{ $tahap->selesai->translatedFormat('d M Y') }}</time>
                @endif
            </p>
            @if ($tahap->keterangan)
                <p class="mt-1 text-sm text-text/80">{{ $tahap->keterangan }}</p>
            @endif
        </li>
    @endforeach
</ol>
