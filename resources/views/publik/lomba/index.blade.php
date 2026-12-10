<x-layouts.publik title="Katalog Lomba">
    {{-- Kepala halaman berlatar resmi; filter bidang langsung di bawah judul karena itulah keputusan pertama pengunjung. --}}
    <section class="bg-glow border-b border-line">
        <div class="container-page pt-12 pb-8 lg:pt-16">
            <p class="halte">Katalog</p>
            <h1>Cari lomba yang <span class="stabilo">pas untukmu</span></h1>
            <p class="mt-3 max-w-xl text-[17px] text-text/85">Lomba penalaran Kemendiktisaintek yang dikelola Komunitas AKSARA. Saring per bidang, status, atau jenjang.</p>

            <nav aria-label="Filter bidang" class="-mx-4 mt-8 overflow-x-auto px-4">
                <ul class="flex gap-2 pb-1">
                    <li>
                        <a href="{{ route('lomba.index', array_filter([...$filter, 'bidang' => null, 'page' => null])) }}" @class([
                            'inline-flex min-h-11 items-center rounded-full border px-4 text-sm font-bold whitespace-nowrap transition',
                            'border-primary bg-primary text-white' => empty($filter['bidang']),
                            'border-line bg-surface text-text hover:border-brand' => ! empty($filter['bidang']),
                        ]) @if (empty($filter['bidang'])) aria-current="true" @endif>Semua bidang</a>
                    </li>
                    @foreach ($bidang as $b)
                        @php $aktif = ($filter['bidang'] ?? null) === $b->slug; @endphp
                        <li>
                            <a href="{{ route('lomba.index', array_filter([...$filter, 'bidang' => $b->slug, 'page' => null])) }}" style="--lomba: {{ $b->warna }}" @class([
                                'inline-flex min-h-11 items-center gap-2 rounded-full border px-4 text-sm font-bold whitespace-nowrap transition',
                                'border-ink bg-[color:var(--lomba)] text-ink dark:border-[color:var(--lomba)]' => $aktif,
                                'border-line bg-surface text-text hover:border-[color:var(--lomba)]' => ! $aktif,
                            ]) @if ($aktif) aria-current="true" @endif>
                                <span @class(['size-2.5 rounded-full', 'bg-ink' => $aktif, 'bg-[color:var(--lomba)]' => ! $aktif]) aria-hidden="true"></span>
                                {{ $b->nama }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </section>

    <div class="container-page py-8 lg:py-10">
        <form method="GET" action="{{ route('lomba.index') }}" class="mb-8 grid gap-3 rounded-[16px] border border-line bg-surface p-3 sm:grid-cols-2 lg:grid-cols-[1fr_190px_190px_auto]">
            @if (! empty($filter['bidang']))
                <input type="hidden" name="bidang" value="{{ $filter['bidang'] }}">
            @endif
            <div class="relative">
                <label for="q" class="sr-only">Cari lomba</label>
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-muted" />
                <input id="q" name="q" type="search" value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama lomba atau penyelenggara" class="field min-h-11 pl-10">
            </div>
            <div>
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="field min-h-11">
                    <option value="">Semua status</option>
                    @foreach ($statusOptions as $v => $l)
                        <option value="{{ $v }}" @selected(($filter['status'] ?? '') === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jenjang" class="sr-only">Jenjang</label>
                <select id="jenjang" name="jenjang" class="field min-h-11">
                    <option value="">Semua jenjang</option>
                    @foreach ($jenjang as $j)
                        <option value="{{ $j }}" @selected(($filter['jenjang'] ?? '') === $j)>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <x-button icon="search" class="sm:col-span-2 lg:col-span-1">Terapkan filter</x-button>
        </form>

        @if ($lomba->isEmpty())
            <x-empty-state icon="trophy" title="Tidak ada lomba yang cocok" message="Tidak ada lomba dengan kata kunci atau filter ini. Kosongkan filter untuk melihat semua lomba.">
                <x-button :href="route('lomba.index')" variant="secondary">Kosongkan filter</x-button>
            </x-empty-state>
        @else
            <p class="mb-4 text-sm text-muted" aria-live="polite">{{ $lomba->total() }} lomba ditemukan</p>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lomba as $item)
                    <x-lomba-card :lomba="$item" />
                @endforeach
            </div>
            {{ $lomba->links() }}
        @endif
    </div>
</x-layouts.publik>
