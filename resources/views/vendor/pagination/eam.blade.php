@if ($paginator->hasPages())
    <nav class="pagination-eam" aria-label="Pagination">

        @if ($paginator->onFirstPage())
            <span class="disabled">&laquo;</span>
            <span class="disabled">&lsaquo;</span>
        @else
            <a href="{{ $paginator->url(1) }}" aria-label="Halaman pertama">&laquo;</a>
            <a href="{{ $paginator->previousPageUrl() }}" aria-label="Sebelumnya">&lsaquo;</a>
        @endif

        @foreach ($elements ?? [] as $element)
            @if (is_string($element))
                <span class="dots">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" aria-label="Berikutnya">&rsaquo;</a>

            @if (method_exists($paginator, 'lastPage'))
                <a href="{{ $paginator->url($paginator->lastPage()) }}" aria-label="Halaman terakhir">&raquo;</a>
            @endif
        @else
            <span class="disabled">&rsaquo;</span>
            <span class="disabled">&raquo;</span>
        @endif

    </nav>
@endif