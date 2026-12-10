@props(['title' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="bg-glow min-h-screen">
    {{-- Dua kolom di desktop: Aksa dan jalur di kiri sebagai identitas, form di kanan. Di HP hanya form. --}}
    <div class="grid min-h-screen lg:grid-cols-[1fr_minmax(0,560px)]">
        <aside class="relative isolate hidden overflow-hidden lg:flex lg:flex-col lg:justify-between lg:p-12" aria-hidden="true">
            <x-jalur bulat :titik="[[-10, 78], [45, 70], [70, 100]]" />
            <a href="{{ route('beranda') }}" tabindex="-1" class="w-fit"><x-logo size="lg" /></a>
            <div class="max-w-md">
                <x-aksa class="w-56" />
                <p class="mt-6 text-[28px] leading-tight font-extrabold tracking-tight">
                    Satu akun untuk lomba, tim, <span class="stabilo">dan bimbingan.</span>
                </p>
            </div>
            <p class="text-sm text-muted">Komunitas Penalaran AKSARA · Politeknik Elektronika Negeri Surabaya</p>
        </aside>

        <main class="flex flex-col items-center justify-center px-4 py-10 sm:px-8">
            <div class="mb-8 flex w-full max-w-md items-center justify-between lg:hidden">
                <a href="{{ route('beranda') }}" aria-label="Kembali ke beranda"><x-logo size="lg" /></a>
                <x-tema-toggle />
            </div>
            <div class="relative w-full max-w-md rounded-[24px] border border-line bg-surface p-6 sm:p-9">
                <span class="absolute top-5 right-5 hidden lg:block"><x-tema-toggle /></span>
                {{ $slot }}
            </div>
            <a href="{{ route('beranda') }}" class="mt-6 inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-muted transition hover:text-text">
                <x-icon name="arrow-left" class="size-4" /> Kembali ke beranda
            </a>
        </main>
    </div>
</body>
</html>
