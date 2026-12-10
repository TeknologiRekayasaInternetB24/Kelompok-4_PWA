<x-layouts.app title="Pendaftaran">
    <x-page-header title="Pendaftaran Lomba" subtitle="Status pendaftaran seluruh tim Anda.">
        <x-slot:actions>
            <x-button :href="route('mahasiswa.pendaftaran.create')" icon="plus">Daftar Lomba</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($pendaftaran->isEmpty())
        <x-empty-state icon="clipboard" title="Belum ada pendaftaran" message="Ketua tim dapat mendaftarkan tim ke lomba yang sedang dibuka.">
            <x-button :href="route('mahasiswa.pendaftaran.create')" icon="plus">Daftar Lomba</x-button>
        </x-empty-state>
    @else
        <x-responsive-table>
            <thead>
                <tr><th>Lomba</th><th>Tim</th><th>Berkas</th><th>Tenggat berikutnya</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($pendaftaran as $p)
                    <tr>
                        <td><p class="font-semibold">{{ $p->lomba->nama }}</p><x-bidang-badge :bidang="$p->lomba->bidang" class="mt-1" /></td>
                        <td>{{ $p->tim->nama }}</td>
                        <td>{{ $p->berkas_count }} berkas</td>
                        <td>{{ $p->lomba->tenggatBerikutnya?->mulai->translatedFormat('d M Y') ?? '-' }}</td>
                        <td><x-status :value="$p->status" /></td>
                        <td class="text-right"><x-button :href="route('mahasiswa.pendaftaran.show', $p)" variant="secondary" size="sm">Detail</x-button></td>
                    </tr>
                @endforeach
            </tbody>
            <x-slot:mobile>
                @foreach ($pendaftaran as $p)
                    <a href="{{ route('mahasiswa.pendaftaran.show', $p) }}" class="block space-y-2 p-4">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold">{{ $p->lomba->nama }}</p>
                            <x-status :value="$p->status" />
                        </div>
                        <p class="text-sm text-muted">Tim {{ $p->tim->nama }} · {{ $p->berkas_count }} berkas</p>
                    </a>
                @endforeach
            </x-slot:mobile>
        </x-responsive-table>
    @endif
</x-layouts.app>
