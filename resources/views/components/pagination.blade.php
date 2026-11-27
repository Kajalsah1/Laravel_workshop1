@props(['paginator'])
@if($paginator->hasPages())
    <p>
        @unless($paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}">&laquo; Previous</a>
        @endunless
        Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Next &raquo;</a>
        @endif
    </p>
@endif
