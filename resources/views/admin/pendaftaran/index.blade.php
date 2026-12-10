<x-layouts.app title="Pendaftaran">
    <x-page-header title="Pendaftaran & Verifikasi" subtitle="Rekap peserta seluruh lomba.">
        <x-slot:actions>
            <x-button :href="route('admin.pendaftaran.export', $filter)" variant="secondary" icon="download">Ekspor CSV</x-button>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_260px_200px_auto]">
        <div><label for="q" class="sr-only">Cari tim</label><input id="q" type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama tim" class="field"></div>
        <div>
            <label for="lomba" class="sr-only">Lomba</label>
            <select id="lomba" name="lomba" class="field">
                <option value="">Semua lomba</option>
                @foreach ($lomba as $l)<option value="{{ $l->id }}" @selected((string) ($filter['lomba'] ?? '') === (string) $l->id)>{{ $l->nama }} ({{ $l->tahun }})</option>@endforeach
            </select>
        </div>
        <div>
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="field">
                <option value="">Semua status</option>
                @foreach ($statusOptions as $v => $l)<option value="{{ $v }}" @selected(($filter['status'] ?? '') === $v)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <x-button variant="secondary" icon="search">Filter</x-button>
    </form>

    @include('partials.pendaftaran-tabel', ['detailRoute' => 'admin.pendaftaran.show'])
</x-layouts.app>
