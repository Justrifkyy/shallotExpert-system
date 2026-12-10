@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="pagination-bar" role="navigation" aria-label="Navigasi Halaman">
        @if ($paginator->onFirstPage())
            <span class="page-box disabled" aria-disabled="true">&lt;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-box" rel="prev" aria-label="Halaman sebelumnya">&lt;</a>
        @endif

        @for ($page = 1; $page <= $paginator->lastPage(); $page++)
            @if ($page === $paginator->currentPage())
                <span class="page-box active" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" class="page-box">{{ $page }}</a>
            @endif
        @endfor

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-box" rel="next" aria-label="Halaman berikutnya">&gt;</a>
        @else
            <span class="page-box disabled" aria-disabled="true">&gt;</span>
        @endif
    </nav>
@endif
