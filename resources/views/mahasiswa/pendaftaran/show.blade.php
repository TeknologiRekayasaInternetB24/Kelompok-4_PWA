<x-layouts.app title="Detail Pendaftaran">
    <x-page-header :title="$pendaftaran->lomba->nama" :subtitle="'Tim '.$pendaftaran->tim->nama" :back="route('mahasiswa.pendaftaran.index')">
        <x-slot:actions>
            @if ($dapatUbah)
                <form method="POST" action="{{ route('mahasiswa.pendaftaran.submit', $pendaftaran) }}" data-confirm="Ajukan pendaftaran untuk diverifikasi? Berkas tidak dapat diubah selama proses verifikasi.">
                    @csrf
                    <x-button icon="check" :disabled="$kurang !== []">Ajukan Verifikasi</x-button>
                </form>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <div class="space-y-6">
            <x-card title="Berkas pendaftaran">
                @if ($dapatUbah && $kurang !== [])
                    <x-alert type="warning" class="mb-4">
                        Berkas wajib belum lengkap:
                        <strong>{{ collect($kurang)->map(fn ($j) => $jenisBerkas[$j]['label'])->implode(', ') }}</strong>.
                    </x-alert>
                @endif
                @include('partials.berkas-list', ['berkas' => $pendaftaran->berkas, 'dapatHapus' => $dapatUbah])

                @if ($dapatUbah)
                    <form method="POST" action="{{ route('mahasiswa.pendaftaran.berkas.store', $pendaftaran) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 border-t border-line pt-5 sm:grid-cols-2">
                        @csrf
                        <x-select label="Jenis berkas" name="jenis" required placeholder="Pilih jenis"
                            :options="collect($jenisBerkas)->map(fn ($j) => $j['label'].($j['wajib'] ? ' (wajib)' : ''))" />
                        <x-file label="Berkas" name="berkas" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required hint="PDF, DOC, DOCX, JPG, PNG. Maks 10 MB." />
                        <div class="sm:col-span-2">
                            <x-button icon="upload">Unggah Berkas</x-button>
                            <p class="mt-2 text-xs text-muted">Mengunggah jenis yang sama akan menggantikan berkas sebelumnya.</p>
                        </div>
                    </form>
                @elseif ($pendaftaran->status === \App\Enums\PendaftaranStatus::Diajukan)
                    <x-alert type="info" class="mt-4">Pendaftaran sedang diverifikasi. Berkas dikunci sementara.</x-alert>
                @elseif ($pendaftaran->status === \App\Enums\PendaftaranStatus::Terverifikasi)
                    <x-alert type="success" class="mt-4">Pendaftaran telah terverifikasi dan tidak dapat diubah.</x-alert>
                @endif
            </x-card>
        </div>

        @include('partials.pendaftaran-ringkasan')
    </div>
</x-layouts.app>
