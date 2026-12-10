@php $edit = $bidang->exists; @endphp
<x-layouts.app :title="$edit ? 'Ubah Bidang' : 'Tambah Bidang'">
    <x-page-header :title="$edit ? 'Ubah Bidang '.$bidang->nama : 'Tambah Bidang'" :back="route('admin.bidang.index')" />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ $edit ? route('admin.bidang.update', $bidang) : route('admin.bidang.store') }}" class="space-y-5"
            x-data="{ warna: '{{ old('warna', $bidang->warna) }}' }">
            @csrf
            @if ($edit) @method('PUT') @endif
            <x-input label="Nama bidang" name="nama" :value="$bidang->nama" required />
            <x-textarea label="Deskripsi" name="deskripsi" :value="$bidang->deskripsi" rows="3" />
            <div class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
                <x-input label="Warna (hex)" name="warna" :value="$bidang->warna" required x-model="warna" pattern="#[0-9A-Fa-f]{6}" hint="Contoh #536DFE. Teks di atas warna ini memakai warna gelap." />
                <div class="flex items-center gap-2 pb-1">
                    <label for="pick-warna" class="sr-only">Pilih warna</label>
                    <input id="pick-warna" type="color" x-model="warna" class="size-11 cursor-pointer rounded-[10px] border border-line bg-transparent">
                    <span class="rounded-full px-3 py-1 text-xs font-bold text-ink" :style="`background:${warna}`">Pratinjau</span>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-input label="Departemen penanggung jawab" name="departemen_pj" :value="$bidang->departemen_pj" />
                <x-input label="Urutan tampil" name="urutan" type="number" min="0" :value="$bidang->urutan" required />
            </div>
            <x-button icon="check">Simpan</x-button>
        </form>
    </x-card>
</x-layouts.app>
