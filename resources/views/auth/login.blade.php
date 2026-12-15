<x-layouts.auth title="Masuk">
    <h1 class="text-center text-2xl lg:text-[28px]">Masuk ke Portal</h1>
    <p class="mt-1 mb-6 text-center text-sm text-muted">Gunakan email dan password akun AKSARA Anda.</p>

    <x-alert />
    @if ($errors->has('email'))
        <x-alert type="error" class="mb-4">{{ $errors->first('email') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div class="space-y-1.5">
            <label for="email" class="block text-sm font-medium">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field" placeholder="nama@student.pens.ac.id">
        </div>
        <x-input label="Password" name="password" type="password" required autocomplete="current-password" />
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="flex min-h-11 items-center gap-3 text-sm">
                <input type="checkbox" name="remember" value="1" class="size-5 rounded border-line bg-base text-brand focus:ring-brand">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-brand underline-offset-4 hover:underline">Lupa password?</a>
        </div>
        <x-button class="w-full" size="lg">Masuk</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Belum memiliki akun? <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">Buat akun</a>
    </p>
</x-layouts.auth>
