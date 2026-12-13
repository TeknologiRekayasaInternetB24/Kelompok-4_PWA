<x-layouts.auth title="Atur password baru">
    <h1 class="text-center text-2xl lg:text-[28px]">Atur password baru</h1>
    <p class="mt-1 mb-6 text-center text-sm text-muted">Minimal {{ config('aksara.keamanan.password_min') }} karakter. Setelah disimpan, masuk dengan password baru ini.</p>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-input label="Email" name="email" type="email" :value="$email" required autocomplete="username" />
        <x-input label="Password baru" name="password" type="password" required autofocus autocomplete="new-password" />
        <x-input label="Ulangi password baru" name="password_confirmation" type="password" required autocomplete="new-password" />
        <x-button class="w-full" size="lg">Simpan password</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Tautan kedaluwarsa? <a href="{{ route('password.request') }}" class="font-semibold text-brand hover:underline">Minta tautan baru</a>
    </p>
</x-layouts.auth>
