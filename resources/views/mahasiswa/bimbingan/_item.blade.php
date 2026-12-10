<div class="flex items-start gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0">
    <span class="grid size-10 shrink-0 place-items-center rounded-[10px] bg-brand/15 text-brand">
        <x-icon :name="$b->tipe === \App\Enums\BimbinganTipe::Online ? 'video' : 'map-pin'" class="size-5" />
    </span>
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-2">
            <p class="font-semibold">{{ $b->jadwal->translatedFormat('l, d M Y · H:i') }}</p>
            <x-status :value="$b->status" />
        </div>
        <p class="text-sm text-muted">Tim {{ $b->tim->nama }} · {{ $b->dosen->nama ?? '' }} · {{ $b->tipe->label() }}</p>
        @if ($b->lokasi_atau_link)
            @if (str_starts_with($b->lokasi_atau_link, 'http'))
                <a href="{{ $b->lokasi_atau_link }}" target="_blank" rel="noopener noreferrer" class="text-sm break-all text-brand hover:underline">{{ $b->lokasi_atau_link }}</a>
            @else
                <p class="text-sm">{{ $b->lokasi_atau_link }}</p>
            @endif
        @endif
        @if ($b->catatan)
            <p class="mt-1 text-sm text-text/80">{{ $b->catatan }}</p>
        @endif
    </div>
</div>
