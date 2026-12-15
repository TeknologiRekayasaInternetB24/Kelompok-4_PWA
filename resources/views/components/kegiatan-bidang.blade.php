{{--
    @fitur Agenda AKSARA (dikelola di /admin/agenda) dan dosen pembina satu bidang, untuk dibandingkan dengan lombanya
    di halaman admin. `kegiatan` berasal dari KalenderService::kegiatan().
--}}
@props(['kegiatan', 'pembina' => []])
<div {{ $attributes->class('space-y-3 text-sm') }}>
    <div>
        <p class="text-xs text-muted">Agenda AKSARA</p>
        @if ($kegiatan->isEmpty())
            <p>Belum ada agenda khusus bidang ini.</p>
        @else
            <ul class="mt-1 space-y-1.5">
                @foreach ($kegiatan as $k)
                    <li><span class="font-semibold">{{ $k['nama'] }}</span><span class="block text-xs text-muted">{{ $k['waktu'] ?? 'Menyusul' }}</span></li>
                @endforeach
            </ul>
        @endif
    </div>
    @if ($pembina)
        <div><p class="text-xs text-muted">Dosen pembina</p><p class="font-semibold">{{ implode(', ', $pembina) }}</p></div>
    @endif
</div>
