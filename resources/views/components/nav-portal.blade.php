{{--
    @fitur Navigasi portal Mahasiswa & Dosen: header kapsul melayang gaya landing
    menggantikan sidebar. Admin tetap memakai sidebar di layouts/app.
    Dipakai oleh layouts/app (halaman portal) dan layouts/publik (katalog, kalender saat sudah masuk).
--}}
@php
    $user = auth()->user();
    $peran = $user->peran();

    /*
     * Item menu: [label, route, pola aktif] untuk tautan langsung,
     * atau [label, null, pola aktif, [anak...]] untuk dropdown. Anak memakai bentuk tautan langsung.
     * Elemen ke-5 (opsional) = label pendek untuk layar sedang (768-1023 px) agar semua menu muat.
     */
    $menuLomba = ['Lomba', null, ['lomba.*', 'kalender'], [
        ['Katalog Lomba', 'lomba.index', 'lomba.*'],
        ['Jadwal Lomba', 'kalender', 'kalender'],
    ]];

    $menu = match ($peran) {
        \App\Enums\Peran::Mahasiswa => [
            ['Beranda', 'mahasiswa.dashboard', 'mahasiswa.dashboard'],
            $menuLomba,
            ['Tim Saya', 'mahasiswa.tim.index', 'mahasiswa.tim.*'],
            ['Pendaftaran', 'mahasiswa.pendaftaran.index', 'mahasiswa.pendaftaran.*'],
            ['Bimbingan', 'mahasiswa.bimbingan.index', 'mahasiswa.bimbingan.*'],
        ],
        \App\Enums\Peran::Dosen => [
            ['Beranda', 'dosen.dashboard', 'dosen.dashboard'],
            $menuLomba,
            ['Tim Binaan', 'dosen.tim.index', 'dosen.tim.*'],
            ['Bimbingan', null, ['dosen.bimbingan.*', 'dosen.draf.*'], [
                ['Jadwal Bimbingan', 'dosen.bimbingan.index', 'dosen.bimbingan.*'],
                ['Review Draf', 'dosen.draf.index', 'dosen.draf.*'],
            ]],
            ['Verifikasi Berkas', 'dosen.pendaftaran.index', 'dosen.pendaftaran.*', null, 'Verifikasi'],
        ],
        default => [],
    };

    /** Tombol menu atas: ringkas di layar sedang, lega di desktop. */
    $kelasMenu = 'inline-flex min-h-10 items-center rounded-full px-2.5 text-[13px] font-semibold whitespace-nowrap transition duration-300 ease-[var(--ease-lembut)] lg:px-3.5 lg:text-sm';
@endphp

{{-- Selalu dalam bentuk kapsul melayang (data-melayang statis), dari atas halaman hingga digulir. --}}
<header x-data="{ open: false }" data-melayang
    class="group fixed inset-x-0 top-0 z-40 transition-[padding] duration-500 ease-[var(--ease-lembut)] data-melayang:px-3 data-melayang:pt-3 sm:data-melayang:px-4">
    <nav class="mx-auto flex h-[72px] max-w-full items-center justify-between gap-3 border-b border-line bg-surface transition-all duration-500 ease-[var(--ease-lembut)] px-[max(clamp(1rem,4vw,4rem),calc((100%-1440px)/2+clamp(1rem,4vw,4rem)))]
        group-data-melayang:h-16 group-data-melayang:max-w-[1200px] group-data-melayang:rounded-full group-data-melayang:border group-data-melayang:pr-2 group-data-melayang:pl-3 group-data-melayang:shadow-[0_18px_50px_-18px_rgb(1_12_43_/_0.45)] sm:group-data-melayang:pr-2 sm:group-data-melayang:pl-3"
        aria-label="Navigasi {{ $peran?->label() }}">
        <a href="{{ route('dashboard') }}" class="shrink-0 rounded-full" aria-label="Beranda {{ $peran?->label() }}"><x-logo size="responsif" /></a>

        <ul class="hidden min-w-0 items-center gap-0.5 md:flex">
            @foreach ($menu as $item)
                @php $aktif = request()->routeIs($item[2]); @endphp
                <li @if (isset($item[3])) x-data="{ buka: false }" x-on:click.outside="buka = false" x-on:keydown.escape="buka = false" class="relative" @endif>
                    @isset($item[3])
                        <button type="button" x-on:click="buka = !buka" :aria-expanded="buka.toString()" aria-expanded="false" aria-haspopup="true"
                            @class([
                                $kelasMenu, 'gap-1',
                                'bg-primary text-white' => $aktif,
                                'text-muted hover:bg-surface-raised hover:text-text' => ! $aktif,
                            ])>
                            {{ $item[0] }}
                            <span class="inline-flex transition duration-300" :class="buka && 'rotate-180'"><x-icon name="chevron-right" class="size-4 rotate-90" /></span>
                        </button>
                        <ul x-show="buka" x-cloak x-transition.origin.top
                            class="absolute top-full left-0 mt-2 min-w-52 rounded-[20px] border border-line bg-surface p-2 shadow-[0_18px_50px_-18px_rgb(1_12_43_/_0.45)]">
                            @foreach ($item[3] as [$label, $route, $pola])
                                @php $anakAktif = request()->routeIs($pola); @endphp
                                <li>
                                    <a href="{{ route($route) }}" @class([
                                        'flex min-h-11 items-center rounded-[14px] px-3 text-sm font-semibold transition',
                                        'bg-primary text-white' => $anakAktif,
                                        'text-text hover:bg-surface-raised' => ! $anakAktif,
                                    ]) @if ($anakAktif) aria-current="page" @endif>{{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ route($item[1]) }}" @class([
                            $kelasMenu,
                            'bg-primary text-white' => $aktif,
                            'text-muted hover:bg-surface-raised hover:text-text' => ! $aktif,
                        ]) @if ($aktif) aria-current="page" @endif>
                            @isset($item[4])
                                <span class="lg:hidden" aria-hidden="true">{{ $item[4] }}</span><span class="max-lg:sr-only">{{ $item[0] }}</span>
                            @else
                                {{ $item[0] }}
                            @endisset
                        </a>
                    @endisset
                </li>
            @endforeach
        </ul>

        <div class="flex items-center gap-2">
            <x-tema-toggle />

            {{-- Menu akun: profil, halaman publik, keluar. --}}
            <div x-data="{ buka: false }" x-on:click.outside="buka = false" x-on:keydown.escape="buka = false" class="relative hidden md:block">
                <button type="button" x-on:click="buka = !buka" :aria-expanded="buka.toString()" aria-expanded="false" aria-haspopup="true"
                    class="flex min-h-11 items-center gap-2 rounded-full border border-line p-1 transition hover:border-brand hover:bg-surface-raised lg:pr-3"
                    aria-label="Menu akun {{ $user->nama }}">
                    <x-avatar :user="$user" size="size-9" />
                    <x-icon name="chevron-right" class="hidden size-4 rotate-90 text-muted lg:block" />
                </button>
                <div x-show="buka" x-cloak x-transition.origin.top.right
                    class="absolute top-full right-0 mt-2 w-64 rounded-[20px] border border-line bg-surface p-2 shadow-[0_18px_50px_-18px_rgb(1_12_43_/_0.45)]">
                    <div class="border-b border-line px-3 pt-2 pb-3">
                        <p class="truncate text-sm font-bold">{{ $user->nama }}</p>
                        <p class="truncate text-xs text-muted">{{ $peran?->label() }} · {{ $user->email }}</p>
                    </div>
                    <ul class="pt-2">
                        <li><a href="{{ route('profil.edit') }}" class="flex min-h-11 items-center gap-3 rounded-[14px] px-3 text-sm font-semibold hover:bg-surface-raised"><x-icon name="user" class="size-5 text-muted" /> Profil</a></li>
                        <li><a href="{{ route('beranda') }}" class="flex min-h-11 items-center gap-3 rounded-[14px] px-3 text-sm font-semibold hover:bg-surface-raised"><x-icon name="home" class="size-5 text-muted" /> Halaman utama AKSARA</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-[14px] px-3 text-sm font-semibold text-danger hover:bg-danger/10"><x-icon name="logout" class="size-5" /> Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <button type="button" class="grid size-11 place-items-center rounded-full bg-primary text-white transition hover:bg-primary-hover md:hidden" x-on:click="open = !open"
                :aria-expanded="open.toString()" aria-expanded="false" aria-controls="menu-portal-hp" :aria-label="open ? 'Tutup menu' : 'Buka menu'" aria-label="Buka menu">
                <x-icon name="menu" class="size-5" x-show="!open" />
                <x-icon name="x" class="size-5" x-show="open" x-cloak />
            </button>
        </div>
    </nav>

    {{-- Menu HP: dropdown dibuka rata menjadi judul kelompok + tautan, supaya semua fitur terlihat sekaligus. --}}
    <div id="menu-portal-hp" x-show="open" x-cloak x-transition.origin.top x-on:click.outside="open = false" x-on:keydown.escape.window="open = false"
        class="mx-3 mt-2 max-h-[calc(100svh-6rem)] max-w-[1200px] overflow-y-auto rounded-[24px] border border-line bg-surface p-3 shadow-[0_18px_50px_-18px_rgb(1_12_43_/_0.45)] sm:mx-auto md:hidden">
        <div class="mb-2 flex items-center gap-3 border-b border-line px-2 pb-3">
            <x-avatar :user="$user" />
            <span class="min-w-0">
                <span class="block truncate text-sm font-bold">{{ $user->nama }}</span>
                <span class="block truncate text-xs text-muted">{{ $peran?->label() }}</span>
            </span>
        </div>
        <ul class="space-y-1">
            @foreach ($menu as $item)
                @isset($item[3])
                    <li class="px-4 pt-2 pb-1 text-xs font-bold text-muted">{{ $item[0] }}</li>
                    @foreach ($item[3] as [$label, $route, $pola])
                        @php $aktif = request()->routeIs($pola); @endphp
                        <li><a href="{{ route($route) }}" @class(['flex min-h-12 items-center rounded-[14px] px-4 font-semibold', 'bg-primary text-white' => $aktif, 'text-text hover:bg-surface-raised' => ! $aktif]) @if ($aktif) aria-current="page" @endif>{{ $label }}</a></li>
                    @endforeach
                @else
                    @php $aktif = request()->routeIs($item[2]); @endphp
                    <li><a href="{{ route($item[1]) }}" @class(['flex min-h-12 items-center rounded-[14px] px-4 font-semibold', 'bg-primary text-white' => $aktif, 'text-text hover:bg-surface-raised' => ! $aktif]) @if ($aktif) aria-current="page" @endif>{{ $item[0] }}</a></li>
                @endisset
            @endforeach
            <li class="mt-2 border-t border-line pt-2"><a href="{{ route('profil.edit') }}" class="flex min-h-12 items-center gap-3 rounded-[14px] px-4 font-semibold hover:bg-surface-raised"><x-icon name="user" class="size-5 text-muted" /> Profil</a></li>
            <li><a href="{{ route('beranda') }}" class="flex min-h-12 items-center gap-3 rounded-[14px] px-4 font-semibold hover:bg-surface-raised"><x-icon name="home" class="size-5 text-muted" /> Halaman utama AKSARA</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-12 w-full items-center gap-3 rounded-[14px] px-4 font-semibold text-danger hover:bg-danger/10"><x-icon name="logout" class="size-5" /> Keluar</button>
                </form>
            </li>
        </ul>
    </div>
</header>
