<x-layouts.app title="Buat Tim">
    <x-page-header title="Buat Tim Baru" :back="route('mahasiswa.tim.index')" subtitle="Anda otomatis menjadi ketua tim." />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('mahasiswa.tim.store') }}" class="space-y-5">
            @csrf
            <x-input label="Nama tim" name="nama" required maxlength="120" hint="Nama tim harus unik dalam satu bidang." />
            <x-select label="Bidang lomba" name="bidang_id" :options="$bidang->pluck('nama', 'id')" placeholder="Pilih bidang" required />
            <x-alert type="info">Maksimal {{ $maksAnggota }} anggota termasuk ketua. Setelah tim dibuat, undang anggota lewat email atau NIM.</x-alert>
            <div class="flex gap-2">
                <x-button icon="check">Buat Tim</x-button>
                <x-button :href="route('mahasiswa.tim.index')" variant="ghost">Batal</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
