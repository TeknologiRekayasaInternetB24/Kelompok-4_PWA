<x-layouts.app title="Kelola Lomba">
    <x-page-header title="Kelola Lomba" :back="route('admin.bidang.index')" subtitle="Lomba berstatus Draf tidak tampil di halaman publik.">
        <x-slot:actions><x-button :href="route('admin.lomba.create')" icon="plus">Tambah Lomba</x-button></x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_200px_200px_auto]">
        <div>
            <label for="q" class="sr-only">Cari</label>
            <input id="q" type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama lomba" class="field">
        </div>
        <div>
            <label for="bidang" class="sr-only">Bidang</label>
            <select id="bidang" name="bidang" class="field">
                <option value="">Semua bidang</option>
                @foreach ($bidang as $b)<option value="{{ $b->slug }}" @selected(($filter['bidang'] ?? '') === $b->slug)>{{ $b->nama }}</option>@endforeach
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

    @if ($lomba->isEmpty())
        <x-empty-state icon="trophy" title="Tidak ada lomba" message="Ubah filter atau tambahkan lomba baru." />
    @else
        <x-responsive-table>
            <thead><tr><th>Lomba</th><th>Bidang</th><th>Tahun</th><th>Tahapan</th><th>Pendaftar</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($lomba as $l)
                    <tr>
                        <td><a href="{{ route('admin.lomba.show', $l) }}" class="font-semibold hover:text-brand">{{ $l->nama }}</a><p class="text-xs text-muted">{{ $l->penyelenggara }}</p></td>
                        <td><x-bidang-badge :bidang="$l->bidang" /></td>
                        <td>{{ $l->tahun }}</td>
                        <td>{{ $l->tahapan_count }}</td>
                        <td>{{ $l->pendaftaran_count }}</td>
                        <td><x-status :value="$l->status" /></td>
                        <td class="text-right whitespace-nowrap">
                            <x-button :href="route('admin.lomba.edit', $l)" variant="ghost" size="sm" icon="pencil" aria-label="Ubah {{ $l->nama }}" />
                            <x-button :href="route('admin.lomba.show', $l)" variant="secondary" size="sm">Kelola</x-button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <x-slot:mobile>
                @foreach ($lomba as $l)
                    <a href="{{ route('admin.lomba.show', $l) }}" class="block space-y-2 p-4">
                        <div class="flex items-start justify-between gap-2"><p class="font-semibold">{{ $l->nama }}</p><x-status :value="$l->status" /></div>
                        <div class="flex items-center gap-2 text-xs text-muted"><x-bidang-badge :bidang="$l->bidang" /> {{ $l->tahun }} · {{ $l->pendaftaran_count }} pendaftar</div>
                    </a>
                @endforeach
            </x-slot:mobile>
        </x-responsive-table>
        {{ $lomba->links() }}
    @endif
</x-layouts.app>
