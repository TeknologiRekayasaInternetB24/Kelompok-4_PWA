{{--
    Aksa (maskot induk AKSARA) versi vektor, digambar ulang dari asset/Aksa v2 imut.
    `menyambut` menganimasikan sayap melambai, mata berkedip, dan lampu ide berpendar.
--}}
@props(['menyambut' => false])
<svg viewBox="80 50 440 600" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-labelledby="aksa-judul"
    {{ $attributes->class(['aksa', 'aksa-menyambut' => $menyambut]) }}>
    <title id="aksa-judul">Aksa, burung hantu maskot AKSARA PENS, melambaikan sayap menyambut Anda</title>

    {{-- Bayangan --}}
    <ellipse cx="300" cy="632" rx="150" ry="11" fill="#000" opacity=".28" />

    {{-- Lampu ide --}}
    <g class="aksa-lampu">
        <g stroke="#FFFB00" stroke-width="7" stroke-linecap="round">
            <path d="M300 72v14" />
            <path d="m248 90 10 12" />
            <path d="m352 90-10 12" />
            <path d="m228 136 14 2" />
            <path d="m372 136-14 2" />
        </g>
        <rect x="280" y="176" width="40" height="22" rx="7" fill="#C9CEFB" />
        <circle cx="300" cy="143" r="40" fill="#FFFB00" />
        <path d="m283 153 8-15 9 13 9-13 8 15" stroke="#010C2B" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
    </g>

    {{-- Telinga --}}
    <path d="M156 214c0-10 9-15 17-11l84 42-101 62v-93Z" fill="#536DFE" stroke="#536DFE" stroke-width="10" stroke-linejoin="round" />
    <path d="M444 214c0-10-9-15-17-11l-84 42 101 62v-93Z" fill="#536DFE" stroke="#536DFE" stroke-width="10" stroke-linejoin="round" />
    <path d="m182 236 36 16-36 20v-36Z" fill="#1709E2" />
    <path d="m418 236-36 16 36 20v-36Z" fill="#1709E2" />

    {{-- Badan --}}
    <circle cx="300" cy="421" r="188" fill="#536DFE" />
    <ellipse cx="300" cy="500" rx="120" ry="117" fill="#E3E7FF" />
    <g stroke="#C5CCF8" stroke-width="5" stroke-linecap="round" fill="none">
        <path d="M234 483c16 14 32 14 48 0s32-14 48 0 32 14 48 0" transform="translate(-15 0)" />
        <path d="M258 524c15 13 30 13 45 0s30-13 45 0" />
    </g>

    {{-- Pipi --}}
    <ellipse cx="157" cy="446" rx="21" ry="12" fill="#CF7DFF" opacity=".85" />
    <ellipse cx="443" cy="446" rx="21" ry="12" fill="#CF7DFF" opacity=".85" />

    {{-- Mata --}}
    <circle cx="226" cy="385" r="60" fill="#fff" />
    <circle cx="374" cy="385" r="60" fill="#fff" />
    <g class="aksa-mata aksa-pupil">
        <circle cx="236" cy="381" r="37" fill="#010C2B" />
        <circle cx="384" cy="381" r="37" fill="#010C2B" />
        <circle cx="248" cy="366" r="14" fill="#fff" />
        <circle cx="396" cy="366" r="14" fill="#fff" />
        <circle cx="226" cy="395" r="6" fill="#fff" />
        <circle cx="374" cy="395" r="6" fill="#fff" />
    </g>

    {{--
        Ekspresi tambahan, tersembunyi secara bawaan. Kelas aksa-senang / aksa-kedip pada <svg> menutup mata
        terbuka dengan warna badan lalu menggambar mata melengkung. Dipakai Alpine.data('aksaSapa').
    --}}
    <g class="aksa-ekspresi aksa-mata-senang">
        <circle cx="226" cy="385" r="63" fill="#536DFE" />
        <circle cx="374" cy="385" r="63" fill="#536DFE" />
        <path d="M188 402c18-36 58-36 76 0" stroke="#010C2B" stroke-width="12" stroke-linecap="round" />
        <path d="M336 402c18-36 58-36 76 0" stroke="#010C2B" stroke-width="12" stroke-linecap="round" />
    </g>
    <g class="aksa-ekspresi aksa-mata-kedip">
        <circle cx="374" cy="385" r="63" fill="#536DFE" />
        <path d="M336 392c24 18 52 18 76 0" stroke="#010C2B" stroke-width="12" stroke-linecap="round" />
    </g>

    {{-- Alis terangkat --}}
    <g class="aksa-alis">
        <path d="M180 316c22-14 46-17 68-7" stroke="#010C2B" stroke-width="9" stroke-linecap="round" />
        <path d="M352 300c22-12 46-11 66 3" stroke="#010C2B" stroke-width="9" stroke-linecap="round" />
    </g>

    {{-- Paruh --}}
    <path d="M286 412c9-6 19-6 28 0-3 13-8 24-14 34-6-10-11-21-14-34Z" fill="#FFFB00" />

    {{-- Sayap kiri (pembungkus aksa-tangan-* digerakkan CSS saat Aksa menutup mata di halaman akun) --}}
    <g class="aksa-tangan-kiri">
        <g transform="rotate(18 130 505)">
            <ellipse cx="130" cy="505" rx="38" ry="63" fill="#1709E2" />
            <path d="M123 476v31h16" stroke="#2DDBB2" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="123" cy="474" r="5" fill="#2DDBB2" />
        </g>
    </g>

    {{-- Kaki --}}
    <ellipse cx="250" cy="612" rx="30" ry="13" fill="#FFFB00" />
    <ellipse cx="350" cy="612" rx="30" ry="13" fill="#FFFB00" />

    {{-- Sayap kanan (melambai) --}}
    <g class="aksa-tangan-kanan">
        <g class="aksa-sayap">
            <ellipse cx="408" cy="518" rx="38" ry="62" fill="#1709E2" transform="rotate(-38 408 518)" />
        </g>
    </g>
</svg>
