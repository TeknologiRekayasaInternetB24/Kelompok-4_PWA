{{--
    Maskot AKSARA per bidang lomba (config aksara.maskot).
    - Slug `aksa` atau tidak dikenal memakai komponen Aksa 3D (<x-aksa>).
    - Bidang yang sudah memiliki berkas `model` di public/models/ dirender sebagai maskot 3D interaktif
      oleh resources/js/maskot-3d.js (satu WebGLRenderer bersama).
    - Bidang lain tetap memakai PNG transparan di public/images/maskot/.
--}}
@props(['slug' => 'aksa'])
@php
    $maskot = config("aksara.maskot.{$slug}");
    $adalahAksa = $slug === 'aksa' || ! $maskot;
    $model = ! $adalahAksa ? ($maskot['model'] ?? null) : null;
    $berkasModel = $model ? public_path('models/'.$model) : null;
    $pakai3d = $berkasModel && file_exists($berkasModel);
@endphp
@if ($adalahAksa)
    @php
        $dekoratif = $attributes->get('alt') === '';
        $atribut = $attributes->except(['alt', 'loading', 'decoding']);
        if ($dekoratif && ! $atribut->has('aria-hidden')) {
            $atribut = $atribut->merge(['aria-hidden' => 'true']);
        }
    @endphp
    <x-aksa :attributes="$atribut" />
@elseif ($pakai3d)
    @php
        $dekoratif = $attributes->get('alt') === '';
        $altLabel = $attributes->get('alt') ?? ($maskot['nama'].', '.strtolower($maskot['peran']));
        $glb = asset('models/'.$model).'?v='.filemtime($berkasModel);
        $aspek = match ($maskot['aspek'] ?? null) {
            'aspect-[4/5]' => 'aspect-[4/5]',
            'aspect-[10/9]' => 'aspect-[10/9]',
            default => 'aspect-square',
        };
        $atribut = $attributes->except(['alt', 'loading', 'decoding'])->class(['maskot-3d', $aspek, 'shrink-0']);
        $bawaan = [
            'data-maskot-3d' => true,
            'data-maskot' => $slug,
            'data-glb' => $glb,
        ];
        if ($dekoratif) {
            $bawaan['aria-hidden'] = 'true';
        } else {
            $bawaan['role'] = 'img';
            $bawaan['aria-label'] = $altLabel;
        }
    @endphp
    <div {{ $atribut->merge($bawaan) }}></div>
@else
    @php
        [$lebar, $tinggi] = @getimagesize(public_path('images/maskot/'.$maskot['gambar'])) ?: [160, 160];
    @endphp
    <img src="{{ asset('images/maskot/'.$maskot['gambar']) }}" width="{{ $lebar }}" height="{{ $tinggi }}" {{ $attributes->merge(['alt' => $maskot['nama'].', '.strtolower($maskot['peran']), 'loading' => 'lazy', 'decoding' => 'async'])->class(['h-auto']) }}>
@endif
