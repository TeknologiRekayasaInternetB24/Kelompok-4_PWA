{{--
    @fitur Galeri Panggung Juara: mozaik foto dan video pemenang, disaring per bidang, dibuka layar penuh dengan
    deret gambar kecil di bawahnya. Logika dan gerak di resources/js/galeri-juara.js (paket motion).
    Prestasi tanpa foto memakai maskot bidangnya.
--}}
@props(['prestasi'])
@php
    /** Tiap lima kartu mengisi dua baris penuh (satu besar, empat kecil); sisanya dilebarkan agar mozaik tidak berlubang. */
    $bentuk = function (int $i, int $total): string {
        $grup = intdiv($i, 5);
        $posisi = $i % 5;
        $sisa = $total % 5;

        if ($grup === intdiv($total, 5)) {
            return [1 => ['penuh'], 2 => ['besar', 'besar'], 3 => ['besar', 'tinggi', 'tinggi'], 4 => ['besar', 'kecil', 'kecil', 'lebar']][$sisa][$posisi];
        }

        return $posisi === ($grup % 2 === 0 ? 0 : 2) ? 'besar' : 'kecil';
    };

    $perBidang = $prestasi->groupBy(fn ($p) => $p->bidang->slug);
    $items = $prestasi->values()->map(function ($p, $i) use ($bentuk, $perBidang, $prestasi) {
        $slug = $p->bidang->slug;
        $sebidang = $perBidang[$slug]->values();

        return [
            'id' => $p->id,
            'bidang' => $slug,
            'namaBidang' => $p->bidang->nama,
            'warna' => $p->bidang->warna,
            'peringkat' => $p->peringkat,
            'lomba' => $p->namaLomba(),
            'rincian' => collect([$p->judul_karya, $p->tim?->nama, $p->tahun])->filter()->join(', '),
            'tipe' => $p->media_path ? ($p->isVideo() ? 'video' : 'foto') : 'maskot',
            'url' => $p->urlMedia() ?? asset('images/maskot/'.(config("aksara.maskot.{$slug}.gambar") ?? config('aksara.maskot.aksa.gambar'))),
            'bentuk' => ['semua' => $bentuk($i, $prestasi->count()), $slug => $bentuk($sebidang->search(fn ($s) => $s->is($p)), $sebidang->count())],
        ];
    });
@endphp
<div x-data="galeriJuara(@js($items))" {{ $attributes }}>
    @if ($perBidang->count() > 1)
        <div role="group" aria-label="Pilih bidang lomba" class="mb-5 flex flex-wrap gap-2">
            @foreach (['semua' => 'Semua bidang', ...$perBidang->map(fn ($daftar) => $daftar->first()->bidang->nama)] as $kunci => $label)
                <button type="button" x-on:click="saring(@js($kunci))" aria-pressed="{{ $kunci === 'semua' ? 'true' : 'false' }}" x-bind:aria-pressed="(filter === @js($kunci)).toString()"
                    class="min-h-11 rounded-full border border-line bg-surface px-4 text-sm font-bold transition hover:border-brand aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-white">{{ $label }}</button>
            @endforeach
        </div>
    @endif

    <ul x-ref="mozaik" class="grid grid-flow-dense auto-rows-[clamp(150px,20vw,250px)] grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
        @foreach ($items as $i => $item)
            <li x-show="cocok(@js($item['bidang']))" style="--lomba: {{ $item['warna'] }}"
                data-bentuk="{{ $item['bentuk']['semua'] }}" x-bind:data-bentuk="items[{{ $i }}].bentuk[filter] ?? 'kecil'"
                class="relative data-[bentuk=besar]:col-span-2 data-[bentuk=besar]:row-span-2 data-[bentuk=lebar]:col-span-2 data-[bentuk=penuh]:col-span-2 data-[bentuk=penuh]:row-span-2 lg:data-[bentuk=penuh]:col-span-4 lg:data-[bentuk=tinggi]:row-span-2">
                <button type="button" x-on:click="buka({{ $item['id'] }}, $el)"
                    @if ($item['tipe'] === 'video') x-on:pointerenter="putar($el)" x-on:pointerleave="jeda($el)" x-on:focus="putar($el)" x-on:blur="jeda($el)" @endif
                    class="group absolute inset-0 overflow-hidden rounded-[24px] bg-[color-mix(in_oklab,var(--lomba)_45%,white)] text-left">
                    @if ($item['tipe'] === 'video')
                        <video x-bind:src="dekat ? @js($item['url'].'#t=0.1') : null" muted loop playsinline preload="metadata" width="640" height="480" aria-hidden="true"
                            class="size-full object-cover transition duration-500 ease-[var(--ease-lembut)] group-hover:scale-105"></video>
                    @elseif ($item['tipe'] === 'foto')
                        <img src="{{ $item['url'] }}" alt="" width="640" height="480" loading="lazy" decoding="async"
                            class="size-full object-cover transition duration-500 ease-[var(--ease-lembut)] group-hover:scale-105">
                    @else
                        <img src="{{ $item['url'] }}" alt="" width="160" height="160" loading="lazy" decoding="async"
                            class="mx-auto h-[62%] w-auto object-contain pt-4 transition duration-500 ease-[var(--ease-lembut)] group-hover:-translate-y-1">
                    @endif
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink via-ink/85 to-transparent p-3 pt-10 text-white sm:p-4 sm:pt-12">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-aksara px-2.5 py-0.5 text-xs font-extrabold text-ink"><x-icon name="trophy" class="size-3.5" /> {{ $item['peringkat'] }}</span>
                        <span class="mt-1.5 line-clamp-2 block text-sm leading-snug font-bold sm:text-[16px]">{{ $item['lomba'] }}</span>
                    </span>
                    @if ($item['tipe'] === 'video')
                        <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-ink px-2.5 py-1 text-xs font-bold text-white"><x-icon name="video" class="size-3.5" /> Video</span>
                    @endif
                </button>
            </li>
        @endforeach
    </ul>

    <div x-show="aktif !== null" x-cloak x-trap.inert.noscroll="aktif !== null" x-transition.opacity
        x-on:keydown.escape.window="tutup()" x-on:keydown.arrow-right="geser(1)" x-on:keydown.arrow-left="geser(-1)"
        role="dialog" aria-modal="true" aria-label="Galeri juara" class="fixed inset-0 z-50 flex flex-col gap-4 bg-ink p-4 text-white sm:p-6 [&_:focus-visible]:outline-white">
        <div class="flex items-center justify-between gap-4">
            <p class="text-sm font-bold tabular-nums" x-text="`${posisi + 1} dari ${terlihat.length}`"></p>
            <button type="button" x-on:click="tutup()" aria-label="Tutup galeri" class="grid size-11 place-items-center rounded-full bg-white/15 transition hover:bg-white/30"><x-icon name="x" class="size-5" /></button>
        </div>

        <div class="flex min-h-0 flex-1 items-center justify-center gap-3">
            <button type="button" x-show="terlihat.length > 1" x-on:click="geser(-1)" aria-label="Juara sebelumnya" class="hidden size-12 shrink-0 place-items-center rounded-full bg-white/15 transition hover:bg-white/30 sm:grid"><x-icon name="chevron-left" class="size-5" /></button>
            <div x-ref="panggung" class="grid h-full w-full max-w-5xl place-items-center overflow-hidden rounded-[24px] bg-white/5">
                <template x-if="item?.tipe === 'video'">
                    <video :src="item.url" :aria-label="`Video ${item.peringkat}, ${item.lomba}`" controls playsinline class="size-full min-h-0 object-contain"></video>
                </template>
                <template x-if="item && item.tipe !== 'video'">
                    <img :src="item.url" :alt="item.tipe === 'foto' ? `Foto ${item.peringkat}, ${item.lomba}` : ''" width="1280" height="960" class="size-full min-h-0 object-contain">
                </template>
            </div>
            <button type="button" x-show="terlihat.length > 1" x-on:click="geser(1)" aria-label="Juara berikutnya" class="hidden size-12 shrink-0 place-items-center rounded-full bg-white/15 transition hover:bg-white/30 sm:grid"><x-icon name="chevron-right" class="size-5" /></button>
        </div>

        <div aria-live="polite" class="mx-auto w-full max-w-3xl text-center">
            <p class="font-bold text-aksara" x-text="item && `${item.peringkat}, ${item.namaBidang}`"></p>
            <p class="text-lg leading-snug font-extrabold sm:text-xl" x-text="item?.lomba"></p>
            <p class="text-sm text-white/85" x-text="item?.rincian"></p>
        </div>

        <ul x-show="terlihat.length > 1" class="mx-auto flex max-w-full gap-2 overflow-x-auto px-3 pt-4 pb-2">
            <template x-for="(t, i) in terlihat" :key="t.id">
                <li class="shrink-0">
                    <button type="button" x-on:click="pindah(t.id)" :aria-label="`${t.peringkat}, ${t.lomba}`" :aria-current="aktif === t.id ? 'true' : null"
                        :style="`background-color: color-mix(in oklab, ${t.warna} 45%, white)`" :class="aktif === t.id ? '-translate-y-2 scale-110 ring-3 ring-aksara' : (i % 2 ? 'rotate-6' : '-rotate-6')"
                        class="block size-12 overflow-hidden rounded-[12px] transition duration-300 ease-[var(--ease-lembut)] hover:-translate-y-1 hover:rotate-0">
                        <template x-if="t.tipe === 'video'"><span class="grid size-full place-items-center bg-primary text-white"><x-icon name="video" class="size-5" /></span></template>
                        <template x-if="t.tipe !== 'video'"><img :src="t.url" alt="" width="48" height="48" loading="lazy" class="size-full" :class="t.tipe === 'foto' ? 'object-cover' : 'object-contain p-1'"></template>
                    </button>
                </li>
            </template>
        </ul>
    </div>
</div>
