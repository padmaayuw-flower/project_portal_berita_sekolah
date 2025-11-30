@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="bg-surface border border-default rounded-lg p-3 flex items-center justify-between">
        <div class="flex justify-between flex-1">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 text-sm text-muted bg-surface border border-default rounded-md cursor-not-allowed opacity-60" aria-disabled="true">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-2 text-sm text-body hover:text-primary bg-surface border border-default rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500" rel="prev">Previous</a>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-2 text-sm text-body hover:text-primary bg-surface border border-default rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500" rel="next">Next</a>
            @else
                <span class="px-3 py-2 text-sm text-muted bg-surface border border-default rounded-md cursor-not-allowed opacity-60" aria-disabled="true">Next</span>
            @endif
        </div>
    </nav>
@endif

