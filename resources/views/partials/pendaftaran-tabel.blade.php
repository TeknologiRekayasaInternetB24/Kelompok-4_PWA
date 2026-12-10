{{-- Tabel pendaftaran (admin & dosen). Param: $pendaftaran (paginator), $detailRoute --}}
@if ($pendaftaran->isEmpty())
    <x-empty-state icon="clipboard" title="Tidak ada pendaftaran" message="Belum ada data yang sesuai filter." />
@else
    <x-responsive-table>
        <thead><tr><th>Tim</th><th>Lomba</th><th>Pembimbing</th><th>Berkas</th><th>Diajukan</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @foreach ($pendaftaran as $p)
                <tr>
                    <td><p class="font-semibold">{{ $p->tim->nama }}</p><p class="text-xs text-muted">Ketua: {{ $p->tim->ketua->nama }}</p></td>
                    <td><p>{{ $p->lomba->nama }}</p><x-bidang-badge :bidang="$p->tim->bidang" class="mt-1" /></td>
                    <td>{{ $p->tim->dosenPembimbing?->nama ?? '-' }}</td>
                    <td>{{ $p->berkas_count }}</td>
                    <td class="whitespace-nowrap">{{ $p->diajukan_pada?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td><x-status :value="$p->status" /></td>
                    <td class="text-right"><x-button :href="route($detailRoute, $p)" :variant="$p->status === \App\Enums\PendaftaranStatus::Diajukan ? 'primary' : 'secondary'" size="sm">{{ $p->status === \App\Enums\PendaftaranStatus::Diajukan ? 'Verifikasi' : 'Detail' }}</x-button></td>
                </tr>
            @endforeach
        </tbody>
        <x-slot:mobile>
            @foreach ($pendaftaran as $p)
                <a href="{{ route($detailRoute, $p) }}" class="block space-y-1 p-4">
                    <div class="flex items-start justify-between gap-2"><p class="font-semibold">{{ $p->tim->nama }}</p><x-status :value="$p->status" /></div>
                    <p class="text-sm text-muted">{{ $p->lomba->nama }}</p>
                    <p class="text-xs text-muted">{{ $p->berkas_count }} berkas · {{ $p->diajukan_pada?->translatedFormat('d M Y') ?? 'belum diajukan' }}</p>
                </a>
            @endforeach
        </x-slot:mobile>
    </x-responsive-table>
    {{ $pendaftaran->links() }}
@endif
