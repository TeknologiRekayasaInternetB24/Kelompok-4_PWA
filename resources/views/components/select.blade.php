@props(['label', 'name', 'options' => [], 'value' => null, 'placeholder' => null, 'required' => false, 'hint' => null, 'bag' => 'default'])
@php
    $id = $attributes->get('id', 'f-'.$name);
    $error = $errors->getBag($bag)->first($name);
    $selected = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value);
@endphp
<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $id }}" class="block text-sm font-medium text-text">
        {{ $label }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif
    </label>
    <select id="{{ $id }}" name="{{ $name }}" @required($required)
        @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->except(['class', 'id'])->class(['field', 'field-error' => $error]) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected($selected === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
    </select>
    @if ($hint && ! $error)
        <p class="text-xs text-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $id }}-error" class="flex items-center gap-1 text-sm text-danger"><x-icon name="warning" class="size-4" />{{ $error }}</p>
    @endif
</div>
