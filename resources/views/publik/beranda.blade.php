<x-layouts.publik overlay>
    @php
        $totalLomba = $bidang->sum('lomba_publik_count');
        $tenggatPertama = $tenggat->first();
        $jalurBidang = config('aksara.jalur_bidang');
        $kelompokJalur = $bidang->groupBy(fn ($b) => config("aksara.maskot.{$b->slug}.jalur", 'pendaftaran'));

        /** Kalimat Aksa saat disentuh; semua angka diambil dari data dan konfigurasi. */
        $sapaanAksa = array_values(array_filter([
            'Hai! Aku Aksa. Ketuk aku lagi, ada tips buat kamu.',
            $bidang->isNotEmpty() ? "Ada {$bidang->count()} bidang lomba. Geser ke bawah, pilih yang paling cocok." : null,
            'Belum punya tim? Bentuk sendiri di portal, '.config('aksara.tim.min_anggota').' sampai '.config('aksara.tim.max_anggota').' orang.',
            $tenggatPertama ? "Tenggat terdekat: {$tenggatPertama->nama_tahap}. Jangan sampai kelewatan!" : null,
            'Berkas maksimal '.(config('aksara.berkas.maks_kb') / 1024).' MB per file. Siapkan dari sekarang, ya.',
        ]));
        $sapaanTema = [
            'dark' => 'Gelap, ya? Tenang, lampu ideku tetap menyala.',
            'light' => 'Terang lagi! Yuk, lanjut keliling.',
        ];
    @endphp

    {{--
        1. Hero: blok biru AKSARA penuh layar, warna dominan halaman. Satu fokus: judul.
        Aksa di kanan bisa disentuh (berganti sapaan) dan matanya mengikuti kursor.
    --}}
    <section id="beranda" data-spy="beranda" class="bg-panggung relative overflow-hidden">
        <div class="container-lebar grid items-center gap-6 pt-[calc(72px+2.5rem)] pb-10 lg:min-h-[min(100svh,980px)] lg:grid-cols-[1.25fr_0.75fr] lg:gap-10 lg:pt-[calc(72px+3rem)] lg:pb-14">
            <div class="min-w-0">
                <h1 class="text-[clamp(2.75rem,1.2rem+5vw,6rem)] leading-[0.98] tracking-[-0.04em] text-white">
                    Selamat datang,<br>
                    <span class="stabilo mt-2">calon juara!</span>
                </h1>
                <p class="mt-6 max-w-[38rem] text-[clamp(1.0625rem,0.98rem+0.4vw,1.3125rem)] leading-relaxed text-white">
                    Semua lomba penalaran yang dinaungi Komunitas Penalaran AKSARA PENS ada di satu portal:
                    info lomba, tim, berkas, sampai bimbingan dosen.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-tombol-pil href="#lomba">Pilih bidang lomba</x-tombol-pil>
                    @auth
                        <x-tombol-pil :href="route('dashboard')" variant="garis-terang">Buka dashboard</x-tombol-pil>
                    @else
                        <x-tombol-pil :href="route('register')" variant="garis-terang">Minta akun</x-tombol-pil>
                    @endauth
                </div>

                {{-- Kesan pertama: teman maskot tiap bidang, tiap wajah membuka tab bidangnya. --}}
                <div x-data class="mt-10 flex items-center gap-4">
                    <ul class="flex -space-x-3" aria-label="Maskot bidang lomba">
                        @foreach ($bidang as $b)
                            <li style="--lomba: {{ $b->warna }}">
                                <a href="#lomba" x-on:click="$dispatch('pilih-bidang', {{ $loop->index }})" aria-label="Lihat bidang {{ $b->nama }}"
                                    class="grid size-14 place-items-center rounded-full border-[3px] border-white bg-[color-mix(in_oklab,var(--lomba)_35%,white)] transition duration-300 hover:z-10 hover:-translate-y-1.5 sm:size-16">
                                    <x-maskot :slug="$b->slug" class="size-11 sm:size-12" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-sm leading-snug text-white"><span class="font-extrabold">{{ $bidang->count() }} teman maskot</span><br>siap menemanimu di tiap bidang.</p>
                </div>
            </div>

            <div x-data="aksa(@js($sapaanAksa), @js($sapaanTema))" class="relative mx-auto w-full max-w-[min(72vw,300px)] pt-16 sm:max-w-[360px] lg:max-w-[min(36vw,520px)] lg:pt-10">
                <p aria-live="polite" x-text="teks"
                    class="animate-sapa absolute top-0 left-0 z-10 max-w-[230px] rounded-[18px] rounded-bl-[4px] border-2 border-ink bg-white px-4 py-3 text-sm leading-snug font-semibold text-ink sm:-left-6 lg:top-0 lg:-left-14 lg:max-w-[260px] lg:text-[16px]">{{ $sapaanAksa[0] }}</p>
                <button type="button" x-on:click="sentuh()" aria-label="Sapa Aksa: tampilkan tips berikutnya"
                    class="block w-full rounded-[40px] transition active:scale-[0.98]">
                    <x-aksa menyambut x-ref="svg" class="w-full" aria-hidden="true" />
                </button>
            </div>
        </div>

        {{-- Indeks bidang: angka dari jumlah lomba publik per bidang di basis data. --}}
        <div x-data class="border-t border-white/20">
            <div class="container-lebar flex flex-col gap-3 py-5 lg:flex-row lg:items-center lg:gap-8">
                <p class="shrink-0 text-sm text-white">
                    <span class="text-xl font-extrabold tabular-nums">{{ $bidang->count() }}</span> bidang,
                    <span class="text-xl font-extrabold tabular-nums">{{ $totalLomba }}</span> lomba dibuka
                </p>
                <ul class="-mx-[clamp(1rem,4vw,4rem)] flex gap-2 overflow-x-auto px-[clamp(1rem,4vw,4rem)] pb-1 lg:mx-0 lg:flex-wrap lg:overflow-visible lg:px-0 lg:pb-0">
                    @foreach ($bidang as $b)
                        <li style="--lomba: {{ $b->warna }}" class="shrink-0">
                            <a href="#lomba" x-on:click="$dispatch('pilih-bidang', {{ $loop->index }})"
                                class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/30 bg-white/10 px-4 text-sm font-semibold text-white transition hover:border-white hover:bg-white/20">
                                <span class="size-2.5 rounded-full bg-[color:var(--lomba)] ring-2 ring-white/70" aria-hidden="true"></span>
                                {{ $b->nama }}
                                <span class="tabular-nums">{{ $b->lomba_publik_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{--
        2. Tentang: dua bidang setengah layar. Kiri = masalah lama (dicoret), kanan = jawabannya
        di atas biru panggung yang menempel sampai tepi layar.
    --}}
    <section id="tentang" data-spy="tentang" class="grid lg:grid-cols-2">
        <div class="tepi-kiri bg-surface py-16 pr-[clamp(1rem,4vw,4rem)] lg:py-28 lg:pr-16 dark:bg-base">
            <p class="halte">Mengenal AKSARA</p>
            <h2 class="text-[clamp(2rem,1.2rem+3vw,3.75rem)] leading-[1.05]">Tidak ada lagi info <span class="stabilo">tercecer.</span></h2>
            <p class="mt-6 max-w-xl text-[17px] leading-relaxed text-text/85 lg:text-lg">
                Komunitas Penalaran AKSARA PENS mewadahi mahasiswa yang ingin berprestasi di lomba penalaran nasional.
                Dulu infonya tersebar di WhatsApp dan Instagram, pendaftarannya manual, dan bimbingan tidak tercatat.
            </p>

            <p class="mt-10 text-sm font-bold text-muted">Dulu begini:</p>
            <ul class="mt-4 flex flex-wrap gap-3" aria-label="Masalah sebelum ada portal">
                @foreach ([
                    ['chat', 'Info lomba di 12 grup WA', '-rotate-2'],
                    ['megaphone', 'Poster tenggelam di feed IG', 'rotate-1'],
                    ['document', 'Berkas_final_v3_revisi.pdf', 'rotate-2'],
                    ['clock', 'Lupa tenggat proposal', '-rotate-1'],
                ] as [$icon, $teks, $miring])
                    <li class="{{ $miring }} flex items-center gap-2.5 rounded-[14px] border border-line bg-base px-3.5 py-2.5 dark:bg-surface">
                        <x-icon :name="$icon" class="size-5 shrink-0 text-danger" />
                        <span class="text-sm font-medium text-muted line-through decoration-danger decoration-2">{{ $teks }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="tepi-kanan bg-ink py-16 text-white dark:bg-surface-raised pl-[clamp(1rem,4vw,4rem)] lg:py-28 lg:pl-16">
            <h3 class="text-[clamp(1.5rem,1.1rem+1.4vw,2.25rem)] font-extrabold text-white">Sekarang, semuanya di satu portal</h3>
            <dl class="mt-8 divide-y divide-white/20 border-y border-white/20">
                @foreach ([
                    ['trophy', 'Informasi lomba', 'Katalog, syarat, dan timeline resmi tiap bidang.'],
                    ['users', 'Tim dan pendaftaran', 'Bentuk tim, unggah berkas, lalu pantau verifikasinya.'],
                    ['academic', 'Pembinaan dosen', 'Draf berversi dan umpan balik yang tercatat.'],
                    ['shield', 'Akses sesuai peran', 'Mahasiswa, dosen, dan admin hanya melihat yang perlu.'],
                ] as [$icon, $judul, $isi])
                    <div class="flex items-start gap-5 py-6">
                        <span class="grid size-12 shrink-0 place-items-center rounded-[14px] bg-aksara text-ink"><x-icon :name="$icon" class="size-6" /></span>
                        <div>
                            <dt class="text-lg font-bold text-white lg:text-xl">{{ $judul }}</dt>
                            <dd class="mt-1 text-white">{{ $isi }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{--
        3. Bidang lomba: panggung bertab. Latar seksi berubah ke warna bidang yang dipilih,
        maskotnya melompat saat tampil dan miring mengikuti kursor.
    --}}
    <section id="lomba" data-spy="lomba" style="--lomba: {{ $bidang->first()?->warna ?? '#536DFE' }}"
        x-data="panggungBidang(@js($bidang->pluck('warna')->values()))" :style="gaya" x-on:pilih-bidang.window="pilih($event.detail)"
        class="bg-tint-lomba">
        <div class="container-lebar py-16 lg:py-24">
            <div class="grid gap-4 lg:grid-cols-[1fr_1fr] lg:items-end">
                <div>
                    <p class="halte">Bidang lomba</p>
                    <h2 class="text-[clamp(2rem,1.2rem+3vw,3.75rem)] leading-[1.05]">{{ $bidang->count() }} bidang, satu tujuan: podium</h2>
                </div>
                <p class="text-lg text-text/85 lg:pb-2">Setiap bidang yang dinaungi AKSARA punya teman maskot dan alur ikut sendiri. Pilih bidangnya untuk melihat jalurnya.</p>
            </div>

            @if ($bidang->isEmpty())
                <x-empty-state class="mt-10" icon="trophy" title="Belum ada bidang lomba" message="Bidang lomba yang ditambahkan admin akan tampil di sini." />
            @else
                <div role="tablist" aria-label="Pilih bidang lomba" x-on:keydown="tombol($event)"
                    class="-mx-[clamp(1rem,4vw,4rem)] mt-10 flex gap-2 overflow-x-auto px-[clamp(1rem,4vw,4rem)] pt-2 pb-3 lg:mx-0 lg:grid lg:grid-cols-6 lg:overflow-visible lg:px-0">
                    @foreach ($bidang as $i => $b)
                        <button type="button" role="tab" id="tab-{{ $b->slug }}" aria-controls="panel-{{ $b->slug }}" x-ref="tab{{ $i }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}" :aria-selected="(aktif === {{ $i }}).toString()" :tabindex="aktif === {{ $i }} ? 0 : -1"
                            x-on:click="pilih({{ $i }})" style="--lomba: {{ $b->warna }}"
                            class="group/tab flex min-h-16 shrink-0 items-center gap-3 rounded-[18px] border-2 px-3 py-2 text-left transition duration-300 ease-[var(--ease-lembut)]"
                            :class="aktif === {{ $i }} ? 'border-ink bg-[color-mix(in_oklab,var(--lomba)_65%,white)] text-ink -translate-y-1 dark:border-[color:var(--lomba)] dark:bg-[color-mix(in_oklab,var(--lomba)_28%,var(--color-surface))] dark:text-text' : 'border-transparent bg-surface text-text hover:border-line'">
                            <x-maskot :slug="$b->slug" alt="" class="size-11 shrink-0 object-contain transition duration-300 group-hover/tab:-translate-y-1 group-hover/tab:rotate-[-6deg]" />
                            <span class="min-w-0">
                                <span class="block leading-tight font-bold whitespace-nowrap">{{ $b->nama }}</span>
                                <span class="text-xs font-semibold whitespace-nowrap tabular-nums">{{ $b->lomba_publik_count }} lomba</span>
                            </span>
                        </button>
                    @endforeach
                </div>

                @foreach ($bidang as $i => $b)
                    @php
                        $maskot = config("aksara.maskot.{$b->slug}") ?? config('aksara.maskot.aksa');
                        $jalur = $jalurBidang[$maskot['jalur'] ?? 'pendaftaran'];
                        $tautan = $maskot['tautan'] ?? null;
                        $maskotKanan = $i % 2 === 0;
                    @endphp
                    <div role="tabpanel" id="panel-{{ $b->slug }}" aria-labelledby="tab-{{ $b->slug }}" x-show="aktif === {{ $i }}" @if (! $loop->first) x-cloak @endif
                        style="--lomba: {{ $b->warna }}" class="mt-8 grid items-center gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:gap-14">
                        {{--
                            Panggung bidang: logo resmi lomba di kartu putih (logo berlatar putih, DESIGN.md §11) di atas
                            papan warna bidang. Maskot berdiri di pojok bawah, kanan dan kiri bergantian per bidang,
                            memperkenalkan dirinya lewat balon di sisi seberang.
                        --}}
                        <div x-on:pointermove="miring($event)" x-on:pointerleave="$el.style.setProperty('--miring', '0deg')"
                            class="relative mx-auto w-full max-w-[min(100%,540px)] pb-32 sm:pb-28">
                            <div class="rounded-[32px] border-[6px] border-ink bg-[color:var(--lomba)] p-[7%] dark:border-[color-mix(in_oklab,var(--lomba)_55%,white)] dark:bg-[color-mix(in_oklab,var(--lomba)_70%,#010c2b)]">
                                <div class="grid aspect-[16/10] place-items-center rounded-[20px] bg-white p-[5%]" @isset($maskot['latar_logo']) style="background-color: {{ $maskot['latar_logo'] }}" @endisset>
                                    @isset($maskot['logo'])
                                        @php [$logoW, $logoH] = @getimagesize(public_path('images/logo-lomba/'.$maskot['logo'])) ?: [180, 64]; @endphp
                                        <img src="{{ asset('images/logo-lomba/'.$maskot['logo']) }}" alt="Logo {{ $b->nama }}" width="{{ $logoW }}" height="{{ $logoH }}"
                                            class="size-full min-h-0 object-contain" loading="lazy" decoding="async">
                                    @else
                                        <span class="text-center text-[clamp(1.75rem,1.2rem+2vw,3rem)] font-extrabold text-ink">{{ $b->nama }}</span>
                                    @endisset
                                </div>
                            </div>

                            <figure @class(['absolute bottom-0 w-[34%] max-w-[190px]', 'right-[2%]' => $maskotKanan, 'left-[2%]' => ! $maskotKanan])>
                                <x-maskot :slug="$b->slug" class="animate-lompat w-full drop-shadow-[0_6px_0_rgb(1_12_43_/_0.18)] transition-[rotate] duration-300 ease-[var(--ease-lembut)] [rotate:var(--miring,0deg)]" />
                                <figcaption @class([
                                    'absolute bottom-[8%] w-[min(56vw,260px)] rounded-[18px] border-2 border-ink bg-white px-4 py-3 text-sm leading-snug text-ink',
                                    'right-[104%] rounded-br-[4px]' => $maskotKanan,
                                    'left-[104%] rounded-bl-[4px]' => ! $maskotKanan,
                                ])>
                                    <span class="block text-[16px] font-extrabold">Hai, aku <span class="text-brand-deep">{{ $maskot['nama'] }}</span>!</span>
                                    <span class="block text-xs font-bold text-ink/70">{{ $maskot['peran'] }}</span>
                                    @isset($maskot['sapaan'])
                                        <span class="mt-1.5 block font-semibold">{{ $maskot['sapaan'] }}</span>
                                    @endisset
                                </figcaption>
                            </figure>
                        </div>

                        <article class="rounded-[28px] border-2 border-ink/10 bg-surface p-6 sm:p-9 lg:p-11 dark:border-white/10">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <p class="text-sm font-bold text-lomba">Bidang {{ $i + 1 }} dari {{ $bidang->count() }} · bersama {{ $maskot['nama'] }}</p>
                                <span class="rounded-full bg-[color-mix(in_oklab,var(--lomba)_65%,white)] px-3 py-1 text-xs font-bold text-ink">{{ $b->lomba_publik_count }} lomba dibuka</span>
                            </div>
                            <h3 class="mt-2 text-[clamp(2rem,1.4rem+2vw,3.25rem)] leading-tight font-extrabold tracking-[-0.02em]">{{ $b->nama }}</h3>
                            <p class="mt-3 text-[17px] leading-relaxed text-text/85">{{ $b->deskripsi }}</p>

                            <div class="mt-6 flex items-start gap-4 rounded-[18px] bg-[color:var(--lomba)]/15 p-4 sm:p-5">
                                <span class="grid size-11 shrink-0 place-items-center rounded-full bg-[color:var(--lomba)] text-ink"><x-icon :name="$jalur['ikon']" class="size-5" /></span>
                                <span>
                                    <span class="block font-bold">Jalur: {{ $jalur['label'] }}</span>
                                    <span class="text-text/85">{{ $jalur['keterangan'] }}</span>
                                    @isset($maskot['catatan_jalur'])
                                        <span class="mt-2 flex items-start gap-1.5 text-sm font-bold text-lomba">
                                            <x-icon name="info" class="mt-0.5 size-4 shrink-0" />
                                            {{ $maskot['catatan_jalur'] }}
                                        </span>
                                    @endisset
                                </span>
                            </div>

                            <div class="mt-7 flex flex-wrap gap-3">
                                <x-tombol-pil :href="route('lomba.index', ['bidang' => $b->slug])" variant="brand">Lihat lomba {{ $b->nama }}</x-tombol-pil>
                                @if ($tautan)
                                    <x-tombol-pil :href="$tautan" variant="garis" target="_blank" rel="noopener noreferrer" icon="link">Website resmi</x-tombol-pil>
                                @endif
                            </div>
                        </article>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    {{--
        4. Cara ikut: tiga langkah nyata dengan lebar sesuai isi. Langkah ketiga, tempat jalur bercabang,
        memuat isi terbanyak sehingga paling lebar dan diberi biru panggung.
    --}}
    <section id="cara-ikut" class="container-lebar py-16 lg:py-28">
        <div class="grid gap-4 lg:grid-cols-[1fr_1fr] lg:items-end">
            <div>
                <p class="halte">Cara ikut</p>
                <h2 class="text-[clamp(2rem,1.2rem+3vw,3.75rem)] leading-[1.05]">Dari akun sampai jalur bidangmu</h2>
            </div>
            <p class="text-lg text-text/85 lg:pb-2">Mulainya sama untuk semua. Setelah memilih bidang, ikuti alur khusus bidang tersebut.</p>
        </div>

        <ol class="mt-12 grid gap-4 lg:grid-cols-[1fr_1fr_1.45fr]">
            @foreach ([
                ['Minta akun', 'Daftar dengan NRP dan email kampus, lalu tunggu admin AKSARA memverifikasi akunmu.'],
                ['Pilih bidang lomba', 'Jelajahi bidang di atas, lalu cek syarat dan tenggat tiap lombanya.'],
                ['Ikuti jalur bidangmu', 'Tiap bidang punya alur sendiri:'],
            ] as $n => [$judul, $isi])
                <li data-muncul style="transition-delay: {{ $n * 100 }}ms"
                    @class(['rounded-[28px] p-6 sm:p-8 lg:p-10', 'border-2 border-ink/10 bg-surface dark:border-white/10' => $n < 2, 'bg-panggung' => $n === 2])>
                    <span @class(['block text-[clamp(3.5rem,2.2rem+4.5vw,6.5rem)] leading-none font-extrabold tracking-[-0.05em] tabular-nums', 'text-brand' => $n < 2, 'text-aksara' => $n === 2])>0{{ $n + 1 }}</span>
                    <h3 @class(['mt-4 text-xl lg:text-2xl', 'text-white' => $n === 2])>{{ $judul }}</h3>
                    <p @class(['mt-2 text-[15px] lg:text-[16px]', 'text-text/85' => $n < 2, 'text-white' => $n === 2])>{{ $isi }}</p>

                    @if ($n === 2)
                        <ul class="mt-5 grid gap-2">
                            @foreach ($kelompokJalur as $kunciJalur => $daftarBidang)
                                <li class="flex items-start gap-3 rounded-[16px] bg-white/12 px-4 py-3 text-sm text-white">
                                    <x-icon :name="$jalurBidang[$kunciJalur]['ikon']" class="mt-0.5 size-5 shrink-0 text-aksara" />
                                    <span>
                                        <span class="block font-bold">{{ $jalurBidang[$kunciJalur]['label'] }}</span>
                                        {{ $daftarBidang->pluck('nama')->join(', ', ' dan ') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ol>

        <div class="mt-10">
            @guest
                <x-tombol-pil :href="route('register')" variant="brand" icon="arrow-right">Mulai dari langkah 1: minta akun</x-tombol-pil>
            @else
                <x-tombol-pil href="#lomba" variant="brand">Pilih bidang lomba</x-tombol-pil>
            @endguest
        </div>
    </section>

    {{-- 5. Tenggat terdekat: blok biru panggung kedua, kartu tanggal bisa digeser di HP. --}}
    <section id="timeline" data-spy="timeline" class="bg-panggung">
        <div class="container-lebar py-16 lg:py-24">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="halte">Jangan sampai lewat</p>
                    <h2 class="text-[clamp(2rem,1.2rem+3vw,3.75rem)] leading-[1.05] text-white">Tenggat terdekat</h2>
                    <p class="mt-3 text-lg text-white">Tahap yang perlu disiapkan dalam waktu dekat, diurutkan dari yang paling dulu.</p>
                </div>
                <x-tombol-pil :href="route('kalender')" variant="sorot" icon="calendar">Buka kalender lengkap</x-tombol-pil>
            </div>

            @if ($tenggat->isEmpty())
                <div class="mt-10 rounded-[28px] bg-surface p-2 text-text">
                    <x-empty-state class="border-0" icon="calendar" title="Belum ada tenggat terdekat" message="Tahap lomba yang dijadwalkan admin akan muncul di sini. Sementara itu, cek kalender untuk tahap yang sudah lewat." />
                </div>
            @else
                <ol class="-mx-[clamp(1rem,4vw,4rem)] mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-[clamp(1rem,4vw,4rem)] pb-3 lg:mx-0 lg:grid lg:grid-cols-5 lg:overflow-visible lg:px-0 lg:pb-0">
                    @foreach ($tenggat as $t)
                        <li style="--lomba: {{ $t->lomba->bidang->warna }}" class="w-[78%] shrink-0 snap-start sm:w-[44%] lg:w-auto">
                            <a href="{{ route('lomba.show', $t->lomba) }}"
                                class="flex h-full flex-col gap-4 rounded-[24px] bg-surface p-5 text-text transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-1.5">
                                <span class="flex items-end justify-between gap-3">
                                    <span class="flex flex-col items-center rounded-[14px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] px-3 py-2 text-ink">
                                        <span class="text-3xl leading-none font-extrabold tabular-nums">{{ $t->mulai->format('d') }}</span>
                                        <span class="text-xs font-bold">{{ $t->mulai->translatedFormat('M Y') }}</span>
                                    </span>
                                    <span class="text-xs font-bold text-lomba">{{ $t->mulai->isToday() ? 'Hari ini' : $t->mulai->diffForHumans() }}</span>
                                </span>
                                <span class="min-w-0">
                                    <span class="block font-bold lg:line-clamp-2">{{ $t->lomba->nama }}</span>
                                    <span class="mt-1 block text-sm text-muted">{{ $t->nama_tahap }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>

    {{-- 6. Prestasi: panggung para juara PENS (data nyata, atau keadaan kosong yang jujur). --}}
    <section id="prestasi" class="container-lebar py-16 lg:py-28">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl">
                <p class="halte">Panggung juara</p>
                <h2 class="text-[clamp(2rem,1.2rem+3vw,3.75rem)] leading-[1.05]">Mereka sudah naik podium</h2>
                <p class="mt-3 text-lg text-text/85">Prestasi mahasiswa PENS di lomba penalaran nasional. Giliranmu berikutnya.</p>
            </div>

            @if ($ringkasanPrestasi['total'] > 0)
                <dl class="grid grid-cols-3 divide-x divide-line rounded-[20px] border border-line bg-surface text-center">
                    @foreach ([['total', 'Prestasi'], ['tahun_ini', 'Tahun ini'], ['lomba', 'Lomba']] as [$kunci, $label])
                        <div class="flex flex-col-reverse px-5 py-3 lg:px-7">
                            <dt class="text-xs font-semibold text-muted">{{ $label }}</dt>
                            <dd class="text-2xl font-extrabold tabular-nums lg:text-4xl">{{ $ringkasanPrestasi[$kunci] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        @if ($prestasi->isEmpty())
            <div class="mt-10 flex flex-col items-center rounded-[28px] bg-laut px-6 py-14 text-center lg:py-20">
                <div class="flex items-end gap-1.5" aria-hidden="true">
                    @foreach (['pilmapres', 'aksa', 'gemastik'] as $p => $slug)
                        <div class="group/podium flex flex-col items-center">
                            <x-maskot :slug="$slug" alt="" :class="Arr::toCssClasses(['relative z-10 h-auto transition duration-300 group-hover/podium:-translate-y-2', 'aksa-senang w-28 lg:w-36' => $p === 1, 'w-20 lg:w-24' => $p !== 1])" />
                            <span @class([
                                'grid w-24 place-items-center rounded-t-[12px] border-2 border-b-0 border-ink font-extrabold lg:w-32',
                                'h-20 bg-aksara text-2xl text-ink lg:h-24' => $p === 1,
                                'h-12 bg-primary text-white lg:h-14' => $p === 0,
                                'h-9 bg-lomba-gemastik text-ink lg:h-10' => $p === 2,
                            ])>{{ [2, 1, 3][$p] }}</span>
                        </div>
                    @endforeach
                </div>
                <h3 class="mt-8 text-2xl">Panggung juara sedang disiapkan</h3>
                <p class="mt-2 max-w-md text-text/85">Belum ada prestasi yang diarsipkan. Setelah pengurus mencatat juara dari PENS, nama tim dan karyanya tampil di sini.</p>
            </div>
        @else
            <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($prestasi as $item)
                    @php $bidangJuara = $item->lomba->bidang; @endphp
                    <li data-muncul style="--lomba: {{ $bidangJuara?->warna ?? '#536DFE' }}; transition-delay: {{ ($loop->index % 3) * 80 }}ms"
                        class="group overflow-hidden rounded-[24px] border border-line bg-surface transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-1 hover:border-[color:var(--lomba)]">
                        {{-- Area foto: sementara maskot bidang sampai foto juara tersedia. --}}
                        <div class="relative grid aspect-[4/3] place-items-center overflow-hidden bg-[color:var(--lomba)]/25">
                            <x-maskot :slug="$bidangJuara?->slug ?? 'aksa'" alt="" class="h-auto w-2/5 transition duration-500 ease-[var(--ease-lembut)] group-hover:scale-105" />
                            <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 rounded-full bg-aksara px-3 py-1 text-xs font-extrabold text-ink">
                                <x-icon name="trophy" class="size-3.5" /> {{ $item->peringkat }}
                            </span>
                            <span class="absolute top-4 right-4 rounded-full bg-surface px-2.5 py-1 text-xs font-bold">{{ $item->tahun }}</span>
                        </div>
                        <div class="p-5">
                            <p class="text-xs font-bold text-lomba">{{ $bidangJuara?->nama }}</p>
                            <h3 class="mt-1 line-clamp-2 text-[16px] font-bold">{{ $item->lomba->nama }}</h3>
                            @if ($item->judul_karya)
                                <p class="mt-1 line-clamp-2 text-sm text-text/80">{{ $item->judul_karya }}</p>
                            @endif
                            @if ($item->tim)
                                <p class="mt-3 flex items-center gap-1.5 text-xs text-muted"><x-icon name="users" class="size-3.5" /> {{ $item->tim->nama }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- 7. Dana kompetisi: fitur yang belum jalan, ditandai jujur "Segera hadir". Latar laut penuh layar. --}}
    <section id="dana" class="bg-laut">
        <div class="container-lebar grid gap-10 py-16 lg:grid-cols-[1fr_1.1fr] lg:gap-20 lg:py-24">
            <div>
                <span class="mb-4 inline-flex items-center gap-1.5 rounded-full border border-warning/50 bg-surface px-3 py-1 text-xs font-bold text-warning">
                    <x-icon name="clock" class="size-3.5" /> Segera hadir
                </span>
                <h2 class="text-[clamp(2rem,1.2rem+2.6vw,3.25rem)] leading-[1.05]">Dana kompetisi untuk timmu</h2>
                <p class="mt-5 text-lg text-text/85">
                    Biaya jangan jadi penghalang. AKSARA menyiapkan pengajuan dana kompetisi yang diseleksi secara terbuka,
                    langsung dari dashboard tim yang sudah terdaftar di portal.
                </p>
                <ul class="mt-6 space-y-3">
                    @foreach ([
                        ['users', 'Diajukan oleh tim yang terdaftar di lomba lewat portal AKSARA.'],
                        ['clipboard', 'Pengajuan dipilah dan dinilai dengan kriteria yang diumumkan.'],
                        ['shield', 'Setiap keputusan tercatat dan dapat ditelusuri.'],
                    ] as [$icon, $teks])
                        <li class="flex items-start gap-3">
                            <x-icon :name="$icon" class="mt-0.5 size-5 shrink-0 text-brand" />
                            <span class="text-text/85">{{ $teks }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-6 text-sm text-text/85">Syarat dan komponen yang dapat didanai akan diumumkan melalui
                    <a href="#pengumuman" class="font-bold text-brand underline underline-offset-4">pengumuman</a>.</p>
            </div>

            <ol class="grid gap-3 sm:grid-cols-2">
                @foreach ([
                    ['Ajukan', 'Tim mengisi rincian anggaran dan dokumen pendukung.'],
                    ['Pemilahan', 'Admin memeriksa kelengkapan berkas.'],
                    ['Penilaian', 'Pengajuan dinilai dan diurutkan berdasarkan kriteria.'],
                    ['Keputusan', 'Disetujui, disesuaikan, atau ditolak beserta alasannya.'],
                    ['Pencairan', 'Dana disalurkan kepada tim terpilih.'],
                    ['Laporan', 'Tim melaporkan penggunaan dana dan hasil lomba.'],
                ] as $n => [$tahap, $ket])
                    <li class="flex gap-4 rounded-[20px] bg-surface p-5">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-primary text-sm font-extrabold text-white">{{ $n + 1 }}</span>
                        <span>
                            <span class="block font-bold">{{ $tahap }}</span>
                            <span class="block text-sm text-muted">{{ $ket }}</span>
                        </span>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{--
        Pengumuman langsung di beranda (tidak ada halaman terpisah). Yang disematkan atau terbaru tampil penuh
        di kartu panggung biru; sisanya bisa dibuka di tempat. Tautan #pengumuman-{id} membuka butirnya.
    --}}
    @php
        $sorotan = $pengumuman->first();
        $lainnya = $pengumuman->skip(1);
    @endphp
    <section id="pengumuman" data-spy="pengumuman" x-data="pengumumanTerbuka" class="scroll-mt-20 bg-surface">
        <div class="container-lebar py-16 lg:py-24">
            <p class="halte">Kabar komunitas</p>
            <h2 class="text-[clamp(2rem,1.2rem+2.6vw,3.25rem)] leading-[1.05]">Pengumuman</h2>

            @if ($sorotan)
                <div class="mt-10 grid gap-6 lg:grid-cols-[1fr_1.1fr] lg:items-start">
                    <article id="pengumuman-{{ $sorotan->id }}" class="bg-panggung scroll-mt-28 rounded-[28px] p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-2 text-sm text-white/85">
                            @if ($sorotan->disematkan)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-aksara px-3 py-1 text-xs font-extrabold text-ink"><x-icon name="pin" class="size-3.5" /> Disematkan</span>
                            @else
                                <span class="rounded-full bg-aksara px-3 py-1 text-xs font-extrabold text-ink">Terbaru</span>
                            @endif
                            <time datetime="{{ $sorotan->terbit_pada->toIso8601String() }}">{{ $sorotan->terbit_pada->translatedFormat('d F Y') }}</time>
                        </div>
                        <h3 class="mt-4 text-2xl leading-tight font-extrabold text-white lg:text-3xl">{{ $sorotan->judul }}</h3>
                        <p class="prose-aksara mt-4 leading-relaxed text-white">{{ $sorotan->isi }}</p>
                        <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-white/85">
                            @if (config('aksara.privasi.tampilkan_penulis'))
                                <span>Oleh {{ $sorotan->penulis->nama }}</span>
                            @endif
                            @if ($sorotan->lomba)
                                <a href="{{ route('lomba.show', $sorotan->lomba) }}" style="--lomba: {{ $sorotan->lomba->bidang->warna }}"
                                    class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white px-4 font-bold text-ink transition hover:bg-white/90">
                                    <span class="size-2.5 rounded-full bg-[color:var(--lomba)]" aria-hidden="true"></span>{{ $sorotan->lomba->nama }}
                                </a>
                            @endif
                        </div>
                    </article>

                    @if ($lainnya->isNotEmpty())
                        <ul class="grid gap-3">
                            @foreach ($lainnya as $p)
                                <li style="--lomba: {{ $p->lomba?->bidang->warna ?? '#536DFE' }}">
                                    <details id="pengumuman-{{ $p->id }}" class="group scroll-mt-28 rounded-[24px] bg-base ring-1 ring-line transition open:ring-2 open:ring-[color:var(--lomba)]">
                                        <summary class="flex cursor-pointer list-none items-center gap-4 p-4 [&::-webkit-details-marker]:hidden">
                                            <span class="flex w-14 shrink-0 flex-col items-center rounded-[14px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-1.5 text-ink">
                                                <span class="text-xl leading-none font-extrabold tabular-nums">{{ $p->terbit_pada->format('d') }}</span>
                                                <span class="text-[11px] font-bold">{{ $p->terbit_pada->translatedFormat('M') }}</span>
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block font-bold leading-snug">{{ $p->judul }}</span>
                                                <span class="block truncate text-xs text-muted">{{ $p->lomba?->bidang->nama ?? 'Umum' }}@if (config('aksara.privasi.tampilkan_penulis')) · {{ $p->penulis->nama }}@endif</span>
                                            </span>
                                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-surface transition group-open:rotate-45" aria-hidden="true"><x-icon name="plus" class="size-4" /></span>
                                        </summary>
                                        <div class="px-4 pb-5 sm:pl-[5.5rem]">
                                            <p class="prose-aksara text-text/85">{{ $p->isi }}</p>
                                            @if ($p->lomba)
                                                <a href="{{ route('lomba.show', $p->lomba) }}" class="mt-3 inline-flex min-h-10 items-center gap-1.5 text-sm font-bold text-brand underline-offset-4 hover:underline">
                                                    Lihat {{ $p->lomba->nama }} <x-icon name="chevron-right" class="size-4" />
                                                </a>
                                            @endif
                                        </div>
                                    </details>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @else
                <div class="mt-10 flex items-center gap-5 rounded-[28px] bg-base p-6">
                    <x-aksa class="w-20 shrink-0" aria-hidden="true" />
                    <p><span class="block font-bold">Belum ada pengumuman.</span>
                        <span class="text-sm text-muted">Kabar dari pengurus AKSARA akan tampil di sini.</span></p>
                </div>
            @endif
        </div>
    </section>

    {{-- 9. FAQ: pertanyaan nyata seputar alur AKSARA, jawaban sebagian diambil dari konfigurasi. --}}
    @php
        $jenisWajib = collect(config('aksara.berkas.jenis'))->where('wajib', true)->pluck('label');
        $faq = [
            ['Apa itu Komunitas Penalaran AKSARA?', 'AKSARA adalah komunitas penalaran di Politeknik Elektronika Negeri Surabaya yang mewadahi mahasiswa untuk berprestasi di lomba penalaran nasional. Portal ini menyatukan informasi lomba, pembentukan tim, pengumpulan berkas, dan bimbingan dosen.'],
            ['Bagaimana cara mendapatkan akun?', 'Pilih "Minta Akun", isi data diri, lalu tunggu admin AKSARA memverifikasi permintaanmu. Setelah disetujui, kamu bisa masuk ke portal.'],
            ['Apakah semua bidang lomba alurnya sama?', 'Tidak. PKM menggunakan tautan langsung ke website resmi penyelenggara. KMIPN, Olivia, Satria Data, dan Gemastik lebih banyak berupa pembinaan dan pengumpulan internal; khusus KMIPN, informasi dari dosen mitra disampaikan melalui website AKSARA. Pilmapres diawali dengan Liga Mawapres. Jenis jalur tiap bidang tertera di panel bidangnya.'],
            ['Apa itu Liga Mawapres?', 'Liga Mawapres adalah kegiatan berbasis pengumpulan berkas untuk mahasiswa angkatan 2024 sampai 2026, untuk mengenali minat dan menjaring mahasiswa berprestasi menuju Pilmapres.'],
            ['Apakah saya harus sudah punya tim?', 'Tidak. Kamu bisa membentuk tim sendiri di portal dan mengajak teman. Satu tim berisi '.config('aksara.tim.min_anggota').' sampai '.config('aksara.tim.max_anggota').' orang, termasuk ketua.'],
            ['Berkas apa saja yang wajib diunggah?', 'Berkas wajib: '.$jenisWajib->join(', ', ' dan ').'. Berkas lain seperti surat pernyataan orisinalitas bersifat opsional.'],
            ['Format dan ukuran berkas apa yang diterima?', 'Format '.strtoupper(collect(config('aksara.berkas.ekstensi'))->join(', ')).' dengan ukuran maksimal '.(config('aksara.berkas.maks_kb') / 1024).' MB per berkas.'],
        ];
    @endphp
    <section id="faq" class="container-lebar py-16 lg:py-28">
        <div class="grid gap-10 lg:grid-cols-[1fr_1.6fr] lg:gap-20">
            <div class="lg:sticky lg:top-28 lg:self-start">
                <p class="halte">Tanya jawab</p>
                <h2 class="text-[clamp(2rem,1.2rem+2.6vw,3.25rem)] leading-[1.05]">Pertanyaan yang sering diajukan</h2>
                <p class="mt-3 text-text/85">Belum menemukan jawabannya? Pantau pengumuman terbaru atau hubungi pengurus AKSARA.</p>
                <x-aksa class="aksa-mikir mt-8 hidden w-40 lg:block" aria-hidden="true" />
            </div>

            <div class="divide-y divide-line overflow-hidden rounded-[28px] border-2 border-ink/10 bg-surface dark:border-white/10">
                @foreach ($faq as [$tanya, $jawab])
                    <details class="group">
                        <summary class="flex min-h-16 list-none items-center justify-between gap-4 px-5 py-4 text-[17px] font-bold transition hover:bg-surface-raised sm:px-7 [&::-webkit-details-marker]:hidden">
                            {{ $tanya }}
                            <span class="grid size-9 shrink-0 place-items-center rounded-full border border-line transition duration-300 ease-[var(--ease-lembut)] group-open:rotate-45 group-open:border-ink group-open:bg-aksara group-open:text-ink" aria-hidden="true">
                                <x-icon name="plus" class="size-4" />
                            </span>
                        </summary>
                        <p class="px-5 pb-6 text-[16px] leading-relaxed text-text/85 sm:px-7">{{ $jawab }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 10. Ajakan: pantun AKSARA di atas biru tua merek, penuh layar, sama di dua tema karena ini momen identitas. --}}
    <section class="bg-penutup">
        <div class="container-lebar py-16 text-center lg:py-24">
            <div class="mx-auto mb-10 flex w-fit items-end -space-x-3" aria-hidden="true">
                @foreach (['gemastik', 'kmipn', 'pkm', 'aksa', 'pilmapres', 'olivia', 'satria-data'] as $slug)
                    <x-maskot :slug="$slug" alt=""
                        :class="Arr::toCssClasses(['h-auto transition duration-300 ease-[var(--ease-pegas)] hover:-translate-y-3 hover:rotate-[-4deg]', 'aksa-ide relative z-10 w-24 sm:w-28 lg:w-40' => $slug === 'aksa', 'w-11 sm:w-16 lg:w-24' => $slug !== 'aksa'])" />
                @endforeach
            </div>
            <h2 class="sr-only">Siap jadi juara berikutnya?</h2>
            <blockquote class="mx-auto max-w-3xl text-[clamp(1.375rem,1rem+1.6vw,2.5rem)] leading-relaxed italic">
                <p>Burung hantu hinggap di dahan,<br>Lampu ide bersinar terang.</p>
                <p class="mt-1 font-extrabold">Mimpi besar jangan ditahan,<br>Bersama <span class="stabilo not-italic">AKSARA</span> jadi pemenang.</p>
            </blockquote>
            <p class="mx-auto mt-6 max-w-xl text-lg">Satu akun untuk lomba, tim, dan bimbingan dosen. Langkah pertamamu menuju podium dimulai di sini.</p>
            <div class="mt-9 flex flex-wrap justify-center gap-3">
                @auth
                    <x-tombol-pil :href="route('dashboard')" variant="sorot">Buka dashboard</x-tombol-pil>
                @else
                    <x-tombol-pil :href="route('register')" variant="sorot">Minta akun</x-tombol-pil>
                    <x-tombol-pil :href="route('login')" variant="garis-terang">Saya sudah punya akun</x-tombol-pil>
                @endauth
            </div>
        </div>
    </section>
</x-layouts.publik>
