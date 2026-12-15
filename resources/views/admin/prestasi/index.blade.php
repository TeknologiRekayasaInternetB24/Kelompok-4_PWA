<x-layouts.app title="Kelola Prestasi">
    <x-page-header title="Kelola Prestasi" subtitle="Prestasi yang ditandai tampil akan muncul di bagian Prestasi pada beranda.">
        <x-slot:actions><x-button :href="route('admin.prestasi.create')" icon="plus">Catat Prestasi</x-button></x-slot:actions>
    </x-page-header>

    @if ($prestasi->isEmpty())
        <x-empty-state icon="trophy" title="Belum ada prestasi" message="Catat juara pertama beserta foto atau videonya." />
    @else
        <x-responsive-table>
            <thead><tr><th>Prestasi</th><th>Tim</th><th>Tahun</th><th>Media</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($prestasi as $p)
                    <tr>
                        <td><p class="font-semibold">{{ $p->peringkat }}</p><p class="text-xs text-muted">{{ $p->namaLomba() }}</p></td>
                        <td>{{ $p->tim?->nama ?? '-' }}</td>
                        <td class="tabular-nums">{{ $p->tahun }}</td>
                        <td>{{ $p->media_path ? ($p->isVideo() ? 'Video' : 'Foto') : '-' }}</td>
                        <td>
                            @if ($p->ditampilkan)<x-badge tone="success">Tampil</x-badge>
                            @else<x-badge tone="neutral">Disembunyikan</x-badge>@endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <x-button :href="route('admin.prestasi.edit', $p)" variant="secondary" size="sm" icon="pencil">Ubah</x-button>
                            <form method="POST" action="{{ route('admin.prestasi.destroy', $p) }}" class="inline" data-confirm="Hapus prestasi ini?">
                                @csrf @method('DELETE')
                                <x-button variant="ghost" size="sm" icon="trash" aria-label="Hapus" />
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <x-slot:mobile>
                @foreach ($prestasi as $p)
                    <a href="{{ route('admin.prestasi.edit', $p) }}" class="block space-y-1 p-4">
                        <p class="font-semibold">{{ $p->peringkat }}</p>
                        <p class="text-xs text-muted">{{ $p->namaLomba() }}, {{ $p->tahun }}, {{ $p->ditampilkan ? 'tampil' : 'disembunyikan' }}</p>
                    </a>
                @endforeach
            </x-slot:mobile>
        </x-responsive-table>
        {{ $prestasi->links() }}
    @endif
</x-layouts.app>
