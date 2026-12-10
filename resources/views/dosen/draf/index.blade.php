<x-layouts.app title="Review Draf">
    <x-page-header title="Review Draf" subtitle="Draf dari tim binaan yang menunggu umpan balik Anda." />

    @if ($draf->isEmpty())
        <x-empty-state icon="check-circle" title="Tidak ada draf menunggu" message="Draf baru dari tim binaan akan muncul di sini." />
    @else
        <x-responsive-table>
            <thead><tr><th>Versi</th><th>Judul</th><th>Tim</th><th>Diunggah</th><th></th></tr></thead>
            <tbody>
                @foreach ($draf as $d)
                    <tr>
                        <td class="font-bold">v{{ $d->versi }}</td>
                        <td>{{ $d->judul }}</td>
                        <td>{{ $d->tim->nama }}<br><x-bidang-badge :bidang="$d->tim->bidang" class="mt-1" /></td>
                        <td>{{ $d->pengunggah->nama }}<br><span class="text-xs text-muted">{{ $d->created_at->diffForHumans() }}</span></td>
                        <td class="text-right"><x-button :href="route('dosen.draf.show', $d)" size="sm" icon="chat">Review</x-button></td>
                    </tr>
                @endforeach
            </tbody>
            <x-slot:mobile>
                @foreach ($draf as $d)
                    <a href="{{ route('dosen.draf.show', $d) }}" class="block p-4">
                        <p class="font-semibold">v{{ $d->versi }} · {{ $d->judul }}</p>
                        <p class="text-sm text-muted">{{ $d->tim->nama }} · {{ $d->created_at->diffForHumans() }}</p>
                    </a>
                @endforeach
            </x-slot:mobile>
        </x-responsive-table>
    @endif
</x-layouts.app>
