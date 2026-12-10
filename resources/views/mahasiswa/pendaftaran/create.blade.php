<x-layouts.app title="Daftar Lomba">
    <x-page-header title="Daftarkan Tim ke Lomba" :back="route('mahasiswa.pendaftaran.index')" subtitle="Hanya ketua tim yang dapat mendaftarkan tim." />

    @if ($tim->isEmpty())
        <x-empty-state icon="users" title="Anda belum menjadi ketua tim" message="Buat tim terlebih dahulu. Bidang tim harus sama dengan bidang lomba.">
            <x-button :href="route('mahasiswa.tim.create')" icon="plus">Buat Tim</x-button>
        </x-empty-state>
    @elseif ($lomba->isEmpty())
        <x-empty-state icon="trophy" title="Belum ada lomba yang dibuka" message="Pantau kalender untuk jadwal pembukaan pendaftaran.">
            <x-button :href="route('kalender')" variant="secondary">Lihat kalender</x-button>
        </x-empty-state>
    @else
        <x-card class="max-w-2xl">
            <form method="POST" action="{{ route('mahasiswa.pendaftaran.store') }}" class="space-y-5"
                x-data="{ tim: '{{ old('tim_id', $timTerpilih) }}', bidangTim: @js($tim->pluck('bidang_id', 'id')) }">
                @csrf
                <x-select label="Tim" name="tim_id" :options="$tim->mapWithKeys(fn ($t) => [$t->id => $t->nama.' ('.$t->bidang->nama.')'])"
                    :value="$timTerpilih" placeholder="Pilih tim" required x-model="tim" />

                <div class="space-y-1.5">
                    <label for="f-lomba_id" class="block text-sm font-medium">Lomba <span class="text-danger" aria-hidden="true">*</span></label>
                    <select id="f-lomba_id" name="lomba_id" required @class(['field', 'field-error' => $errors->has('lomba_id')])>
                        <option value="">Pilih lomba yang dibuka</option>
                        @foreach ($lomba as $l)
                            <option value="{{ $l->id }}" @selected((string) old('lomba_id', $lombaTerpilih) === (string) $l->id)
                                x-bind:disabled="tim && bidangTim[tim] != {{ $l->bidang_id }}">
                                {{ $l->nama }} ({{ $l->bidang->nama }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-muted">Lomba dengan bidang berbeda dari tim dinonaktifkan.</p>
                    @error('lomba_id')
                        <p class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $message }}</p>
                    @enderror
                </div>

                <x-alert type="info">Pendaftaran tersimpan sebagai <strong>draf</strong>. Unggah berkas wajib lalu tekan <strong>Ajukan</strong> untuk verifikasi.</x-alert>
                <x-button icon="check">Buat Pendaftaran</x-button>
            </form>
        </x-card>
    @endif
</x-layouts.app>
