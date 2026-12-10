<x-layouts.app title="Ubah Pengguna">
    <x-page-header :title="'Ubah '.$pengguna->nama" :back="route('admin.pengguna.index')" />

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('admin.pengguna.update', $pengguna) }}" class="space-y-5">
            @csrf
            @method('PUT')
            <x-input label="Nama" name="nama" :value="$pengguna->nama" required />
            <x-input label="Email" name="email" type="email" :value="$pengguna->email" required />
            <x-input label="NIM atau NIP" name="nim_nip" :value="$pengguna->nim_nip" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-select label="Peran" name="peran" :options="$peranOptions" :value="$pengguna->peran()?->value ?? $pengguna->peran_diminta" required />
                <x-select label="Status akun" name="status_akun" :options="$statusOptions" :value="$pengguna->status_akun" required />
            </div>
            <p class="text-xs text-muted">Perubahan peran dan status tercatat di log aktivitas.</p>
            <x-button icon="check">Simpan</x-button>
        </form>
    </x-card>
</x-layouts.app>
