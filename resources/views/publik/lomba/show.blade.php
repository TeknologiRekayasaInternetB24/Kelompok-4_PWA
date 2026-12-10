<x-layouts.publik :title="$lomba->nama">
    @php $maskotBidang = config("aksara.maskot.{$lomba->bidang->slug}"); @endphp
    <section style="--lomba: {{ $lomba->bidang->warna }}" class="relative overflow-hidden border-b border-line bg-surface">
        <div class="h-2 bg-[color:var(--lomba)]" aria-hidden="true"></div>
        <div class="container-page relative grid gap-8 py-10 lg:grid-cols-[1fr_auto] lg:items-end lg:py-14">
            <div>
                <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-1.5 text-sm font-semibold text-muted">
                    <a href="{{ route('lomba.index') }}" class="underline-offset-4 hover:text-text hover:underline">Katalog</a>
                    <x-icon name="chevron-right" class="size-3.5" />
                    <a href="{{ route('lomba.index', ['bidang' => $lomba->bidang->slug]) }}" class="underline-offset-4 hover:text-text hover:underline">{{ $lomba->bidang->nama }}</a>
                </nav>
                <div class="flex flex-wrap items-center gap-2">
                    <x-bidang-badge :bidang="$lomba->bidang" size="md" />
                    <x-status :value="$lomba->status" />
                </div>
                <h1 class="mt-4 max-w-3xl">{{ $lomba->nama }}</h1>
                <dl class="mt-6 flex flex-wrap gap-x-10 gap-y-3 text-sm">
                    <div><dt class="text-muted">Penyelenggara</dt><dd class="mt-0.5 font-bold">{{ $lomba->penyelenggara ?? '-' }}</dd></div>
                    <div><dt class="text-muted">Jenjang</dt><dd class="mt-0.5 font-bold">{{ $lomba->jenjang ?? '-' }}</dd></div>
                    <div><dt class="text-muted">Edisi</dt><dd class="mt-0.5 font-bold">{{ $lomba->tahun }}</dd></div>
                </dl>
            </div>
            @if ($maskotBidang)
                <x-maskot :slug="$lomba->bidang->slug" class="hidden w-36 lg:block" />
            @endif
        </div>
    </section>

    <div class="container-page grid gap-8 py-10 lg:grid-cols-[1fr_360px]">
        <div class="space-y-6">
            <x-card title="Deskripsi">
                <p class="prose-aksara">{{ $lomba->deskripsi }}</p>
            </x-card>
            @if ($lomba->syarat)
                <x-card title="Syarat Peserta">
                    <p class="prose-aksara">{{ $lomba->syarat }}</p>
                </x-card>
            @endif
            @if ($lomba->panduan)
                <x-card title="Panduan">
                    <p class="prose-aksara">{{ $lomba->panduan }}</p>
                </x-card>
            @endif
            @if ($lomba->pengumuman->isNotEmpty())
                <x-card title="Pengumuman terkait">
                    <ul class="divide-y divide-line">
                        @foreach ($lomba->pengumuman as $p)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <a href="{{ route('pengumuman.show', $p) }}" class="font-bold underline-offset-4 hover:text-brand hover:underline">{{ $p->judul }}</a>
                                <p class="text-xs text-muted">{{ $p->terbit_pada->translatedFormat('d M Y') }}</p>
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <x-card>
                @auth
                    @if (auth()->user()->hasRole('mahasiswa'))
                        @if ($lomba->isDibuka())
                            <x-button :href="route('mahasiswa.pendaftaran.create', ['lomba' => $lomba->id])" size="lg" variant="accent" class="w-full" icon="clipboard">Daftar Lomba</x-button>
                        @else
                            <x-alert type="info">Pendaftaran untuk lomba ini sedang tidak dibuka.</x-alert>
                        @endif
                    @else
                        <x-alert type="info">Pendaftaran lomba dilakukan oleh akun mahasiswa.</x-alert>
                    @endif
                @else
                    @if ($lomba->isDibuka())
                        <x-button :href="route('login')" size="lg" variant="accent" class="w-full" icon="clipboard">Masuk untuk Mendaftar</x-button>
                        <p class="mt-3 text-center text-xs text-muted">Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-brand underline underline-offset-4">Minta akun</a></p>
                    @else
                        <x-alert type="info">Pendaftaran untuk lomba ini sedang tidak dibuka.</x-alert>
                    @endif
                @endauth

                @if ($lomba->link_resmi)
                    <x-button :href="$lomba->link_resmi" variant="secondary" class="mt-3 w-full" icon="link" target="_blank" rel="noopener noreferrer">Laman Resmi</x-button>
                @endif
            </x-card>

            <x-card title="Tahapan & Timeline">
                @if ($lomba->tahapan->isEmpty())
                    <p class="text-sm text-muted">Tahapan belum diumumkan.</p>
                @else
                    <x-timeline :tahapan="$lomba->tahapan" :warna="$lomba->bidang->warna" />
                @endif
            </x-card>
        </aside>
    </div>
</x-layouts.publik>
