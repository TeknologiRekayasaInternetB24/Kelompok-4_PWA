<x-layouts.app title="Verifikasi Berkas">
    <x-page-header title="Verifikasi Berkas" subtitle="Pendaftaran lomba dari tim binaan Anda." />

    <nav class="-mx-4 mb-6 overflow-x-auto px-4" aria-label="Filter status">
        <ul class="flex gap-2">
            <li><a href="{{ route('dosen.pendaftaran.index') }}" @class(['inline-flex min-h-10 items-center rounded-full border px-4 text-sm font-semibold whitespace-nowrap', 'border-primary bg-primary text-white' => empty($filter['status']), 'border-line text-muted' => ! empty($filter['status'])])>Semua</a></li>
            @foreach ($statusOptions as $v => $l)
                <li><a href="{{ route('dosen.pendaftaran.index', ['status' => $v]) }}" @class(['inline-flex min-h-10 items-center rounded-full border px-4 text-sm font-semibold whitespace-nowrap', 'border-primary bg-primary text-white' => ($filter['status'] ?? '') === $v, 'border-line text-muted' => ($filter['status'] ?? '') !== $v])>{{ $l }}</a></li>
            @endforeach
        </ul>
    </nav>

    @include('partials.pendaftaran-tabel', ['detailRoute' => 'dosen.pendaftaran.show'])
</x-layouts.app>
