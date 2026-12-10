@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false, 'bag' => 'default'])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $key = str_replace(['[', ']'], ['.', ''], $name);
    $error = $errors->getBag($bag)->first($key);
@endphp
<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $id }}" class="block text-sm font-medium text-text">
        {{ $label }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif
    </label>
    @if ($type === 'password')
        {{-- Password bisa ditampilkan. data-sandi dibaca Alpine.data('aksaJaga') di halaman akun. --}}
        <div x-data="{ lihat: false }" class="relative">
            <input id="{{ $id }}" name="{{ $name }}" type="password" :type="lihat ? 'text' : 'password'" data-sandi x-ref="sandi"
                @required($required)
                @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
                {{ $attributes->except(['class', 'id'])->class(['field pr-12', 'field-error' => $error]) }}>
            <button type="button" x-on:click="lihat = ! lihat; $nextTick(() => { $refs.sandi.focus(); $refs.sandi.dispatchEvent(new CustomEvent('sandi-ganti', { bubbles: true })) })" :aria-pressed="lihat.toString()" aria-pressed="false"
                aria-label="Tampilkan password" :aria-label="lihat ? 'Sembunyikan password' : 'Tampilkan password'"
                class="absolute inset-y-0 right-0 grid w-12 place-items-center rounded-r-[14px] text-muted transition hover:text-text">
                <x-icon name="eye" class="size-5" x-show="! lihat" />
                <x-icon name="eye-slash" class="size-5" x-show="lihat" x-cloak />
            </button>
        </div>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
            @if ($type !== 'file') value="{{ old($key, $value) }}" @endif
            @required($required)
            @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            {{ $attributes->except(['class', 'id'])->class(['field', 'field-error' => $error]) }}>
    @endif
    @if ($hint && ! $error)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $error }}</p>
    @endif
</div>
