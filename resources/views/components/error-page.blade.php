@props(['code', 'title', 'message'])
@php
    $ekspresi = match ((string) $code) {
        '403' => 'aksa-kaget',
        '419' => 'aksa-ngantuk',
        '429' => 'aksa-pusing',
        '500' => 'aksa-sedih',
        default => 'aksa-mikir',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="bg-glow min-h-screen">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10 text-center">
        <a href="{{ url('/') }}" class="mb-6"><x-logo size="lg" /></a>
        <x-aksa class="{{ $ekspresi }} mb-4 w-32 sm:w-36" aria-hidden="true" />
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
