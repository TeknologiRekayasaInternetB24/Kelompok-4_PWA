@props(['title' => null, 'glow' => false, 'overlay' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded-[10px] focus:bg-primary focus:px-3 focus:py-2 focus:text-white">Lewati ke konten</a>

    @php
        /*
         * Menu publik: [kunci, label, href, pola route aktif]. Tautan bagian (#) mengarah ke beranda
         * sehingga tetap berfungsi dari halaman lain; di beranda, scrollspy menandai bagian yang terlihat.
         */
        $beranda = route('beranda');
        $menu = [
            ['beranda', 'Beranda', $beranda.'#beranda', 'beranda'],
            ['tentang', 'Tentang Kami', $beranda.'#tentang', null],
            ['lomba', 'Katalog', route('lomba.index'), 'lomba.*'],
            ['timeline', 'Jadwal', route('kalender'), 'kalender'],
            ['pengumuman', 'Pengumuman', $beranda.'#pengumuman', null],
        ];
        /** Mahasiswa & Dosen yang sudah masuk tetap melihat header portal di halaman publik (katalog, kalender). */
        $portal = in_array(auth()->user()?->peran(), [\App\Enums\Peran::Mahasiswa, \App\Enums\Peran::Dosen], true);
        $aktifAwal = collect($menu)->first(fn ($item) => $item[3] && request()->routeIs($item[3]))[0] ?? null;
    @endphp

    {{--
        Bilah penuh ditulis statis agar tidak berkedip sebelum Alpine siap. Setelah digulir, Alpine memasang
        data-melayang dan header menjadi kapsul melayang: satu-satunya elemen dengan bayangan besar di halaman,
        karena memang berada di atas konten.
    --}}
    @if ($portal)
    <x-nav-portal />
    @else
    <header x-data="scrollspy(@js($aktifAwal), @js(request()->routeIs('beranda')))" :data-melayang="melayang"
        class="group fixed inset-x-0 top-0 z-40 transition-[padding] duration-500 ease-[var(--ease-lembut)] data-melayang:px-3 data-melayang:pt-3 sm:data-melayang:px-4">
        <nav class="mx-auto flex h-[72px] max-w-full items-center justify-between gap-3 border-b border-line bg-surface transition-all duration-500 ease-[var(--ease-lembut)] px-[max(clamp(1rem,4vw,4rem),calc((100%-1440px)/2+clamp(1rem,4vw,4rem)))]
            group-data-melayang:h-16 group-data-melayang:max-w-[1200px] group-data-melayang:rounded-full group-data-melayang:border group-data-melayang:pr-2 group-data-melayang:pl-3 group-data-melayang:shadow-[0_18px_50px_-18px_rgb(1_12_43_/_0.45)] sm:group-data-melayang:pr-2 sm:group-data-melayang:pl-3"
            aria-label="Navigasi utama">
            <a href="{{ $beranda }}" class="shrink-0 rounded-full" aria-label="Beranda AKSARA PENS"><x-logo /></a>

            <ul class="hidden items-center gap-0.5 lg:flex">
                @foreach ($menu as [$kunci, $label, $href])
                    <li>
                        <a href="{{ $href }}" class="relative inline-flex min-h-10 items-center rounded-full px-3.5 text-sm font-semibold transition duration-300 ease-[var(--ease-lembut)]"
                            :class="aktif === '{{ $kunci }}' ? 'bg-primary text-white' : 'text-muted hover:bg-surface-raised hover:text-text'"
                            :aria-current="aktif === '{{ $kunci }}' ? 'page' : null">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="flex items-center gap-2">
                <x-tema-toggle />
                @auth
                    <span class="hidden sm:inline-flex"><x-tombol-pil :href="route('dashboard')" class="min-h-11 px-5 text-sm whitespace-nowrap">Dashboard</x-tombol-pil></span>
                @else
                    <a href="{{ route('login') }}" class="hidden min-h-11 items-center rounded-full px-3 text-sm font-semibold text-muted transition hover:text-text sm:inline-flex">Masuk</a>
                    <span class="hidden sm:inline-flex"><x-tombol-pil :href="route('register')" class="min-h-11 px-5 text-sm whitespace-nowrap">Minta Akun</x-tombol-pil></span>
                @endauth

                <button type="button" class="grid size-11 place-items-center rounded-full bg-primary text-white transition hover:bg-primary-hover lg:hidden" x-on:click="open = !open"
                    :aria-expanded="open.toString()" aria-expanded="false" aria-controls="menu-hp" :aria-label="open ? 'Tutup menu' : 'Buka menu'" aria-label="Buka menu">
                    <x-icon name="menu" class="size-5" x-show="!open" />
                    <x-icon name="x" class="size-5" x-show="open" x-cloak />
                </button>
            </div>
        </nav>

        <div id="menu-hp" x-show="open" x-cloak x-transition.origin.top x-on:click.outside="open = false" x-on:keydown.escape.window="open = false"
            class="mx-3 mt-2 max-w-[1200px] rounded-[24px] border border-line bg-surface p-3 shadow-[0_18px_50px_-18px_rgb(1_12_43_/_0.45)] sm:mx-auto lg:hidden">
            <ul class="space-y-1">
                @foreach ($menu as [$kunci, $label, $href])
                    <li>
                        <a href="{{ $href }}" x-on:click="open = false" class="flex min-h-12 items-center rounded-[14px] px-4 font-semibold"
                            :class="aktif === '{{ $kunci }}' ? 'bg-primary text-white' : 'text-text hover:bg-surface-raised'"
                            :aria-current="aktif === '{{ $kunci }}' ? 'page' : null">{{ $label }}</a>
                    </li>
                @endforeach
                <li class="flex gap-2 border-t border-line pt-3">
                    @auth
                        <x-tombol-pil :href="route('dashboard')" class="flex-1">Buka Dashboard</x-tombol-pil>
                    @else
                        <x-tombol-pil :href="route('login')" variant="garis" class="flex-1">Masuk</x-tombol-pil>
                        <x-tombol-pil :href="route('register')" class="flex-1">Minta Akun</x-tombol-pil>
                    @endauth
                </li>
            </ul>
        </div>
    </header>
    @endif

    <main id="konten" tabindex="-1" @class(['flex-1 outline-none', 'pt-[72px]' => ! $overlay, 'bg-glow' => $glow])>
        {{ $slot }}
    </main>

    <x-footer-situs :tautan="collect($menu)->map(fn ($item) => [$item[1], $item[2]])->all()" />
</body>
</html>
