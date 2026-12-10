@props(['title' => null, 'padding' => true])
<section {{ $attributes->merge(['class' => 'rounded-[16px] border border-line bg-surface']) }}>
    @if ($title || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3 sm:px-5">
            <h2 class="text-[17px] font-bold">{{ $title }}</h2>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif
    <div @class(['p-4 sm:p-5' => $padding])>
        {{ $slot }}
    </div>
</section>
