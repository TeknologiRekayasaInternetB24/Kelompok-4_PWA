{{--
    Satu ruas pita "jalur" beranda yang meregang mengisi induknya (induk harus `relative`).
    `titik` dan `titikHp` berisi pasangan [x, y] dalam persen (0 sampai 100) untuk desktop (lg) dan HP.
    `bulat` memberi ujung membulat, hanya untuk awal dan akhir jalur; sambungan antar-ruas memakai ujung rata.
    Garis memakai vector-effect non-scaling-stroke sehingga tebalnya tetap walau tinggi ruas berbeda.
    SVG dilebihkan 1px di atas dan bawah agar ruas yang bertumpuk saling menimpa tanpa garis sambungan.
--}}
@props(['titik' => [], 'titikHp' => [], 'bulat' => false])
@php
    /**
     * Kurva mulus melalui titik-titik dengan garis singgung vertikal di tiap titik,
     * sehingga ruas yang bertumpuk tersambung tanpa patahan.
     *
     * @param  array<int, array{0: int|float, 1: int|float}>  $titik
     */
    $jalur = function (array $titik): string {
        $d = 'M'.$titik[0][0].' '.$titik[0][1];
        for ($i = 1; $i < count($titik); $i++) {
            [$x0, $y0] = $titik[$i - 1];
            [$x, $y] = $titik[$i];
            $tengah = ($y0 + $y) / 2;
            $d .= " C{$x0} {$tengah} {$x} {$tengah} {$x} {$y}";
        }

        return $d;
    };
@endphp
<svg {{ $attributes->class(['pointer-events-none absolute inset-x-0 -top-px -z-10 h-[calc(100%+2px)] w-full overflow-visible']) }} viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
    @foreach ([['desktop', $titik, 'hidden lg:inline', 132, 104], ['hp', $titikHp, 'lg:hidden', 52, 38]] as [$kunci, $daftar, $tampil, $tebal, $tebalDalam])
        @if (count($daftar) > 1)
            <g class="{{ $tampil }}" fill="none" stroke-linecap="{{ $bulat ? 'round' : 'butt' }}" stroke-linejoin="round">
                <path d="{{ $jalur($daftar) }}" style="stroke: var(--jalur-luar)" stroke-width="{{ $tebal }}" vector-effect="non-scaling-stroke" />
                <path d="{{ $jalur($daftar) }}" style="stroke: var(--jalur-dalam)" stroke-width="{{ $tebalDalam }}" vector-effect="non-scaling-stroke" />
                <path d="{{ $jalur($daftar) }}" style="stroke: var(--jalur-garis)" stroke-opacity=".85" stroke-width="3" stroke-dasharray="14 18" vector-effect="non-scaling-stroke" />
            </g>
        @endif
    @endforeach
</svg>
