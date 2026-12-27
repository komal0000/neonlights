@if ($paginator->hasPages())
    <nav class="pages" aria-label="Pages">
        @if (! $paginator->onFirstPage())<a class="button quiet" rel="prev" href="{{ $paginator->previousPageUrl() }}">Previous</a>@endif
        <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())<a class="button quiet" rel="next" href="{{ $paginator->nextPageUrl() }}">Next</a>@endif
    </nav>
@endif
