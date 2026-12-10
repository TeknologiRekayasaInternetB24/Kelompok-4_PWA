{{-- Ringkasan pendaftaran untuk semua peran. Param: $pendaftaran, $riwayat --}}
<div class="space-y-6">
    <x-card title="Informasi">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-muted">Lomba</dt><dd class="font-semibold">{{ $pendaftaran->lomba->nama }}</dd></div>
            <div><dt class="text-muted">Bidang</dt><dd><x-bidang-badge :bidang="$pendaftaran->lomba->bidang" /></dd></div>
            <div><dt class="text-muted">Tim</dt><dd class="font-semibold">{{ $pendaftaran->tim->nama }}</dd></div>
            <div><dt class="text-muted">Ketua</dt><dd class="font-semibold">{{ $pendaftaran->tim->ketua->nama }}</dd></div>
            <div><dt class="text-muted">Dosen pembimbing</dt><dd class="font-semibold">{{ $pendaftaran->tim->dosenPembimbing?->nama ?? 'Belum ditetapkan' }}</dd></div>
            <div><dt class="text-muted">Status</dt><dd><x-status :value="$pendaftaran->status" /></dd></div>
            <div><dt class="text-muted">Diajukan</dt><dd>{{ $pendaftaran->diajukan_pada?->translatedFormat('d M Y H:i') ?? '-' }}</dd></div>
            <div><dt class="text-muted">Diverifikasi</dt><dd>{{ $pendaftaran->diverifikasi_pada?->translatedFormat('d M Y H:i') ?? '-' }} {{ $pendaftaran->verifikator ? 'oleh '.$pendaftaran->verifikator->nama : '' }}</dd></div>
            <div class="sm:col-span-2">
                <dt class="text-muted">Anggota</dt>
                <dd class="mt-1 flex flex-wrap gap-2">
                    @foreach ($pendaftaran->tim->anggotaDiterima as $a)
                        <span class="rounded-full bg-surface-raised px-3 py-1 text-xs">{{ $a->user->nama }} ({{ $a->user->nim_nip }})</span>
                    @endforeach
                </dd>
            </div>
        </dl>
        @if ($pendaftaran->catatan)
            <x-alert :type="$pendaftaran->status === \App\Enums\PendaftaranStatus::Ditolak ? 'error' : 'info'" class="mt-4">
                <strong>Catatan verifikator:</strong> {{ $pendaftaran->catatan }}
            </x-alert>
        @endif
    </x-card>

    <x-card title="Riwayat status">
        @if ($riwayat->isEmpty())
            <p class="text-sm text-muted">Belum ada riwayat.</p>
        @else
            <ol class="relative space-y-4 border-l-2 border-line pl-6">
                @foreach ($riwayat as $r)
                    <li class="relative">
                        <span class="absolute -left-[31px] top-1 size-3 rounded-full bg-brand ring-4 ring-surface"></span>
                        <p class="text-sm font-semibold">{{ \Illuminate\Support\Str::of($r->aksi)->after('.')->replace('_', ' ')->ucfirst() }}</p>
                        <p class="text-xs text-muted">{{ $r->created_at->translatedFormat('d M Y H:i') }} · {{ $r->pelaku?->nama ?? 'Sistem' }}</p>
                        @if (! empty($r->detail['catatan']))
                            <p class="mt-1 text-sm text-text/80">“{{ $r->detail['catatan'] }}”</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @endif
    </x-card>
</div>
