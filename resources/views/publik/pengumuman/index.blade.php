<x-layouts.publik title="Pengumuman">
    <div class="container-page py-10">
        <div class="mb-8">
            <p class="halte">Kabar komunitas</p>
            <h1>Pengumuman</h1>
            <p class="mt-2 text-muted">Kabar terbaru seputar lomba dan kegiatan AKSARA.</p>
        </div>
        @if ($pengumuman->isEmpty())
            <x-empty-state icon="megaphone" title="Belum ada pengumuman" message="Pengurus AKSARA belum menerbitkan pengumuman. Info lomba terbaru tetap bisa dilihat di katalog.">
                <x-button :href="route('lomba.index')" variant="secondary" icon="trophy">Buka katalog lomba</x-button>
            </x-empty-state>
        @else
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($pengumuman as $p)
                    @include('publik.pengumuman._card', ['p' => $p])
                @endforeach
            </div>
            {{ $pengumuman->links() }}
        @endif
    </div>
</x-layouts.publik>
