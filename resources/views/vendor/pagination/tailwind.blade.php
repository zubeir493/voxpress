@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-4">
        <div class="flex justify-between flex-1 sm:hidden gap-2">
            @if ($paginator->onFirstPage())
                <span class="px-3.5 py-2 text-[13px] text-ink-subtle/60 bg-surface border border-line rounded-lg cursor-default">
                    &larr; Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3.5 py-2 text-[13px] font-medium text-ink bg-surface border border-line-strong/80 rounded-lg hover:bg-mist transition shadow-card">
                    &larr; Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3.5 py-2 text-[13px] font-medium text-ink bg-surface border border-line-strong/80 rounded-lg hover:bg-mist transition shadow-card">
                    Next &rarr;
                </a>
            @else
                <span class="px-3.5 py-2 text-[13px] text-ink-subtle/60 bg-surface border border-line rounded-lg cursor-default">
                    Next &rarr;
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <p class="text-[13px] text-ink-muted">
                Showing
                <span class="font-medium text-ink tabular-nums">{{ $paginator->firstItem() }}</span>
                to
                <span class="font-medium text-ink tabular-nums">{{ $paginator->lastItem() }}</span>
                of
                <span class="font-medium text-ink tabular-nums">{{ $paginator->total() }}</span>
                results
            </p>

            <span class="inline-flex items-center rounded-lg border border-line bg-surface overflow-hidden shadow-card divide-x divide-line-soft">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="px-3 py-1.5 text-[13px] text-ink-subtle/50 cursor-default">&lsaquo;</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="px-3 py-1.5 text-[13px] text-ink-muted hover:text-forest hover:bg-mist transition">&lsaquo;</a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-3 py-1.5 text-[13px] text-ink-subtle">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="px-3.5 py-1.5 text-[13px] font-medium bg-forest text-white tabular-nums">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3.5 py-1.5 text-[13px] text-ink-muted hover:text-forest hover:bg-mist transition tabular-nums">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="px-3 py-1.5 text-[13px] text-ink-muted hover:text-forest hover:bg-mist transition">&rsaquo;</a>
                @else
                    <span aria-disabled="true" class="px-3 py-1.5 text-[13px] text-ink-subtle/50 cursor-default">&rsaquo;</span>
                @endif
            </span>
        </div>
    </nav>
@endif
