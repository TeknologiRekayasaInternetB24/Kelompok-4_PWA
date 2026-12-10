@php $edit = $pengumuman->exists; @endphp
<x-layouts.app :title="$edit ? 'Ubah Pengumuman' : 'Tulis Pengumuman'">
    <x-page-header :title="$edit ? 'Ubah Pengumuman' : 'Tulis Pengumuman'" :back="route('admin.pengumuman.index')" />

    <form method="POST" action="{{ $edit ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}" class="grid gap-6 lg:grid-cols-[1fr_320px]">
        @csrf
        @if ($edit) @method('PUT') @endif
        <x-card>
            <div class="space-y-5">
                <x-input label="Judul" name="judul" :value="$pengumuman->judul" required maxlength="200" />
                <x-textarea label="Isi" name="isi" :value="$pengumuman->isi" rows="12" required />
            </div>
        </x-card>
        <div class="space-y-6">
            <x-card title="Penerbitan">
                <div class="space-y-5">
                    <x-input label="Tanggal terbit" name="terbit_pada" type="datetime-local" :value="$pengumuman->terbit_pada?->format('Y-m-d\TH:i')"
                        hint="Kosongkan untuk menyimpan sebagai draf. Tanggal masa depan = terjadwal." />
                    <x-select label="Lomba terkait" name="lomba_id" :options="$lomba->mapWithKeys(fn ($l) => [$l->id => $l->nama.' ('.$l->tahun.')'])" :value="$pengumuman->lomba_id" placeholder="Tidak terkait lomba" />
                    <x-checkbox label="Sematkan di atas" name="disematkan" :checked="$pengumuman->disematkan" />
                </div>
            </x-card>
            <x-button class="w-full" size="lg" icon="check">Simpan</x-button>
        </div>
    </form>
</x-layouts.app>
