<x-layouts.auth title="Masuk">
    <h1 class="text-2xl lg:text-[28px]">Masuk ke Portal</h1>
    <p class="mt-1 mb-6 text-sm text-muted">Gunakan email dan password akun AKSARA Anda.</p>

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
        <label class="flex min-h-11 items-center gap-3 text-sm">
            <input type="checkbox" name="remember" value="1" class="size-5 rounded border-line bg-base text-brand focus:ring-brand">
            Ingat saya
        </label>
        <x-button class="w-full" size="lg">Masuk</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-brand hover:underline">Minta akun</a>
    </p>
</x-layouts.auth>
