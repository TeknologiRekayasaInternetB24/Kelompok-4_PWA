@php $edit = $lomba->exists; @endphp
<x-layouts.app :title="$edit ? 'Ubah Lomba' : 'Tambah Lomba'">
    <x-page-header :title="$edit ? 'Ubah '.$lomba->nama : 'Tambah Lomba'" :back="$edit ? route('admin.lomba.show', $lomba) : route('admin.lomba.index')" />

    <form method="POST" action="{{ $edit ? route('admin.lomba.update', $lomba) : route('admin.lomba.store') }}" class="grid gap-6 lg:grid-cols-[1fr_340px]"
        x-data="formLomba(@js((string) old('bidang_id', $lomba->bidang_id)), @js($bidang->filter->kategoriResmi()->map(fn ($b) => (string) $b->id)->values()), @js(['deskripsi' => route('admin.lomba.ai.deskripsi'), 'jenjang' => route('admin.lomba.ai.jenjang')]))">
        @csrf
        @if ($edit) @method('PUT') @endif
        <x-card title="Informasi lomba">
            <div class="space-y-5">
                <x-select label="Bidang lomba" name="bidang_id" :options="$bidang->pluck('nama', 'id')" :value="$lomba->bidang_id" placeholder="Pilih bidang lomba" required x-model="bidang" />
                <x-pilih-kategori :bidang="$bidang" :data="$lomba" />
                <div x-cloak x-show="bidang && ! berkategori.includes(bidang)">
                    <x-input label="Nama lomba" name="nama" :value="$lomba->nama" required maxlength="200" x-bind:disabled="! bidang || berkategori.includes(bidang)" hint="Bidang ini belum memiliki daftar kategori resmi." />
                </div>
                <div class="space-y-2">
                    <x-textarea label="Deskripsi" name="deskripsi" :value="$lomba->deskripsi" rows="5" required />
                    {{-- @fitur Tombol AI Groq: aktif setelah kategori dipilih atau nama lomba diketik --}}
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach (['deskripsi' => 'Buat Deskripsi AI', 'jenjang' => 'Tebak Jenjang AI'] as $jenis => $teks)
                            <button type="button" x-on:click="mintaAi('{{ $jenis }}')" x-bind:disabled="memuat !== null"
                                class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-line bg-surface px-3.5 text-sm font-bold text-text transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-50">
                                <x-icon name="sparkles" class="size-4" />
                                <span x-text="memuat === '{{ $jenis }}' ? 'Memproses...' : '{{ $teks }}'">{{ $teks }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p x-cloak x-show="pesan" x-text="pesan" role="status" aria-live="polite" class="text-sm font-semibold" x-bind:class="berhasil ? 'text-success' : 'text-warning'"></p>
                </div>
                <x-textarea label="Syarat peserta" name="syarat" :value="$lomba->syarat" rows="4" />
                <x-textarea label="Panduan" name="panduan" :value="$lomba->panduan" rows="4" />
            </div>
        </x-card>
        <div class="space-y-6">
            <x-card title="Pengaturan">
                <div class="space-y-5">
                    <x-select label="Status" name="status" :options="$statusOptions" :value="$lomba->status" required hint="Draf = tidak tampil publik." />
                    <x-input label="Tahun edisi" name="tahun" type="number" :value="$lomba->tahun" required min="2000" max="2100" />
                    <x-input label="Penyelenggara" name="penyelenggara" :value="$lomba->penyelenggara" placeholder="Kemendiktisaintek" />
                    <x-input label="Jenjang" name="jenjang" :value="$lomba->jenjang" placeholder="D3/D4/S1" />
                    <x-input label="Link resmi" name="link_resmi" type="url" :value="$lomba->link_resmi" placeholder="https://..." />
                </div>
            </x-card>
            <x-button class="w-full" size="lg" icon="check">{{ $edit ? 'Simpan Perubahan' : 'Buat Lomba' }}</x-button>
        </div>
    </form>
</x-layouts.app>
