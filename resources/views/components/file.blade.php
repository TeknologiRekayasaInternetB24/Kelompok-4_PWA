@props(['label', 'name', 'accept' => null, 'hint' => null, 'required' => false, 'bag' => 'default'])
@php
    $id = $attributes->get('id', 'f-'.$name);
    $error = $errors->getBag($bag)->first($name);
@endphp
<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }} x-data="{ nama: '' }">
    <span class="block text-sm font-medium text-text">
        {{ $label }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif
    </span>
    <label for="{{ $id }}" @class([
        'flex min-h-11 cursor-pointer items-center gap-3 rounded-[10px] border border-dashed px-3 py-2.5 text-sm transition hover:border-brand',
        'border-danger' => $error,
        'border-line' => ! $error,
    ])>
        <x-icon name="upload" class="size-5 shrink-0 text-brand" />
        <span class="truncate text-muted" x-text="nama || 'Pilih berkas...'">Pilih berkas...</span>
    </label>
    <input id="{{ $id }}" name="{{ $name }}" type="file" class="sr-only" @if ($accept) accept="{{ $accept }}" @endif
        @required($required) x-on:change="nama = $event.target.files[0]?.name ?? ''"
        @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except(['class', 'id']) }}>
    @if ($hint && ! $error)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $error }}</p>
    @endif
</div>
