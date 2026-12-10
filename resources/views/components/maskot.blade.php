{{--
    Maskot AKSARA per bidang lomba (config aksara.maskot), PNG transparan.
    Slug yang tidak dikenal memakai Aksa. Untuk Aksa besar beranimasi pakai <x-aksa>.
    Lebar dan tinggi asli dibaca dari berkas agar ruang gambar dipesan sebelum gambar dimuat (tidak menggeser tata letak).
--}}
@props(['slug' => 'aksa'])
@php
    $maskot = config("aksara.maskot.{$slug}") ?? config('aksara.maskot.aksa');
    [$lebar, $tinggi] = @getimagesize(public_path('images/maskot/'.$maskot['gambar'])) ?: [160, 160];
@endphp
<img src="{{ asset('images/maskot/'.$maskot['gambar']) }}" width="{{ $lebar }}" height="{{ $tinggi }}" {{ $attributes->merge(['alt' => $maskot['nama'].', '.strtolower($maskot['peran']), 'loading' => 'lazy', 'decoding' => 'async'])->class(['h-auto']) }}>
