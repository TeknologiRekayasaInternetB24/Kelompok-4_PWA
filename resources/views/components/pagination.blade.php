@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="grid size-10 place-items-center rounded-[10px] text-muted/50" aria-disabled="true"><x-icon name="chevron-left" class="size-4" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid size-10 place-items-center rounded-[10px] border border-line hover:border-brand" aria-label="Sebelumnya"><x-icon name="chevron-left" class="size-4" /></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="hidden px-2 text-muted sm:inline">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="hidden size-10 place-items-center rounded-[10px] bg-primary font-bold text-white sm:grid">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="hidden size-10 place-items-center rounded-[10px] border border-line hover:border-brand sm:grid">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid size-10 place-items-center rounded-[10px] border border-line hover:border-brand" aria-label="Berikutnya"><x-icon name="chevron-right" class="size-4" /></a>
            @else
                <span class="grid size-10 place-items-center rounded-[10px] text-muted/50" aria-disabled="true"><x-icon name="chevron-right" class="size-4" /></span>
            @endif
        </div>
    </nav>
@endif
