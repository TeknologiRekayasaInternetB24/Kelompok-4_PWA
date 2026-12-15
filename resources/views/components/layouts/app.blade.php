@props(['title' => null, 'polos' => false])
@php
    $user = auth()->user();
    $peran = $user->peran();

    /** Mahasiswa & Dosen memakai header portal gaya landing; Admin tetap memakai sidebar. */
    $portal = in_array($peran, [\App\Enums\Peran::Mahasiswa, \App\Enums\Peran::Dosen], true);
    /** Menu sidebar Admin; menu Mahasiswa & Dosen ada di components/nav-portal. */
    $menu = match ($peran) {
        \App\Enums\Peran::Admin, \App\Enums\Peran::SuperAdmin => array_values(array_filter([
            ['admin.dashboard', 'Dashboard', 'home', 'admin.dashboard'],
            ['admin.bidang.index', 'Bidang Lomba', 'tag', ['admin.bidang.*', 'admin.lomba.*']],
            ['admin.agenda.index', 'Agenda', 'calendar', 'admin.agenda.*'],
            ['admin.pengumuman.index', 'Pengumuman', 'megaphone', 'admin.pengumuman.*'],
            ['admin.prestasi.index', 'Prestasi', 'flag', 'admin.prestasi.*'],
            ['admin.pendaftaran.index', 'Pendaftaran', 'clipboard', 'admin.pendaftaran.*'],
            ['admin.tim.index', 'Tim & Pembimbing', 'users', 'admin.tim.*'],
            ['admin.pengguna.index', 'Pengguna', 'user', 'admin.pengguna.*'],
            ['admin.log.index', 'Log Aktivitas', 'list', 'admin.log.*'],
            $peran === \App\Enums\Peran::SuperAdmin ? ['admin.pengaturan.index', 'Pengaturan', 'cog', 'admin.pengaturan.*'] : null,
        ])),
        default => [],
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <x-layouts.head :title="$title" />
</head>
@if ($portal)
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded-[10px] focus:bg-primary focus:px-3 focus:py-2 focus:text-white">Lewati ke konten</a>

    <x-nav-portal />

    {{--
        `polos`: halaman mengatur sendiri seksi penuh layarnya (beranda mahasiswa), tanpa container dan padding.
        Slot `hero` (opsional): blok biru penuh layar di bawah header, seperti hero landing.
    --}}
    @if ($polos)
        <main id="konten" tabindex="-1" class="flex-1 outline-none">{{ $slot }}</main>
    @else
        @isset($hero)
            <section class="bg-panggung relative overflow-hidden">
                <div class="container-lebar pt-[calc(72px+2.5rem)] pb-10 lg:pt-[calc(72px+3.5rem)] lg:pb-14">{{ $hero }}</div>
            </section>
        @endisset

        <main id="konten" tabindex="-1" @class(['container-lebar flex-1 py-8 outline-none lg:py-12', 'pt-[calc(72px+2rem)] lg:pt-[calc(72px+3rem)]' => ! isset($hero)])>
            <x-alert />
            {{ $slot }}
        </main>
    @endif

    <x-footer-situs :tautan="[
        ['Beranda', route('dashboard')],
        ['Katalog Lomba', route('lomba.index')],
        ['Jadwal Lomba', route('kalender')],
        ['Profil', route('profil.edit')],
        ['Halaman utama AKSARA', route('beranda')],
    ]" />
</body>
@else
<body x-data="{ sidebar: false }" x-on:keydown.escape.window="sidebar = false" class="min-h-screen">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded-[10px] focus:bg-primary focus:px-3 focus:py-2 focus:text-white">Lewati ke konten</a>

    {{-- Sidebar: dikelompokkan per peran dan portal; penanda aktif memakai bentuk (bilah kuning) + warna + bobot huruf. --}}
    <div x-show="sidebar" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-ink/60 lg:hidden" x-on:click="sidebar = false"></div>
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-line bg-surface transition-transform duration-300 ease-[var(--ease-lembut)] lg:translate-x-0"
        aria-label="Menu {{ $peran?->label() }}">
        <div class="flex h-16 items-center justify-between border-b border-line px-5">
            <a href="{{ route('beranda') }}" class="rounded-full" aria-label="Beranda"><x-logo /></a>
            <button type="button" class="grid size-11 place-items-center rounded-full text-muted hover:bg-surface-raised hover:text-text lg:hidden" x-on:click="sidebar = false" aria-label="Tutup menu"><x-icon name="x" /></button>
        </div>
        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            <p class="px-3 pt-2 pb-1.5 text-xs font-bold text-muted">{{ $peran?->label() }}</p>
            @foreach ($menu as [$route, $label, $icon, $pattern])
                @php $aktif = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @class([
                    'relative flex min-h-11 items-center gap-3 rounded-[16px] px-3 text-sm transition',
                    'bg-primary font-bold text-white' => $aktif,
                    'font-medium text-muted hover:bg-surface-raised hover:text-text' => ! $aktif,
                ]) @if ($aktif) aria-current="page" @endif>
                    @if ($aktif)<span class="absolute top-2.5 bottom-2.5 left-0 w-1 rounded-r-full bg-aksara" aria-hidden="true"></span>@endif
                    <x-icon :name="$icon" />
                    {{ $label }}
                </a>
            @endforeach

            <p class="px-3 pt-6 pb-1.5 text-xs font-bold text-muted">Portal</p>
            <a href="{{ route('lomba.index') }}" class="flex min-h-11 items-center gap-3 rounded-[16px] px-3 text-sm font-medium text-muted transition hover:bg-surface-raised hover:text-text"><x-icon name="trophy" /> Katalog Lomba</a>
            <a href="{{ route('kalender') }}" class="flex min-h-11 items-center gap-3 rounded-[16px] px-3 text-sm font-medium text-muted transition hover:bg-surface-raised hover:text-text"><x-icon name="calendar" /> Kalender</a>
            @php $profilAktif = request()->routeIs('profil.*'); @endphp
            <a href="{{ route('profil.edit') }}" @class([
                'relative flex min-h-11 items-center gap-3 rounded-[16px] px-3 text-sm transition',
                'bg-primary font-bold text-white' => $profilAktif,
                'font-medium text-muted hover:bg-surface-raised hover:text-text' => ! $profilAktif,
            ]) @if ($profilAktif) aria-current="page" @endif>
                @if ($profilAktif)<span class="absolute top-2.5 bottom-2.5 left-0 w-1 rounded-r-full bg-aksara" aria-hidden="true"></span>@endif
                <x-icon name="user" /> Profil
            </a>
        </nav>
        <div class="border-t border-line p-3">
            <div class="flex items-center gap-3 px-2 py-2">
                <x-avatar :user="$user" />
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-bold">{{ $user->nama }}</span>
                    <span class="block truncate text-xs text-muted">{{ $user->email }}</span>
                </span>
                <x-tema-toggle />
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-[16px] px-3 text-sm font-medium text-muted transition hover:bg-danger/10 hover:text-danger">
                    <x-icon name="logout" /> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-surface px-4 sm:px-6 lg:hidden">
            <button type="button" class="grid size-11 place-items-center rounded-full hover:bg-surface-raised" x-on:click="sidebar = true" :aria-expanded="sidebar.toString()" aria-expanded="false" aria-label="Buka menu"><x-icon name="menu" class="size-6" /></button>
            <span class="flex-1 truncate font-bold">{{ $title ?? 'AKSARA PENS' }}</span>
            <x-tema-toggle />
        </header>
        <main id="konten" tabindex="-1" class="mx-auto w-full max-w-[1200px] px-4 py-6 outline-none sm:px-6 lg:py-10">
            <x-alert />
            {{ $slot }}
        </main>
    </div>
</body>
@endif
</html>
