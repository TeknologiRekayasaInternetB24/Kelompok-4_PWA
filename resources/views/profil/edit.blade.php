<x-layouts.app title="Profil">
    <x-page-header title="Profil Saya" subtitle="Perbarui data diri dan password akun Anda." />

    {{-- @fitur Foto profil: pratinjau langsung sebelum diunggah, bisa dihapus kembali ke inisial. --}}
    @if (config('aksara.privasi.foto_profil'))
        <x-card title="Foto profil" class="mb-6">
            <div x-data="{ pratinjau: null }" class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <div class="relative">
                    <template x-if="pratinjau"><img :src="pratinjau" alt="" class="size-24 rounded-full object-cover ring-4 ring-aksara"></template>
                    <x-avatar :user="$user" size="size-24 text-3xl" x-show="! pratinjau" />
                </div>
                <form method="POST" action="{{ route('profil.foto.update') }}" enctype="multipart/form-data" class="flex-1 space-y-3">
                    @csrf
                    @method('PUT')
                    <label for="foto" class="block text-sm font-medium">Pilih foto</label>
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required
                        x-on:change="pratinjau = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                        @class(['field file:mr-3 file:rounded-full file:border-0 file:bg-aksara file:px-4 file:py-1.5 file:font-bold file:text-ink', 'field-error' => $errors->has('foto')])
                        @error('foto') aria-invalid="true" aria-describedby="foto-error" @enderror>
                    @error('foto')
                        <p id="foto-error" class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $message }}</p>
                    @else
                        <p class="text-xs text-muted">JPG, PNG, atau WEBP, maksimal {{ config('aksara.foto.maks_kb') / 1024 }} MB. Foto hanya terlihat oleh pengguna yang sudah masuk.</p>
                    @enderror
                    <div class="flex flex-wrap gap-2">
                        <x-button icon="upload">Simpan foto</x-button>
                        @if ($user->foto)
                            <x-button type="submit" form="hapus-foto" variant="ghost" icon="trash">Hapus foto</x-button>
                        @endif
                    </div>
                </form>
                @if ($user->foto)
                    <form id="hapus-foto" method="POST" action="{{ route('profil.foto.destroy') }}" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </x-card>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Data diri">
            <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <x-input label="Nama lengkap" name="nama" :value="$user->nama" required />
                <x-input label="Email" name="email" type="email" :value="$user->email" required />
                <x-input label="NIM atau NIP" name="nim_nip" :value="$user->nim_nip" />
                {{-- @fitur Data diri mahasiswa: tampil di sapaan beranda mahasiswa. --}}
                @if ($user->peran() === \App\Enums\Peran::Mahasiswa)
                    <div class="grid gap-4 sm:grid-cols-[1fr_9rem]">
                        <x-input label="Program studi" name="program_studi" :value="$user->program_studi" placeholder="Contoh: D4 Teknik Informatika" />
                        <x-input label="Angkatan" name="angkatan" type="number" inputmode="numeric" min="2000" :max="now()->year + 1" :value="$user->angkatan" placeholder="{{ now()->year }}" />
                    </div>
                @endif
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
                <x-input label="Password baru" name="password" type="password" required autocomplete="new-password" hint="Minimal {{ config('aksara.keamanan.password_min') }} karakter." bag="password" />
                <x-input label="Ulangi password baru" name="password_confirmation" type="password" required autocomplete="new-password" bag="password" />
                <x-button icon="shield">Ganti Password</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>
