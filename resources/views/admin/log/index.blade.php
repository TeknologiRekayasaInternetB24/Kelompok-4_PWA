<x-layouts.app title="Log Aktivitas">
    <x-page-header title="Log Aktivitas" subtitle="Aksi penting: persetujuan akun, perubahan peran, verifikasi, status lomba, penghapusan." />

    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <label for="aksi" class="sr-only">Jenis aksi</label>
        <select id="aksi" name="aksi" class="field w-full sm:w-64" onchange="this.form.submit()">
            <option value="">Semua aksi</option>
            @foreach (['akun' => 'Akun', 'pendaftaran' => 'Pendaftaran', 'lomba' => 'Lomba', 'agenda' => 'Agenda', 'tim' => 'Tim', 'auth' => 'Autentikasi', 'pengumuman' => 'Pengumuman', 'bidang' => 'Bidang'] as $v => $l)
                <option value="{{ $v }}" @selected(($filter['aksi'] ?? '') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </form>

    @if ($log->isEmpty())
        <x-empty-state icon="list" title="Belum ada aktivitas" />
    @else
        <x-responsive-table>
            <thead><tr><th>Waktu</th><th>Pelaku</th><th>Aksi</th><th>Subjek</th><th>Detail</th><th>IP</th></tr></thead>
            <tbody>
                @foreach ($log as $l)
                    <tr>
                        <td class="whitespace-nowrap">{{ $l->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td>{{ $l->pelaku?->nama ?? 'Sistem' }}</td>
                        <td><code class="rounded bg-base px-1.5 py-0.5 text-xs text-info">{{ $l->aksi }}</code></td>
                        <td class="text-xs">{{ $l->subjekLabel() }}</td>
                        <td class="max-w-64 text-xs break-all text-muted">{{ $l->detail ? json_encode($l->detail, JSON_UNESCAPED_UNICODE) : '-' }}</td>
                        <td class="text-xs text-muted">{{ $l->ip }}</td>
                    </tr>
                @endforeach
            </tbody>
            <x-slot:mobile>
                @foreach ($log as $l)
                    <div class="space-y-1 p-4 text-sm">
                        <code class="text-xs text-info">{{ $l->aksi }}</code>
                        <p>{{ $l->pelaku?->nama ?? 'Sistem' }} · {{ $l->subjekLabel() }}</p>
                        <p class="text-xs text-muted">{{ $l->created_at->translatedFormat('d M Y H:i') }}</p>
                    </div>
                @endforeach
            </x-slot:mobile>
        </x-responsive-table>
        {{ $log->links() }}
    @endif
</x-layouts.app>
