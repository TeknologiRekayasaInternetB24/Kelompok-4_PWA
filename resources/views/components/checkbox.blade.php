@props(['label', 'name', 'checked' => false, 'hint' => null])
<label class="flex min-h-11 cursor-pointer items-start gap-3 py-1">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))
        {{ $attributes->merge(['class' => 'mt-0.5 size-5 rounded border-line bg-base text-brand focus:ring-brand']) }}>
    <span>
        <span class="block text-sm font-medium">{{ $label }}</span>
        @if ($hint)<span class="block text-xs text-muted">{{ $hint }}</span>@endif
    </span>
</label>
