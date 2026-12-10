<x-layouts.app title="Kelola Pengumuman">
    <x-page-header title="Kelola Pengumuman" subtitle="Pengumuman dengan tanggal terbit di masa depan belum tampil publik.">
        <x-slot:actions><x-button :href="route('admin.pengumuman.create')" icon="plus">Tulis Pengumuman</x-button></x-slot:actions>
    </x-page-header>

    @if ($pengumuman->isEmpty())
        <x-empty-state icon="megaphone" title="Belum ada pengumuman" />
    @else
        <x-responsive-table>
            <thead><tr><th>Judul</th><th>Lomba</th><th>Terbit</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($pengumuman as $p)
                    <tr>
                        <td><p class="font-semibold">@if ($p->disematkan)<x-icon name="pin" class="inline size-4 text-warning" /> @endif{{ $p->judul }}</p><p class="text-xs text-muted">oleh {{ $p->penulis->nama }}</p></td>
                        <td>{{ $p->lomba?->nama ?? '-' }}</td>
                        <td class="whitespace-nowrap">{{ $p->terbit_pada?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                        <td>
                            @if ($p->isTerbit())<x-badge tone="success">Terbit</x-badge>
                            @elseif ($p->terbit_pada)<x-badge tone="info" icon="clock">Terjadwal</x-badge>
                            @else<x-badge tone="neutral">Draf</x-badge>@endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <x-button :href="route('admin.pengumuman.edit', $p)" variant="secondary" size="sm" icon="pencil">Ubah</x-button>
                            <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}" class="inline" data-confirm="Hapus pengumuman ini?">
                                @csrf @method('DELETE')
                                <x-button variant="ghost" size="sm" icon="trash" aria-label="Hapus" />
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <x-slot:mobile>
                @foreach ($pengumuman as $p)
                    <a href="{{ route('admin.pengumuman.edit', $p) }}" class="block space-y-1 p-4">
                        <p class="font-semibold">{{ $p->judul }}</p>
                        <p class="text-xs text-muted">{{ $p->terbit_pada?->translatedFormat('d M Y H:i') ?? 'Belum dijadwalkan' }}</p>
                    </a>
                @endforeach
            </x-slot:mobile>
        </x-responsive-table>
        {{ $pengumuman->links() }}
    @endif
</x-layouts.app>
