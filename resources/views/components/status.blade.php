{{-- Badge dari enum status (trait HasBadge). --}}
@props(['value'])
<x-badge :tone="$value->tone()" {{ $attributes }}>{{ $value->label() }}</x-badge>
