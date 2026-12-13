{{-- @fitur Foto profil: foto pengguna bila ada dan diizinkan Pengaturan, selain itu inisial nama. --}}
@props(['user', 'size' => 'size-10'])
@php $url = $user->urlFoto(); @endphp
@if ($url)
    <img src="{{ $url }}" alt="" loading="lazy" decoding="async"
        {{ $attributes->class([$size, 'shrink-0 rounded-full object-cover ring-2 ring-surface']) }}>
@else
    <span aria-hidden="true" {{ $attributes->class([$size, 'grid shrink-0 place-items-center rounded-full bg-aksara font-extrabold text-ink']) }}>{{ $user->inisial() }}</span>
@endif
