<x-layouts.publik :title="$pengumuman->judul">
    <article class="container-page max-w-3xl py-10">
        <a href="{{ route('pengumuman.index') }}" class="mb-6 inline-flex items-center gap-1 text-sm text-muted hover:text-text">
            <x-icon name="arrow-left" class="size-4" /> Semua pengumuman
        </a>
        <div class="flex flex-wrap items-center gap-2 text-sm text-muted">
            @if ($pengumuman->disematkan)<x-badge tone="warning" icon="pin">Disematkan</x-badge>@endif
            @if ($pengumuman->lomba)<x-bidang-badge :bidang="$pengumuman->lomba->bidang" />@endif
            <time datetime="{{ $pengumuman->terbit_pada?->toIso8601String() }}">{{ $pengumuman->terbit_pada?->translatedFormat('l, d F Y · H:i') }}</time>
        </div>
        <h1 class="mt-4">{{ $pengumuman->judul }}</h1>
        <p class="mt-2 text-sm text-muted">Oleh {{ $pengumuman->penulis->nama }}</p>
        <div class="prose-aksara mt-8 rounded-[20px] border border-line bg-surface p-6 text-[17px] sm:p-8">{{ $pengumuman->isi }}</div>
        @if ($pengumuman->lomba)
            <div class="mt-6">
                <x-button :href="route('lomba.show', $pengumuman->lomba)" variant="secondary" icon="trophy">Lihat {{ $pengumuman->lomba->nama }}</x-button>
            </div>
        @endif
    </article>
</x-layouts.publik>
