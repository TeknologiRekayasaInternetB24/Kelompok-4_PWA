<x-layouts.publik :title="$lomba->nama">
    @php
        $maskot = config("aksara.maskot.{$lomba->bidang->slug}");
        $tahapBerikutnya = $lomba->tahapan->first(fn ($t) => ($t->selesai ?? $t->mulai)->gte(today()));
    @endphp

    {{--
        Kepala detail memakai panggung bidang yang sama dengan seksi "6 bidang" di beranda:
        latar tint warna bidang, papan logo, dan maskot yang memperkenalkan diri.
    --}}
    <section style="--lomba: {{ $lomba->bidang->warna }}" class="bg-tint-lomba">
        <div class="container-lebar grid items-center gap-10 py-12 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16 lg:py-20">
            <div class="min-w-0">
                <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-1.5 text-sm font-bold text-text/75">
                    <a href="{{ route('lomba.index') }}" class="underline-offset-4 hover:text-text hover:underline">Katalog</a>
                    <x-icon name="chevron-right" class="size-3.5" />
                    <a href="{{ route('lomba.index', ['bidang' => $lomba->bidang->slug]) }}" class="underline-offset-4 hover:text-text hover:underline">{{ $lomba->bidang->nama }}</a>
                </nav>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-[color-mix(in_oklab,var(--lomba)_65%,white)] px-3 py-1 text-sm font-extrabold text-ink">{{ $lomba->bidang->nama }}</span>
                    <x-status :value="$lomba->status" />
                </div>
                <h1 class="mt-4 text-[clamp(2.25rem,1.3rem+3vw,4rem)] leading-[1.02]">{{ $lomba->nama }}</h1>

                <dl class="mt-6 grid grid-cols-3 gap-4 border-y border-text/15 py-4 text-sm">
                    <div><dt class="text-text/70">Penyelenggara</dt><dd class="mt-0.5 font-bold">{{ $lomba->penyelenggara ?? '-' }}</dd></div>
                    <div><dt class="text-text/70">Jenjang</dt><dd class="mt-0.5 font-bold">{{ $lomba->jenjang ?? '-' }}</dd></div>
                    <div><dt class="text-text/70">Edisi</dt><dd class="mt-0.5 font-bold">{{ $lomba->tahun }}</dd></div>
                </dl>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        @if (auth()->user()->hasRole('mahasiswa') && $lomba->isDibuka())
                            <x-tombol-pil :href="route('mahasiswa.pendaftaran.create', ['lomba' => $lomba->id])" icon="clipboard">Daftar lomba</x-tombol-pil>
                        @elseif (! auth()->user()->hasRole('mahasiswa'))
                            <p class="text-sm font-semibold text-text/80">Pendaftaran lomba dilakukan oleh akun mahasiswa.</p>
                        @endif
                    @else
                        @if ($lomba->isDibuka())
                            <x-tombol-pil :href="route('login')" icon="clipboard">Masuk untuk Mendaftar</x-tombol-pil>
                        @endif
                    @endauth
                    @unless ($lomba->isDibuka())
                        <p class="text-sm font-semibold text-text/80">Pendaftaran lomba ini sedang tidak dibuka.</p>
                    @endunless
                    @if ($lomba->link_resmi)
                        <x-tombol-pil :href="$lomba->link_resmi" variant="garis" icon="link" target="_blank" rel="noopener noreferrer">Laman resmi</x-tombol-pil>
                    @endif
                </div>
            </div>

            @if ($maskot)
                <div class="relative mx-auto w-full max-w-[min(100%,500px)] pb-28">
                    <div class="rounded-[32px] border-[6px] border-ink bg-[color:var(--lomba)] p-[7%] dark:border-[color-mix(in_oklab,var(--lomba)_55%,white)] dark:bg-[color-mix(in_oklab,var(--lomba)_70%,#010c2b)]">
                        <div class="grid aspect-[16/10] place-items-center rounded-[20px] bg-white p-[5%]" @isset($maskot['latar_logo']) style="background-color: {{ $maskot['latar_logo'] }}" @endisset>
                            @isset($maskot['logo'])
                                <img src="{{ asset('images/logo-lomba/'.$maskot['logo']) }}" alt="Logo {{ $lomba->bidang->nama }}" class="size-full min-h-0 object-contain" fetchpriority="high">
                            @else
                                <span class="text-3xl font-extrabold text-ink">{{ $lomba->bidang->nama }}</span>
                            @endisset
                        </div>
                    </div>
                    <figure class="absolute bottom-0 left-[2%] w-[32%] max-w-[170px]">
                        <x-maskot :slug="$lomba->bidang->slug" class="animate-lompat w-full drop-shadow-[0_6px_0_rgb(1_12_43_/_0.18)]" />
                        <figcaption class="absolute bottom-[10%] left-[104%] w-[min(56vw,250px)] rounded-[18px] rounded-bl-[4px] border-2 border-ink bg-white px-4 py-3 text-sm leading-snug text-ink">
                            <span class="block text-[16px] font-extrabold">Hai, aku <span class="text-brand-deep">{{ $maskot['nama'] }}</span>!</span>
                            {{ $maskot['sapaan'] }}
                        </figcaption>
                    </figure>
                </div>
            @endif
        </div>
    </section>

    <div class="container-lebar grid gap-10 py-12 lg:grid-cols-[1fr_400px] lg:gap-16 lg:py-16">
        <div class="space-y-10">
            @foreach (array_filter(['Tentang lomba' => $lomba->deskripsi, 'Syarat peserta' => $lomba->syarat, 'Panduan' => $lomba->panduan]) as $judul => $isi)
                <section>
                    <h2 class="flex items-center gap-3 text-2xl lg:text-3xl">
                        <span class="grid size-10 shrink-0 place-items-center rounded-[12px] bg-aksara text-[16px] font-extrabold text-ink tabular-nums" aria-hidden="true">{{ $loop->iteration }}</span>
                        {{ $judul }}
                    </h2>
                    <p class="prose-aksara mt-4 text-[17px] leading-relaxed text-text/85">{{ $isi }}</p>
                </section>
            @endforeach

            @if ($lomba->pengumuman->isNotEmpty())
                <section>
                    <h2 class="text-2xl lg:text-3xl">Pengumuman terkait</h2>
                    <ul class="mt-4 grid gap-3">
                        @foreach ($lomba->pengumuman as $p)
                            <li>
                                <a href="{{ route('beranda') }}#pengumuman-{{ $p->id }}" class="flex items-center justify-between gap-4 rounded-[20px] bg-surface p-4 ring-1 ring-line transition hover:ring-2 hover:ring-brand">
                                    <span>
                                        <span class="block font-bold">{{ $p->judul }}</span>
                                        <span class="text-xs text-muted">{{ $p->terbit_pada->translatedFormat('d M Y') }}</span>
                                    </span>
                                    <x-icon name="chevron-right" class="size-5 shrink-0 text-muted" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <aside style="--lomba: {{ $lomba->bidang->warna }}" class="lg:sticky lg:top-28 lg:self-start">
            <div class="overflow-hidden rounded-[28px] bg-surface ring-1 ring-line">
                <div class="bg-panggung px-6 py-5">
                    <h2 class="text-xl text-white">Tahapan & timeline</h2>
                    @if ($tahapBerikutnya)
                        <p class="mt-1 text-sm text-white/85">Berikutnya: <span class="font-bold text-white">{{ $tahapBerikutnya->nama_tahap }}</span> · {{ $tahapBerikutnya->labelJarak() }}</p>
                    @endif
                </div>
                <div class="p-6">
                    @if ($lomba->tahapan->isEmpty())
                        <p class="text-sm text-muted">Tahapan belum diumumkan. Pantau <a href="{{ route('kalender') }}" class="font-bold text-brand underline underline-offset-4">jadwal lomba</a>.</p>
                    @else
                        <x-timeline :tahapan="$lomba->tahapan" :warna="$lomba->bidang->warna" />
                    @endif
                </div>
            </div>
        </aside>
    </div>
</x-layouts.publik>
