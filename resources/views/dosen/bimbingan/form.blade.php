@php $edit = $bimbingan->exists; @endphp
<x-layouts.app :title="$edit ? 'Ubah Jadwal' : 'Jadwalkan Bimbingan'">
    <x-page-header :title="$edit ? 'Ubah Jadwal Bimbingan' : 'Jadwalkan Bimbingan'" :back="route('dosen.bimbingan.index')" />

    @if (! $edit && $tim->isEmpty())
        <x-empty-state icon="users" title="Belum ada tim binaan" message="Jadwal hanya dapat dibuat untuk tim binaan Anda." />
    @else
        <x-card class="max-w-2xl">
            <form method="POST" action="{{ $edit ? route('dosen.bimbingan.update', $bimbingan) : route('dosen.bimbingan.store') }}" class="space-y-5">
                @csrf
                @if ($edit)
                    @method('PUT')
                    <div class="text-sm"><span class="text-muted">Tim:</span> <strong>{{ $bimbingan->tim->nama }}</strong></div>
                @else
                    <x-select label="Tim" name="tim_id" :options="$tim->pluck('nama', 'id')" :value="$timTerpilih" placeholder="Pilih tim binaan" required />
                @endif
                <x-input label="Tanggal & jam" name="jadwal" type="datetime-local" :value="$bimbingan->jadwal?->format('Y-m-d\TH:i')" required />
                <x-select label="Tipe" name="tipe" :options="$tipeOptions" :value="$bimbingan->tipe" required />
                <x-input label="Lokasi atau tautan" name="lokasi_atau_link" :value="$bimbingan->lokasi_atau_link" placeholder="Ruang D-301 atau https://meet.google.com/..." />
                @if ($edit)
                    <x-select label="Status" name="status" :options="$statusOptions" :value="$bimbingan->status" required />
                @endif
                <x-textarea label="Catatan" name="catatan" :value="$bimbingan->catatan" rows="3" placeholder="Agenda atau hasil bimbingan" />
                <div class="flex gap-2">
                    <x-button icon="check">{{ $edit ? 'Simpan Perubahan' : 'Buat Jadwal' }}</x-button>
                    <x-button :href="route('dosen.bimbingan.index')" variant="ghost">Batal</x-button>
                </div>
            </form>
        </x-card>
    @endif
</x-layouts.app>
