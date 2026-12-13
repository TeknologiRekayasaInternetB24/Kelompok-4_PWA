<x-layouts.publik title="Katalog Lomba" overlay>
    {{--
        Kepala katalog di atas panggung biru seperti hero beranda. Pencarian dan pilihan bidang ada di sini
        karena itulah keputusan pertama pengunjung.
    --}}
    <section class="bg-panggung">
        <div class="container-lebar pt-[calc(72px+2.5rem)] pb-12 lg:pt-[calc(72px+3.5rem)] lg:pb-16">
            <p class="halte">Katalog</p>
            <h1 class="max-w-3xl text-[clamp(2.25rem,1.3rem+3.6vw,4.5rem)] leading-[1.02] text-white">Cari lomba yang <span class="stabilo">pas untukmu</span></h1>
            <p class="mt-4 max-w-xl text-lg text-white">Semua lomba penalaran yang dikelola AKSARA. Saring per bidang, status, atau jenjang.</p>

            <form method="GET" action="{{ route('lomba.index') }}" class="mt-8 grid gap-3 rounded-[28px] bg-surface p-3 text-text sm:grid-cols-2 lg:grid-cols-[1fr_200px_200px_auto]">
                @if (! empty($filter['bidang']))
                    <input type="hidden" name="bidang" value="{{ $filter['bidang'] }}">
                @endif
                <div class="relative sm:col-span-2 lg:col-span-1">
                    <label for="q" class="sr-only">Cari lomba</label>
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-muted" />
                    <input id="q" name="q" type="search" value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama lomba atau penyelenggara" class="field min-h-12 rounded-full pl-11">
                </div>
                <div>
                    <label for="status" class="sr-only">Status</label>
                    <select id="status" name="status" class="field min-h-12 rounded-full">
                        <option value="">Semua status</option>
                        @foreach ($statusOptions as $v => $l)
                            <option value="{{ $v }}" @selected(($filter['status'] ?? '') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="jenjang" class="sr-only">Jenjang</label>
                    <select id="jenjang" name="jenjang" class="field min-h-12 rounded-full">
                        <option value="">Semua jenjang</option>
                        @foreach ($jenjang as $j)
                            <option value="{{ $j }}" @selected(($filter['jenjang'] ?? '') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-aksara px-6 font-extrabold text-ink transition hover:bg-[#f0ec00] sm:col-span-2 lg:col-span-1">
                    <x-icon name="search" class="size-5" /> Cari
                </button>
            </form>
        </div>

        {{-- Pilihan bidang: maskot + nama, sama dengan deretan bidang di hero beranda. --}}
        <nav aria-label="Filter bidang" class="border-t border-white/20">
            <ul class="container-lebar flex gap-2 overflow-x-auto py-5 lg:flex-wrap">
                <li class="shrink-0">
                    <a href="{{ route('lomba.index', array_filter([...$filter, 'bidang' => null, 'page' => null])) }}" @class([
                        'inline-flex min-h-12 items-center rounded-full px-5 text-sm font-bold whitespace-nowrap transition',
                        'bg-white text-ink' => empty($filter['bidang']),
                        'border border-white/30 bg-white/10 text-white hover:bg-white/20' => ! empty($filter['bidang']),
                    ]) @if (empty($filter['bidang'])) aria-current="true" @endif>Semua bidang</a>
                </li>
                @foreach ($bidang as $b)
                    @php $aktif = ($filter['bidang'] ?? null) === $b->slug; @endphp
                    <li class="shrink-0" style="--lomba: {{ $b->warna }}">
                        <a href="{{ route('lomba.index', array_filter([...$filter, 'bidang' => $b->slug, 'page' => null])) }}" @class([
                            'inline-flex min-h-12 items-center gap-2 rounded-full py-1 pr-5 pl-1.5 text-sm font-bold whitespace-nowrap transition',
                            'bg-[color-mix(in_oklab,var(--lomba)_65%,white)] text-ink ring-2 ring-white' => $aktif,
                            'border border-white/30 bg-white/10 text-white hover:bg-white/20' => ! $aktif,
                        ]) @if ($aktif) aria-current="true" @endif>
                            <span class="grid size-9 place-items-center rounded-full bg-white"><x-maskot :slug="$b->slug" class="size-7" /></span>
                            {{ $b->nama }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </section>

    <section class="container-lebar py-12 lg:py-16">
        @if ($lomba->isEmpty())
            <div class="flex flex-col items-start gap-5 rounded-[28px] bg-surface p-6 ring-1 ring-line sm:flex-row sm:items-center">
                <x-aksa class="w-20 shrink-0" aria-hidden="true" />
                <div class="flex-1">
                    <p class="font-bold">Tidak ada lomba yang cocok.</p>
                    <p class="text-sm text-muted">Coba kata kunci lain, atau kosongkan filter untuk melihat semua lomba.</p>
                </div>
                <x-tombol-pil :href="route('lomba.index')" variant="garis">Kosongkan filter</x-tombol-pil>
            </div>
        @else
            <p class="mb-6 text-sm font-bold text-muted" aria-live="polite">{{ $lomba->total() }} lomba ditemukan</p>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lomba as $item)
                    <x-lomba-card :lomba="$item" />
                @endforeach
            </div>
            {{ $lomba->links() }}
        @endif
    </section>
</x-layouts.publik>
