<x-layouts.auth title="Minta Akun">
    <h1 class="text-center text-2xl lg:text-[28px]">Permintaan Akun</h1>
    <p class="mt-1 mb-6 text-center text-sm text-muted">Akun akan aktif setelah diverifikasi admin AKSARA.</p>

    <x-alert />

    @if (! $registrasiDibuka)
        {{-- @fitur Pengaturan > Akun: Super Admin menutup penerimaan akun baru. --}}
        <x-alert type="info">Penerimaan akun baru sedang ditutup. Pantau pengumuman di beranda untuk jadwal pembukaan berikutnya.</x-alert>
    @else
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-4"
            x-data="{ peran: @js(old('peran_diminta', '')) }">
            @csrf
            <x-input label="Nama lengkap" name="nama" required autocomplete="name" />
            <x-input label="Email" name="email" type="email" required autocomplete="email" hint="Disarankan email kampus." />
            <x-input label="NIM atau NIP" name="nim_nip" required inputmode="numeric" />
            <x-select label="Saya mendaftar sebagai" name="peran_diminta" :options="$peranOptions" placeholder="Pilih peran" required
                hint="Peran akhir tetap ditentukan oleh admin." x-model="peran" />

            {{-- @fitur KTM saat minta akun: muncul hanya untuk mahasiswa. --}}
            <div x-show="peran === 'mahasiswa'" x-cloak class="space-y-1.5">
                <label for="ktm" class="block text-sm font-medium">
                    Foto atau scan KTM @if ($ktmWajib)<span class="text-danger" aria-hidden="true">*</span>@endif
                </label>
                <input id="ktm" name="ktm" type="file" accept="image/jpeg,image/png,application/pdf"
                    :required="peran === 'mahasiswa' && @js($ktmWajib)"
                    @class(['field file:mr-3 file:rounded-full file:border-0 file:bg-aksara file:px-4 file:py-1.5 file:font-bold file:text-ink', 'field-error' => $errors->has('ktm')])
                    @error('ktm') aria-invalid="true" aria-describedby="ktm-error" @enderror>
                @error('ktm')
                    <p id="ktm-error" class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $message }}</p>
                @else
                    <p class="text-xs text-muted">JPG, PNG, atau PDF, maksimal {{ config('aksara.ktm.maks_kb') / 1024 }} MB. Hanya dilihat admin untuk verifikasi.</p>
                @enderror
            </div>

            <x-input label="Password" name="password" type="password" required autocomplete="new-password" hint="Minimal {{ config('aksara.keamanan.password_min') }} karakter." />
            <x-input label="Ulangi password" name="password_confirmation" type="password" required autocomplete="new-password" />
            <x-button class="w-full" size="lg">Kirim Permintaan</x-button>
        </form>
    @endif

    <p class="mt-6 text-center text-sm text-muted">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Masuk</a>
    </p>
</x-layouts.auth>
