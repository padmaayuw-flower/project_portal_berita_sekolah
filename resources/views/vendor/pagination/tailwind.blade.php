@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="bg-surface border border-default rounded-lg p-3 sm:p-4 flex items-center justify-between gap-3">
        <!-- Mobile: Previous/Next only -->
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 text-sm text-muted bg-surface border border-default rounded-md cursor-not-allowed opacity-60" aria-disabled="true">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-2 text-sm text-body hover:text-primary bg-surface border border-default rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500" rel="prev">Previous</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-2 text-sm text-body hover:text-primary bg-surface border border-default rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500" rel="next">Next</a>
            @else
                <span class="px-3 py-2 text-sm text-muted bg-surface border border-default rounded-md cursor-not-allowed opacity-60" aria-disabled="true">Next</span>
            @endif
        </div>

        <!-- Desktop: Showing summary + page list -->
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-muted">
                    Showing
                    <span class="font-medium text-body">{{ $paginator->firstItem() }}</span>
                    to
                    <span class="font-medium text-body">{{ $paginator->lastItem() }}</span>
                    of
                    <span class="font-medium text-body">{{ $paginator->total() }}</span>
                    results
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex rounded-md overflow-hidden">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span class="inline-flex items-center px-3 py-2 text-sm text-muted bg-surface border border-default rounded-l-md cursor-not-allowed opacity-60" aria-disabled="true" aria-label="Previous">
                            ‹
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-3 py-2 text-sm text-body hover:text-primary bg-surface border border-default rounded-l-md focus:outline-none focus:ring-2 focus:ring-primary-500" aria-label="Previous">
                            ‹
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- Ellipsis Separator --}}
                        @if (is_string($element))
                            <span class="inline-flex items-center px-3 py-2 text-sm text-muted bg-surface border-t border-b border-default">{{ $element }}</span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="inline-flex items-center px-3 py-2 text-sm bg-primary-600 text-white border-y border-primary-600" aria-current="page">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex items-center px-3 py-2 text-sm text-body hover:text-primary bg-surface border-t border-b border-default focus:outline-none focus:ring-2 focus:ring-primary-500" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-3 py-2 text-sm text-body hover:text-primary bg-surface border border-default rounded-r-md focus:outline-none focus:ring-2 focus:ring-primary-500" aria-label="Next">
                            ›
                        </a>
                    @else
                        <span class="inline-flex items-center px-3 py-2 text-sm text-muted bg-surface border border-default rounded-r-md cursor-not-allowed opacity-60" aria-disabled="true" aria-label="Next">
                            ›
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif

