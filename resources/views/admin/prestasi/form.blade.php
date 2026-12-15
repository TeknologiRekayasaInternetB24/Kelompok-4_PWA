@php
    $edit = $prestasi->exists;
    $judul = $edit ? 'Ubah Prestasi' : 'Catat Prestasi';
    $media = config('aksara.juara');
    /** Batas PHP (upload_max_filesize) bisa lebih kecil daripada config, jadi yang ditulis adalah batas yang berlaku. */
    $batasPhp = (int) (\Illuminate\Http\UploadedFile::getMaxFilesize() / 1024);
    $batasMb = fn (string $jenis) => round(min($media[$jenis]['maks_kb'], $batasPhp) / 1024, 1);
    $ekstensi = [...$media['foto']['ekstensi'], ...$media['video']['ekstensi']];
@endphp
<x-layouts.app :title="$judul">
    <x-page-header :title="$judul" :back="route('admin.prestasi.index')" />

    {{-- Berkas yang melewati batas dicegah di sini supaya isian lain tidak hilang karena ditolak server. --}}
    <form method="POST" action="{{ $edit ? route('admin.prestasi.update', $prestasi) : route('admin.prestasi.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_360px]"
        x-data="{ terlaluBesar: false, bidang: @js((string) old('bidang_id', $prestasi->bidang_id)) }"
        x-on:change="if ($event.target.name === 'media') { const f = $event.target.files[0]; terlaluBesar = !!f && f.size > (f.type.startsWith('video/') ? {{ $batasMb('video') }} : {{ $batasMb('foto') }}) * 1048576 }"
        x-on:submit="if (terlaluBesar) { $event.preventDefault(); $event.stopPropagation() }">
        @csrf
        @if ($edit) @method('PUT') @endif
        <x-card>
            <div class="space-y-5">
                <x-select label="Bidang lomba" name="bidang_id" :options="$bidang->pluck('nama', 'id')" :value="$prestasi->bidang_id" placeholder="Pilih bidang lomba" required x-model="bidang" />

                <x-pilih-kategori :bidang="$bidang" :data="$prestasi" />

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-input label="Peringkat" name="peringkat" :value="$prestasi->peringkat" required maxlength="60" hint="Contoh: Juara 1, Medali Emas, Finalis" />
                    <x-input label="Tahun" name="tahun" type="number" :value="$prestasi->tahun" required min="2000" :max="now()->year" />
                </div>
                <x-input label="Judul karya" name="judul_karya" :value="$prestasi->judul_karya" maxlength="200" />
                <x-select label="Tim" name="tim_id" :options="$tim" :value="$prestasi->tim_id" placeholder="Tidak terkait tim di portal" />
            </div>
        </x-card>
        <div class="space-y-6">
            <x-card title="Foto atau video">
                <div class="space-y-4">
                    @if ($prestasi->urlMedia())
                        @if ($prestasi->isVideo())
                            <video src="{{ $prestasi->urlMedia() }}" controls playsinline preload="metadata" class="aspect-video w-full rounded-[12px] bg-ink object-contain"></video>
                        @else
                            <img src="{{ $prestasi->urlMedia() }}" alt="Foto {{ $prestasi->peringkat }} saat ini" width="640" height="360" class="aspect-video w-full rounded-[12px] bg-ink object-contain">
                        @endif
                        <x-checkbox label="Hapus media ini" name="hapus_media" />
                    @endif
                    <x-file :label="$prestasi->media_path ? 'Ganti berkas' : 'Berkas'" name="media" :accept="collect($ekstensi)->map(fn ($e) => '.'.$e)->join(',')"
                        :hint="'Foto '.strtoupper(implode(', ', $media['foto']['ekstensi'])).' maksimal '.$batasMb('foto').' MB, video '.strtoupper(implode(', ', $media['video']['ekstensi'])).' maksimal '.$batasMb('video').' MB.'" />
                    <p x-cloak x-show="terlaluBesar" role="alert" class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" /> Ukuran berkas melewati batas. Kecilkan dulu sebelum menyimpan.</p>
                </div>
            </x-card>
            <x-card title="Penayangan">
                <x-checkbox label="Tampilkan di beranda" name="ditampilkan" :checked="$prestasi->ditampilkan" hint="Pastikan tim sudah setuju foto atau videonya tampil untuk umum." />
            </x-card>
            <x-button class="w-full" size="lg" icon="check">Simpan</x-button>
        </div>
    </form>
</x-layouts.app>
