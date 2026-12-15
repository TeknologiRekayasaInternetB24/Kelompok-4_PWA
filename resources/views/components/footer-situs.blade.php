{{--
    Footer situs, dipakai halaman publik (layouts/publik) dan portal Mahasiswa & Dosen (layouts/app).
    `tautan` berisi [label, href] untuk kolom Jelajahi.
--}}
@props(['tautan' => []])
@php
    /** @var array<int, array{0: string, 1: string, 2: string}> $bidangFooter [nama, slug, warna] */
    $bidangFooter = [
        ['PKM', 'pkm', '#6FE152'],
        ['Pilmapres', 'pilmapres', '#D1495B'],
        ['Satria Data', 'satria-data', '#536DFE'],
        ['Olivia', 'olivia', '#CF7DFF'],
        ['KMIPN', 'kmipn', '#F2A541'],
        ['Gemastik', 'gemastik', '#2DDBB2'],
    ];
@endphp

{{-- Footer ringkas berlatar hitam polos di kedua tema: identitas di kiri, tautan di kanan, satu baris hak cipta. --}}
<footer class="bg-black text-white">
    <div class="container-lebar flex flex-col gap-6 py-8 lg:flex-row lg:items-start lg:justify-between lg:gap-12">
        <div class="max-w-sm space-y-3">
            <x-logo />
            <p class="flex items-start gap-2 text-sm text-white/70">
                <x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-aksara" />
                Politeknik Elektronika Negeri Surabaya, Keputih, Sukolilo, Surabaya
            </p>
        </div>

        <div class="grid gap-5 text-sm sm:grid-cols-2 lg:flex lg:gap-12">
            <nav aria-labelledby="footer-jelajahi">
                <h2 id="footer-jelajahi" class="mb-2 text-xs font-bold text-white/70">Jelajahi</h2>
                <ul class="flex max-w-xs flex-wrap gap-x-4">
                    @foreach ($tautan as [$label, $href])
                        <li><a href="{{ $href }}" class="inline-flex min-h-9 items-center font-medium text-white/85 underline-offset-4 hover:text-white hover:underline">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2 class="mb-2 text-xs font-bold text-white/70">Bidang lomba</h2>
                <ul class="flex max-w-xs flex-wrap gap-x-4">
                    @foreach ($bidangFooter as [$nama, $slug, $warna])
                        <li style="--lomba: {{ $warna }}">
                            <a href="{{ route('lomba.index', ['bidang' => $slug]) }}" class="inline-flex min-h-9 items-center gap-1.5 font-medium text-white/85 underline-offset-4 hover:text-white hover:underline">
                                <span class="size-2 rounded-full bg-[color:var(--lomba)]" aria-hidden="true"></span>{{ $nama }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="container-lebar flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-3 text-xs text-white/70">
            <p>&copy; {{ now()->year }} Komunitas Penalaran AKSARA PENS</p>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex min-h-9 items-center font-bold text-aksara underline-offset-4 hover:underline">Buka dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex min-h-9 items-center font-bold text-aksara underline-offset-4 hover:underline">Masuk</a>
                    <a href="{{ route('register') }}" class="inline-flex min-h-9 items-center font-bold text-aksara underline-offset-4 hover:underline">Buat akun</a>
                @endauth
                <a href="#konten" class="inline-flex min-h-9 items-center font-semibold text-white underline-offset-4 hover:underline">Kembali ke atas</a>
            </div>
        </div>
    </div>
</footer>
