<x-layouts.app title="Profil">
    <x-page-header title="Profil Saya" subtitle="Perbarui data diri dan password akun Anda." />

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Data diri">
            <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Nama lengkap" name="nama" :value="$user->nama" required />
                <x-input label="Email" name="email" type="email" :value="$user->email" required />
                <x-input label="NIM atau NIP" name="nim_nip" :value="$user->nim_nip" />
                <div class="flex flex-wrap items-center gap-2 text-sm text-muted">
                    Peran: <x-badge tone="info" icon="shield">{{ $user->peran()?->label() ?? '-' }}</x-badge>
                    <span class="text-xs">(diatur oleh admin)</span>
                </div>
                <x-button icon="check">Simpan</x-button>
            </form>
        </x-card>

        <x-card title="Ganti password">
            <form method="POST" action="{{ route('profil.password') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Password lama" name="password_lama" type="password" required autocomplete="current-password" bag="password" />
                <x-input label="Password baru" name="password" type="password" required autocomplete="new-password" hint="Minimal 8 karakter." bag="password" />
                <x-input label="Ulangi password baru" name="password_confirmation" type="password" required autocomplete="new-password" bag="password" />
                <x-button icon="shield">Ganti Password</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>
