<x-layouts.auth title="Lupa password">
    <h1 class="text-center text-2xl lg:text-[28px]">Lupa password?</h1>
    <p class="mt-1 mb-6 text-center text-sm text-muted">Masukkan email akun AKSARA Anda. Kami kirim tautan untuk membuat password baru ke email itu.</p>

    <x-alert />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <x-input label="Email" name="email" type="email" required autofocus autocomplete="username" placeholder="nama@student.pens.ac.id" />
        <x-button class="w-full" size="lg">Kirim tautan reset</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-muted">
        Sudah ingat? <a href="{{ route('login') }}" class="font-semibold text-brand hover:underline">Kembali masuk</a>
    </p>
</x-layouts.auth>
