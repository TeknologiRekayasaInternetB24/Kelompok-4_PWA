{{--
    Aksa (maskot induk AKSARA), versi 3D: model public/models/Aksa_2D.glb digambar Three.js oleh
    resources/js/aksa-3d.js pada elemen ini. Kontrak dengan halaman pemanggil sama seperti versi SVG:
    - `menyambut`          : Aksa melambai sekali saat halaman dibuka.
    - `statis`             : bila true, hanya satu bingkai gambar tanpa animasi.
    - atribut x-ref, ::class, class, aria-hidden diteruskan ke elemen akar lewat $attributes,
      jadi Alpine.data('aksa' | 'aksaSapa' | 'aksaJaga') bekerja tanpa diubah.
    - kelas aksa-* yang dipasang Alpine atau pemanggil diterjemahkan menjadi klip animasi (lihat aksa-3d.js).
--}}
@props(['menyambut' => false, 'statis' => false])
@php
    $berkas = public_path('models/Aksa_2D.glb');
    $glb = asset('models/Aksa_2D.glb').(file_exists($berkas) ? '?v='.filemtime($berkas) : '');
@endphp
<div {{ $attributes->class(['aksa', 'aspect-[400/450]', 'shrink-0', 'aksa-menyambut' => $menyambut])->merge([
    'data-aksa-3d' => true,
    'data-glb' => $glb,
    'data-statis' => $statis,
    'role' => 'img',
    'aria-label' => 'Aksa, burung hantu maskot AKSARA PENS',
]) }}></div>
