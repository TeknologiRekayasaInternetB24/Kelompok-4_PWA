<x-layouts.app title="Beranda" polos>
    @php
        $user = auth()->user();
        $sapaan = $user->namaSapaan();
        $tenggatPertama = $terdekat->first(fn ($t) => ! $t->mulai->isPast() || $t->mulai->isToday());

        /** Keterangan waktu: tahapan yang sudah mulai tapi belum selesai ditulis "sedang berlangsung". */
        $kapan = fn ($t): string => match (true) {
            $t->mulai->isToday() => 'hari ini',
            $t->mulai->isPast() => 'sedang berlangsung',
            default => $t->mulai->diffForHumans(),
        };
        $timPertama = $tim->first();
        $lolosInternal = $pendaftaran->where('status', \App\Enums\PendaftaranStatus::Terverifikasi);
        $menungguVerifikasi = $pendaftaran->where('status', \App\Enums\PendaftaranStatus::Diajukan);

        /** Kalimat Aksa, masing-masing dengan ekspresi (lihat .aksa-{ekspresi} di app.css). */
        $kalimatAksa = array_values(array_filter([
            ['teks' => "Hai, {$sapaan}! Aku Aksa, siap menemanimu berburu juara.", 'ekspresi' => 'senang'],
            ['teks' => 'Juara bukan soal bakat. Juara itu latihan yang tidak pernah berhenti.', 'ekspresi' => 'semangat'],
            $tenggatPertama ? ['teks' => "Psst, {$tenggatPertama->nama_tahap} {$tenggatPertama->lomba->nama} ".$kapan($tenggatPertama).'. Siapkan dari sekarang, ya!', 'ekspresi' => 'mikir'] : null,
            $timPertama
                ? ['teks' => "Tim {$timPertama->nama} pasti bisa! Jangan lupa cek jadwal bimbingan.", 'ekspresi' => 'kedip']
                : ['teks' => 'Belum punya tim? Ajak '.(config('aksara.tim.min_anggota') - 1).' temanmu dan bentuk tim hari ini.', 'ekspresi' => 'kedip'],
            ['teks' => 'PENS kampus tradisi juara. Sekarang giliranmu menambah ceritanya!', 'ekspresi' => 'semangat'],
        ]));
    @endphp

    {{-- 1. @fitur Perkenalan: salam, data diri mahasiswa, kalimat motivasi, dan Aksa yang menyapa. --}}
    <section class="bg-panggung relative overflow-hidden" aria-labelledby="judul-sapaan">
        <div class="container-lebar pt-[calc(76px+2.5rem)] pb-8 lg:pt-[calc(76px+3.5rem)] lg:pb-10">
            <div class="grid items-center gap-8 md:grid-cols-[1fr_auto] lg:grid-cols-[1.2fr_0.8fr] lg:gap-10">
                <div class="min-w-0">
                    <p class="halte">Beranda Mahasiswa</p>
                    <h1 id="judul-sapaan" class="text-[clamp(2.5rem,1.4rem+4vw,5rem)] leading-[1] tracking-[-0.035em] text-white">
                        Halo, <span class="stabilo">{{ $sapaan }}</span>
                    </h1>

                    <ul class="mt-6 flex flex-wrap gap-2" aria-label="Data diri">
                        @if ($user->program_studi)
                            <li class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white/12 px-4 text-sm font-semibold text-white ring-1 ring-white/25"><x-icon name="academic" class="size-4" /> {{ $user->program_studi }}</li>
                        @endif
                        @if ($user->angkatan)
                            <li class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white/12 px-4 text-sm font-semibold text-white ring-1 ring-white/25"><x-icon name="calendar" class="size-4" /> Angkatan {{ $user->angkatan }}</li>
                        @endif
                        @if ($user->nim_nip)
                            <li class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white/12 px-4 text-sm font-semibold text-white ring-1 ring-white/25"><x-icon name="user" class="size-4" /> NRP {{ $user->nim_nip }}</li>
                        @endif
                        @if (! $user->program_studi || ! $user->angkatan)
                            <li><a href="{{ route('profil.edit') }}" class="inline-flex min-h-10 items-center gap-2 rounded-full border-2 border-dashed border-white/60 px-4 text-sm font-semibold text-white hover:border-white hover:bg-white/10"><x-icon name="pencil" class="size-4" /> Lengkapi program studi &amp; angkatan</a></li>
                        @endif
                    </ul>

                    <p class="mt-7 max-w-[34rem] text-[clamp(1.25rem,1rem+1vw,1.75rem)] leading-snug font-bold text-white">
                        Sudah siap jadi sang juara di <span class="text-aksara">Kampus Tradisi Juara</span>?
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-tombol-pil :href="route('mahasiswa.pendaftaran.create')" icon="plus">Daftar Lomba</x-tombol-pil>
                        <x-tombol-pil :href="route('lomba.index')" variant="garis-terang">Lihat katalog</x-tombol-pil>
                    </div>
                </div>

                {{-- Aksa menyapa: kalimat dan ekspresi bergantian; disentuh untuk kalimat berikutnya. --}}
                <div x-data="aksaSapa(@js($kalimatAksa))" x-on:mouseenter="tertahan = true" x-on:mouseleave="tertahan = false"
                    x-on:focusin="tertahan = true" x-on:focusout="tertahan = false"
                    class="relative mx-auto w-full max-w-[300px] pt-24 md:w-[230px] lg:w-full lg:max-w-[320px]">
                    <p class="animate-sapa absolute inset-x-0 top-0 z-10 rounded-[18px] rounded-bl-[4px] border-2 border-ink bg-white px-4 py-3 text-sm leading-snug font-semibold text-ink lg:right-auto lg:-left-12 lg:max-w-[280px] lg:text-[16px]"
                        x-text="sekarang.teks">{{ $kalimatAksa[0]['teks'] }}</p>
                    <button type="button" x-on:click="lanjut()" aria-label="Sapa Aksa: tampilkan kalimat berikutnya"
                        class="block w-full rounded-[40px] transition active:scale-[0.98]">
                        <x-aksa menyambut x-ref="svg" ::class="kelas" class="mx-auto w-[62%] md:w-full" aria-hidden="true" />
                    </button>
                </div>
            </div>

            {{-- 2a. @fitur Teks berjalan tenggat terdekat di dasar hero (bar kaca): berjalan terus, bisa dijeda. --}}
            @if ($terdekat->isNotEmpty())
                <div x-data="teksBerjalan" class="mt-10 flex items-center gap-3 rounded-full bg-white/10 py-1.5 pr-1.5 pl-1.5 text-white ring-1 ring-white/20 backdrop-blur-sm lg:mt-12">
                    <span class="inline-flex shrink-0 items-center gap-2 rounded-full bg-aksara px-3 py-2 text-xs font-bold text-ink"><x-icon name="megaphone" class="size-4" /> Tenggat terdekat</span>
                    <div class="teks-berjalan-bingkai min-w-0 flex-1 overflow-hidden motion-reduce:overflow-x-auto" :data-jeda="jeda ? '' : null"
                        role="region" aria-label="Tenggat terdekat">
                        <div class="teks-berjalan" style="--durasi: {{ max(24, $terdekat->count() * 7) }}s">
                            @foreach ([false, true] as $salinan)
                                <ul class="flex shrink-0 items-center @if ($salinan) motion-reduce:hidden @endif" @if ($salinan) aria-hidden="true" @endif>
                                    @foreach ($terdekat as $t)
                                        <li style="--lomba: {{ $t->lomba->bidang->warna }}" class="flex items-center">
                                            <a href="{{ route('lomba.show', $t->lomba) }}" @if ($salinan) tabindex="-1" @endif
                                                class="inline-flex min-h-9 items-center gap-2 px-4 text-sm whitespace-nowrap underline-offset-4 hover:underline">
                                                <span class="size-2.5 rounded-full bg-[color:var(--lomba)] ring-2 ring-white/70" aria-hidden="true"></span>
                                                <span class="font-extrabold text-aksara tabular-nums">{{ $t->mulai->translatedFormat('d M') }}</span>
                                                <span class="font-semibold">{{ $t->nama_tahap }}</span>
                                                <span class="text-white/80">· {{ $t->lomba->nama }}</span>
                                                <span class="font-bold">({{ $kapan($t) }})</span>
                                            </a>
                                            <span class="text-white/40" aria-hidden="true">✦</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" x-on:click="jeda = !jeda" class="grid size-9 shrink-0 place-items-center rounded-full bg-white/15 text-white hover:bg-white/25 motion-reduce:hidden"
                        :aria-label="jeda ? 'Putar teks berjalan' : 'Jeda teks berjalan'" aria-label="Jeda teks berjalan">
                        <svg x-show="!jeda" viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1" /><rect x="14" y="5" width="4" height="14" rx="1" /></svg>
                        <svg x-show="jeda" x-cloak viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z" /></svg>
                    </button>
                </div>
            @endif
        </div>
    </section>

    {{-- 2b. @fitur Timeline 12 bulan: tahapan lomba PENS mulai bulan ini, digeser per bulan. --}}
    <section x-data class="seksi-ungu pt-14 pb-10 lg:pt-20 lg:pb-14" aria-labelledby="judul-timeline">
        <div class="container-lebar">
            <x-judul-seksi id="judul-timeline" penanda="Jangan sampai lewat" judul="Timeline lomba 12 bulan"
                deskripsi="Semua tahapan lomba yang dinaungi AKSARA, dari bulan ini sampai setahun ke depan.">
                <x-slot:aksi>
                    <x-tombol-pil :href="route('kalender')" variant="brand" icon="calendar">Kalender lengkap</x-tombol-pil>
                    <div class="flex gap-2">
                        <button type="button" x-on:click="$refs.deret.scrollBy({ left: -$refs.deret.clientWidth * 0.8, behavior: 'smooth' })" class="grid size-12 place-items-center rounded-full border border-line bg-surface hover:border-brand" aria-label="Bulan sebelumnya"><x-icon name="chevron-left" class="size-5" /></button>
                        <button type="button" x-on:click="$refs.deret.scrollBy({ left: $refs.deret.clientWidth * 0.8, behavior: 'smooth' })" class="grid size-12 place-items-center rounded-full border border-line bg-surface hover:border-brand" aria-label="Bulan berikutnya"><x-icon name="chevron-right" class="size-5" /></button>
                    </div>
                </x-slot:aksi>
            </x-judul-seksi>

            <div class="relative mt-10">
                <ol x-ref="deret" class="-mx-[clamp(1rem,4vw,4rem)] flex snap-x snap-mandatory scroll-px-[clamp(1rem,4vw,4rem)] gap-4 overflow-x-auto px-[clamp(1rem,4vw,4rem)] pb-2 [scrollbar-width:thin]">
                    @foreach ($timeline as ['bulan' => $bulan, 'acara' => $acara])
                        <li @class([
                            'flex w-[82%] shrink-0 snap-start flex-col rounded-[24px] border p-5 sm:w-[calc((100%-1rem)/2)] min-[900px]:w-[calc((100%-2rem)/3)] lg:w-[calc((100%-3rem)/4)]',
                            'border-brand bg-surface ring-2 ring-brand/25' => $loop->first,
                            'border-line bg-surface' => ! $loop->first,
                        ])>
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                <h3 class="text-xl whitespace-nowrap">{{ $bulan->translatedFormat('F') }} <span class="text-muted">{{ $bulan->year }}</span></h3>
                                @if ($loop->first)
                                    <span class="rounded-full bg-primary px-2.5 py-1 text-xs font-bold whitespace-nowrap text-white">Bulan ini</span>
                                @else
                                    <span class="text-xs font-bold whitespace-nowrap text-muted">{{ $acara->count() }} agenda</span>
                                @endif
                            </div>
                            @forelse ($acara->take(4) as $t)
                                <a href="{{ route('lomba.show', $t->lomba) }}" style="--lomba: {{ $t->lomba->bidang->warna }}"
                                    class="flex items-center gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                                    <span class="flex w-12 shrink-0 flex-col items-center rounded-[12px] bg-[color-mix(in_oklab,var(--lomba)_65%,white)] py-1.5 text-ink">
                                        <span class="text-lg leading-none font-extrabold tabular-nums">{{ $t->mulai->format('d') }}</span>
                                        <span class="text-[11px] font-bold">{{ $t->mulai->translatedFormat('M') }}</span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-bold">{{ $t->nama_tahap }}</span>
                                        <span class="block truncate text-xs text-muted">{{ $t->lomba->nama }}</span>
                                    </span>
                                </a>
                            @empty
                                <p class="my-auto flex flex-col items-center gap-2 py-6 text-center text-sm text-muted"><x-icon name="calendar" class="text-lomba size-6" /> Belum ada agenda bulan ini.</p>
                            @endforelse
                            @if ($acara->count() > 4)
                                <a href="{{ route('kalender', ['bulan' => $bulan->format('Y-m')]) }}" class="mt-3 text-sm font-bold text-brand hover:underline">+{{ $acara->count() - 4 }} agenda lainnya</a>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- 3. @fitur Status mahasiswa: empat angka ringkas, detailnya dibuka lewat "Lihat semua status". --}}
    <section x-data="{ detail: false }" class="seksi-teal pt-12 pb-16 lg:pt-16 lg:pb-24" aria-labelledby="judul-status">
        <div class="container-lebar">
            <x-alert />
            @include('mahasiswa._undangan')

            <x-judul-seksi id="judul-status" penanda="Perjalananmu" judul="Status kamu"
                deskripsi="Tim, pendaftaran, hasil verifikasi internal, dan bimbingan dalam satu tempat.">
                <x-slot:aksi>
                    <button type="button" x-on:click="detail = !detail" :aria-expanded="detail.toString()" aria-expanded="false" aria-controls="detail-status"
                        class="inline-flex min-h-12 items-center gap-2 rounded-full bg-primary px-6 font-bold text-white transition hover:bg-primary-hover">
                        <span x-text="detail ? 'Tutup detail' : 'Lihat semua status'">Lihat semua status</span>
                        <span class="inline-flex transition duration-300" :class="detail && 'rotate-180'"><x-icon name="chevron-right" class="size-[18px] rotate-90" /></span>
                    </button>
                </x-slot:aksi>
            </x-judul-seksi>

            @php
                $ringkasan = [
                    ['Tim diikuti', $tim->count(), 'users'],
                    ['Pendaftaran lomba', $pendaftaran->count(), 'clipboard'],
                    ['Lolos verifikasi internal', $lolosInternal->count(), 'check-circle'],
                    ['Bimbingan terjadwal', $bimbingan->count(), 'academic'],
                ];
            @endphp
            <ul class="mt-10 grid grid-cols-2 gap-3 md:grid-cols-4 lg:gap-4">
                @foreach ($ringkasan as [$label, $angka, $ikon])
                    <li>
                        <button type="button" x-on:click="detail = true; $nextTick(() => document.getElementById('detail-status').scrollIntoView({ behavior: 'smooth', block: 'start' }))"
                            class="flex h-full w-full flex-col items-start gap-3 rounded-[24px] border border-line bg-surface p-4 text-left transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-1 hover:border-brand lg:p-5">
                            <span class="text-lomba grid size-11 place-items-center rounded-full bg-[color-mix(in_oklab,var(--lomba)_22%,transparent)]"><x-icon :name="$ikon" class="size-6" /></span>
                            <span class="text-[clamp(2.25rem,1.6rem+2vw,3.25rem)] leading-none font-extrabold tabular-nums">{{ $angka }}</span>
                            <span class="text-sm font-semibold text-muted">{{ $label }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>

            <div id="detail-status" x-show="detail" x-cloak x-transition.opacity.duration.300ms class="mt-6 grid scroll-mt-28 gap-4 md:grid-cols-2">
                {{-- Tim yang diikuti --}}
                <x-card title="Tim yang diikuti">
                    <x-slot:actions><x-button :href="route('mahasiswa.tim.create')" variant="secondary" size="sm" icon="plus">Buat tim</x-button></x-slot:actions>
                    @forelse ($tim as $t)
                        <a href="{{ route('mahasiswa.tim.show', $t) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ $t->nama }}</span>
                                <span class="block text-sm text-muted">{{ $t->ketua_id === $user->id ? 'Ketua' : 'Anggota' }} · {{ $t->anggota_diterima_count }} anggota · Pembimbing: {{ $t->dosenPembimbing?->nama ?? 'belum ada' }}</span>
                            </span>
                            <x-bidang-badge :bidang="$t->bidang" />
                        </a>
                    @empty
                        <x-empty-state icon="users" title="Belum ikut tim" message="Bentuk tim sendiri atau tunggu undangan dari temanmu." />
                    @endforelse
                </x-card>

                {{-- Status pendaftaran --}}
                <x-card title="Status pendaftaran">
                    <x-slot:actions><a href="{{ route('mahasiswa.pendaftaran.index') }}" class="text-sm text-brand hover:underline">Semua</a></x-slot:actions>
                    @forelse ($pendaftaran->take(5) as $p)
                        <a href="{{ route('mahasiswa.pendaftaran.show', $p) }}" class="flex flex-wrap items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ $p->lomba->nama }}</span>
                                <span class="block text-sm text-muted">Tim {{ $p->tim->nama }}</span>
                            </span>
                            <x-status :value="$p->status" />
                        </a>
                    @empty
                        <x-empty-state icon="clipboard" title="Belum ada pendaftaran" message="Buat tim lalu daftarkan ke lomba yang dibuka.">
                            <x-button :href="route('lomba.index')" variant="secondary" size="sm">Lihat lomba</x-button>
                        </x-empty-state>
                    @endforelse
                </x-card>

                {{-- Verifikasi lolos internal --}}
                <x-card title="Verifikasi lolos internal">
                    @if ($menungguVerifikasi->isNotEmpty())
                        <p class="mb-3 flex items-center gap-2 rounded-[12px] bg-info/10 px-3 py-2 text-sm text-info"><x-icon name="clock" class="size-4" /> {{ $menungguVerifikasi->count() }} pendaftaran menunggu verifikasi dosen.</p>
                    @endif
                    @forelse ($lolosInternal as $p)
                        <a href="{{ route('mahasiswa.pendaftaran.show', $p) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ $p->lomba->nama }}</span>
                                <span class="block text-sm text-muted">Tim {{ $p->tim->nama }}@if ($p->diverifikasi_pada) · lolos {{ $p->diverifikasi_pada->translatedFormat('d M Y') }}@endif</span>
                            </span>
                            <x-badge tone="success" icon="check-circle">Lolos</x-badge>
                        </a>
                    @empty
                        <x-empty-state icon="shield" title="Belum ada yang lolos" message="Pendaftaran yang sudah diverifikasi dosen akan tampil di sini." />
                    @endforelse
                </x-card>

                {{-- Bimbingan terjadwal --}}
                <x-card title="Bimbingan terjadwal">
                    <x-slot:actions><a href="{{ route('mahasiswa.bimbingan.index') }}" class="text-sm text-brand hover:underline">Semua</a></x-slot:actions>
                    @forelse ($bimbingan as $b)
                        @include('mahasiswa.bimbingan._item', ['b' => $b])
                    @empty
                        <x-empty-state icon="academic" title="Belum ada jadwal" message="Jadwal bimbingan dibuat oleh dosen pembimbing timmu." />
                    @endforelse
                </x-card>
            </div>
        </div>
    </section>
</x-layouts.app>
