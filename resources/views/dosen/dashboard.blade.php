<x-layouts.app title="Dashboard Dosen">
    {{-- @fitur Beranda Dosen: hero biru gaya landing, lalu ringkasan dan kartu dashboard. --}}
    <x-slot:hero>
        <div class="grid items-center gap-8 md:grid-cols-[1fr_auto]">
            <div class="min-w-0">
                <p class="font-semibold text-white/85">Beranda Dosen</p>
                <h1 class="mt-2 text-[clamp(2.25rem,1.4rem+3vw,4rem)] leading-[1.02] tracking-[-0.03em] text-white">
                    Selamat datang, <span class="stabilo">{{ auth()->user()->namaSapaan() }}</span>
                </h1>
                <p class="mt-4 max-w-[38rem] text-[clamp(1rem,0.95rem+0.3vw,1.1875rem)] leading-relaxed text-white">
                    @if ($drafMenunggu->isNotEmpty() || $pendaftaranMenunggu->isNotEmpty())
                        Ada <span class="font-bold">{{ $drafMenunggu->count() }} draf</span> menunggu review dan <span class="font-bold">{{ $pendaftaranMenunggu->count() }} berkas</span> menunggu verifikasi.
                    @else
                        Semua draf dan berkas sudah ditangani. Ringkasan tim binaan Anda ada di bawah.
                    @endif
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <x-tombol-pil :href="route('dosen.bimbingan.create')" icon="plus">Jadwalkan Bimbingan</x-tombol-pil>
                    <x-tombol-pil :href="route('dosen.draf.index')" variant="garis-terang">Review draf</x-tombol-pil>
                </div>
            </div>
            <x-aksa menyambut class="hidden w-36 shrink-0 md:block lg:w-44 xl:w-52" aria-hidden="true" />
        </div>
    </x-slot:hero>

    <div class="mb-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
        <x-stat label="Tim binaan" :value="$tim->count()" icon="users" :href="route('dosen.tim.index')" />
        <x-stat label="Draf menunggu review" :value="$drafMenunggu->count()" icon="document" :href="route('dosen.draf.index')" />
        <x-stat label="Berkas menunggu verifikasi" :value="$pendaftaranMenunggu->count()" icon="shield" :href="route('dosen.pendaftaran.index', ['status' => 'diajukan'])" />
        <x-stat label="Bimbingan mendatang" :value="$bimbingan->count()" icon="calendar" :href="route('dosen.bimbingan.index')" />
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Draf menunggu review">
            @forelse ($drafMenunggu->take(6) as $d)
                <a href="{{ route('dosen.draf.show', $d) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span class="min-w-0">
                        <span class="block truncate font-semibold">v{{ $d->versi }} · {{ $d->judul }}</span>
                        <span class="block text-xs text-muted">{{ $d->tim->nama }} · {{ $d->created_at->diffForHumans() }}</span>
                    </span>
                    <x-bidang-badge :bidang="$d->tim->bidang" />
                </a>
            @empty
                <x-empty-state icon="check-circle" title="Semua draf sudah direview" />
            @endforelse
        </x-card>

        <x-card title="Verifikasi berkas">
            @forelse ($pendaftaranMenunggu as $p)
                <a href="{{ route('dosen.pendaftaran.show', $p) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span class="min-w-0">
                        <span class="block truncate font-semibold">{{ $p->tim->nama }}</span>
                        <span class="block truncate text-xs text-muted">{{ $p->lomba->nama }}</span>
                    </span>
                    <x-status :value="$p->status" />
                </a>
            @empty
                <x-empty-state icon="shield" title="Tidak ada berkas menunggu" />
            @endforelse
        </x-card>

        <x-card title="Tim binaan">
            @forelse ($tim as $t)
                <a href="{{ route('dosen.tim.show', $t) }}" class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0 hover:text-brand">
                    <span>
                        <span class="block font-semibold">{{ $t->nama }}</span>
                        <span class="block text-xs text-muted">{{ $t->anggota_diterima_count }} anggota · {{ $t->draf_count }} draf</span>
                    </span>
                    <x-bidang-badge :bidang="$t->bidang" />
                </a>
            @empty
                <x-empty-state icon="users" title="Belum ada tim binaan" message="Admin AKSARA akan menetapkan Anda sebagai pembimbing tim." />
            @endforelse
        </x-card>

        <x-card title="Bimbingan mendatang">
            @forelse ($bimbingan as $b)
                <div class="flex items-center justify-between gap-3 border-b border-line/60 py-3 first:pt-0 last:border-0 last:pb-0">
                    <span>
                        <span class="block font-semibold">{{ $b->jadwal->translatedFormat('d M Y · H:i') }}</span>
                        <span class="block text-xs text-muted">{{ $b->tim->nama }} · {{ $b->tipe->label() }}</span>
                    </span>
                    <x-button :href="route('dosen.bimbingan.edit', $b)" variant="ghost" size="sm" icon="pencil">Ubah</x-button>
                </div>
            @empty
                <p class="text-sm text-muted">Belum ada jadwal mendatang.</p>
            @endforelse
        </x-card>
    </div>
</x-layouts.app>
