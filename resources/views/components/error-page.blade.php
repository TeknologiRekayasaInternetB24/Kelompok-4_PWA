@props(['code', 'title', 'message'])
<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="bg-glow min-h-screen">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 text-center">
        <a href="{{ url('/') }}" class="mb-10"><x-logo size="lg" /></a>
        <p class="text-7xl font-extrabold text-brand lg:text-8xl">{{ $code }}</p>
        <h1 class="mt-4">{{ $title }}</h1>
        <p class="mt-3 max-w-md text-muted">{{ $message }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-button href="{{ url('/') }}" icon="home">Ke Beranda</x-button>
            <x-button href="javascript:history.back()" variant="secondary" icon="arrow-left">Kembali</x-button>
        </div>
    </main>
</body>
</html>
