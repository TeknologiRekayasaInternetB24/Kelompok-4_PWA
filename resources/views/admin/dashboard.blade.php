<x-layouts.app title="Dashboard Admin">
    <x-page-header title="Dashboard Admin" subtitle="Ringkasan aktivitas portal AKSARA.">
        <x-slot:actions>
            <x-button :href="route('admin.agenda.create')" icon="plus">Agenda Baru</x-button>
            <x-button :href="route('admin.pengumuman.create')" variant="secondary" icon="megaphone">Pengumuman</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-stat label="Mahasiswa aktif" :value="$statistik['mahasiswa']" icon="users" :href="route('admin.pengguna.index', ['peran' => 'mahasiswa'])" />
        <x-stat label="Dosen aktif" :value="$statistik['dosen']" icon="academic" :href="route('admin.pengguna.index', ['peran' => 'dosen'])" />
        <x-stat label="Lomba dibuka" :value="$statistik['lombaDibuka']" icon="trophy" :href="route('admin.lomba.index', ['status' => 'dibuka'])" />
        <x-stat label="Tim terdaftar" :value="$statistik['tim']" icon="users" :href="route('admin.tim.index')" />
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card :title="'Akun menunggu persetujuan ('.$jumlahAkunMenunggu.')'">
            <x-slot:actions><a href="{{ route('admin.pengguna.index', ['status' => 'menunggu']) }}" class="text-sm text-brand hover:underline">Kelola</a></x-slot:actions>
            @forelse ($akunMenunggu as $u)
                <div class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0">
                    <span class="min-w-0">
                        <span class="block truncate font-semibold">{{ $u->nama }}</span>
                        <span class="block truncate text-xs text-muted">{{ $u->email }} · minta {{ $u->peran_diminta }}</span>
                    </span>
                    <span class="text-xs text-muted">{{ $u->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <x-empty-state icon="check-circle" title="Tidak ada permintaan akun" />
            @endforelse
        </x-card>

        <x-card :title="'Pendaftaran menunggu verifikasi ('.$jumlahPendaftaranMenunggu.')'">
            <x-slot:actions><a href="{{ route('admin.pendaftaran.index', ['status' => 'diajukan']) }}" class="text-sm text-brand hover:underline">Semua</a></x-slot:actions>
            @forelse ($pendaftaranMenunggu as $p)
                <a href="{{ route('admin.pendaftaran.show', $p) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span class="min-w-0">
                        <span class="block truncate font-semibold">{{ $p->tim->nama }}</span>
                        <span class="block truncate text-xs text-muted">{{ $p->lomba->nama }}</span>
                    </span>
                    <span class="text-xs text-muted">{{ $p->diajukan_pada?->diffForHumans() }}</span>
                </a>
            @empty
                <x-empty-state icon="check-circle" title="Semua pendaftaran sudah diverifikasi" />
            @endforelse
        </x-card>

        <x-card title="Rekap status pendaftaran">
            @php $total = max(1, $rekapStatus->sum()); @endphp
            <ul class="space-y-3">
                @foreach (\App\Enums\PendaftaranStatus::cases() as $s)
                    @php $n = (int) ($rekapStatus[$s->value] ?? 0); @endphp
                    <li>
                        <div class="mb-1 flex items-center justify-between text-sm"><x-status :value="$s" /><span class="font-semibold tabular-nums">{{ $n }}</span></div>
                        <div class="h-2 overflow-hidden rounded-full bg-base">
                            <div @class(['h-full rounded-full', 'bg-muted' => $s->tone() === 'neutral', 'bg-info' => $s->tone() === 'info', 'bg-success' => $s->tone() === 'success', 'bg-danger' => $s->tone() === 'danger']) style="width: {{ round($n / $total * 100) }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-card>

        <x-card title="Tenggat dekat">
            @forelse ($tenggat as $t)
                <a href="{{ route('admin.lomba.show', $t->lomba) }}" style="--lomba: {{ $t->lomba->bidang->warna }}" class="flex items-center gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span class="w-12 shrink-0 rounded-[10px] border-l-4 border-[color:var(--lomba)] bg-base/60 py-1 text-center">
                        <span class="block font-bold">{{ $t->mulai->format('d') }}</span>
                        <span class="block text-[11px] text-muted uppercase">{{ $t->mulai->translatedFormat('M') }}</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold">{{ $t->lomba->nama }}</span>
                        <span class="block truncate text-xs text-muted">{{ $t->nama_tahap }} · {{ $t->mulai->diffForHumans() }}</span>
                    </span>
                </a>
            @empty
                <p class="text-sm text-muted">Tidak ada tenggat mendatang.</p>
            @endforelse
        </x-card>
    </div>
</x-layouts.app>
