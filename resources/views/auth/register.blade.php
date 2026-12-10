<x-layouts.auth title="Minta Akun">
    <h1 class="text-center text-2xl lg:text-[28px]">Permintaan Akun</h1>
    <p class="mt-1 mb-6 text-center text-sm text-muted">Akun akan aktif setelah diverifikasi admin AKSARA.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <x-input label="Nama lengkap" name="nama" required autocomplete="name" />
        <x-input label="Email" name="email" type="email" required autocomplete="email" hint="Disarankan email kampus." />
        <x-input label="NIM atau NIP" name="nim_nip" required inputmode="numeric" />
        <x-select label="Saya mendaftar sebagai" name="peran_diminta" :options="$peranOptions" placeholder="Pilih peran" required
            hint="Peran akhir tetap ditentukan oleh admin." />
        <x-input label="Password" name="password" type="password" required autocomplete="new-password" hint="Minimal 8 karakter." />
        <x-input label="Ulangi password" name="password_confirmation" type="password" required autocomplete="new-password" />
        <x-button class="w-full" size="lg">Kirim Permintaan</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Masuk</a>
    </p>
</x-layouts.auth>
