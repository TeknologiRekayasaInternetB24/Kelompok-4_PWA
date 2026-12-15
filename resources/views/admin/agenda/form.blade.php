@php
    $edit = $agenda->exists;
    $jadwal = old('jadwal', $edit ? $agenda->jenisJadwal() : ($bulanAwal ? 'bulan' : 'tanggal'));
    $bidangTerpilih = array_map('intval', (array) old('bidang', $edit && ! $errors->any() ? $agenda->bidang->modelKeys() : []));
@endphp
<x-layouts.app :title="$edit ? 'Ubah Agenda' : 'Tambah Agenda'">
    <x-page-header :title="$edit ? 'Ubah Agenda' : 'Tambah Agenda'" :back="route('admin.agenda.index', array_filter(['tahun' => $agenda->awalBulan()?->year ?? ($bulanAwal ? substr($bulanAwal, 0, 4) : null)]))" />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ $edit ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}" class="space-y-5" x-data="{ jadwal: @js($jadwal) }">
            @csrf
            @if ($edit) @method('PUT') @endif
            <x-input label="Nama agenda" name="nama" :value="$agenda->nama" required maxlength="150" placeholder="Sosialisasi PKM" />

            <fieldset>
                <legend class="text-sm font-medium">Bidang lomba</legend>
                <p class="text-xs text-muted">Boleh lebih dari satu. Kosongkan bila agenda untuk semua bidang.</p>
                <div class="mt-1 grid grid-cols-2 gap-x-4 sm:grid-cols-3">
                    @foreach ($bidang as $b)
                        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm">
                            <input type="checkbox" name="bidang[]" value="{{ $b->id }}" @checked(in_array($b->id, $bidangTerpilih, true)) class="size-5 rounded border-line bg-base text-brand focus:ring-brand">
                            {{ $b->nama }}
                        </label>
                    @endforeach
                </div>
                @error('bidang.*')<p class="text-sm text-danger">{{ $message }}</p>@enderror
            </fieldset>

            <x-select label="Jadwal" name="jadwal" :options="['tanggal' => 'Tanggal sudah pasti', 'bulan' => 'Baru diketahui bulannya', 'menyusul' => 'Menyusul']" :value="$jadwal" required x-model="jadwal" />

            <div x-cloak x-show="jadwal === 'tanggal'" class="grid gap-4 sm:grid-cols-2">
                <x-input label="Tanggal mulai" name="mulai" type="date" :value="$agenda->mulai?->toDateString()" required x-bind:disabled="jadwal !== 'tanggal'" />
                <x-input label="Tanggal selesai (opsional)" name="selesai" type="date" :value="$agenda->selesai?->toDateString()" x-bind:disabled="jadwal !== 'tanggal'" />
            </div>
            <div x-cloak x-show="jadwal === 'bulan'" class="grid gap-4 sm:grid-cols-2">
                <x-input label="Bulan" name="bulan" type="month" :value="$agenda->bulan?->format('Y-m') ?? $bulanAwal" required x-bind:disabled="jadwal !== 'bulan'" placeholder="2027-01" />
                <x-input label="Keterangan waktu (opsional)" name="waktu" :value="$agenda->waktu" maxlength="60" x-bind:disabled="jadwal !== 'bulan'" hint="Menggantikan tulisan bulan, contoh: Akhir Desember 2026." />
            </div>
            <p x-cloak x-show="jadwal === 'menyusul'" class="text-sm text-muted">Agenda disimpan, tetapi belum tampil di halaman publik sampai jadwalnya diisi.</p>

            <x-button icon="check">{{ $edit ? 'Simpan Perubahan' : 'Simpan Agenda' }}</x-button>
        </form>
    </x-card>
</x-layouts.app>
