<x-layouts.app title="Jadwal Bimbingan">
    <x-page-header title="Jadwal Bimbingan" subtitle="Jadwal bimbingan untuk tim binaan Anda.">
        <x-slot:actions>
            <x-button :href="route('dosen.bimbingan.create')" icon="plus">Jadwalkan</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($jadwal->isEmpty())
        <x-empty-state icon="calendar" title="Belum ada jadwal bimbingan">
            <x-button :href="route('dosen.bimbingan.create')" icon="plus">Jadwalkan</x-button>
        </x-empty-state>
    @else
        <x-responsive-table>
            <thead><tr><th>Jadwal</th><th>Tim</th><th>Tipe</th><th>Lokasi / tautan</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach ($jadwal as $b)
                    <tr>
                        <td class="font-semibold whitespace-nowrap">{{ $b->jadwal->translatedFormat('d M Y · H:i') }}</td>
                        <td>{{ $b->tim->nama }}<br><x-bidang-badge :bidang="$b->tim->bidang" class="mt-1" /></td>
                        <td>{{ $b->tipe->label() }}</td>
                        <td class="max-w-56 break-all">{{ $b->lokasi_atau_link ?? '-' }}</td>
                        <td><x-status :value="$b->status" /></td>
                        <td class="text-right"><x-button :href="route('dosen.bimbingan.edit', $b)" variant="secondary" size="sm" icon="pencil">Ubah</x-button></td>
                    </tr>
                @endforeach
            </tbody>
            <x-slot:mobile>
                @foreach ($jadwal as $b)
                    <a href="{{ route('dosen.bimbingan.edit', $b) }}" class="block space-y-1 p-4">
                        <div class="flex items-center justify-between gap-2"><p class="font-semibold">{{ $b->jadwal->translatedFormat('d M Y · H:i') }}</p><x-status :value="$b->status" /></div>
                        <p class="text-sm text-muted">{{ $b->tim->nama }} · {{ $b->tipe->label() }}</p>
                    </a>
                @endforeach
            </x-slot:mobile>
        </x-responsive-table>
    @endif
</x-layouts.app>
