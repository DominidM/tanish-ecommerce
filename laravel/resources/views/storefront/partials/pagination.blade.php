@if ($paginator->hasPages())
    @php
        $start = max(1, $paginator->currentPage() - 2);
        $end = min($paginator->lastPage(), $paginator->currentPage() + 2);
    @endphp

    <nav class="woocommerce-pagination" aria-label="Paginación">
        <ul class="page-numbers">
            @if ($paginator->onFirstPage())
                <li><span class="page-numbers prev disabled">&larr;</span></li>
            @else
                <li><a class="page-numbers prev" href="{{ $paginator->previousPageUrl() }}">&larr;</a></li>
            @endif

            @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                <li>
                    @if ($page === $paginator->currentPage())
                        <span class="page-numbers current">{{ $page }}</span>
                    @else
                        <a class="page-numbers" href="{{ $url }}">{{ $page }}</a>
                    @endif
                </li>
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a class="page-numbers next" href="{{ $paginator->nextPageUrl() }}">&rarr;</a></li>
            @else
                <li><span class="page-numbers next disabled">&rarr;</span></li>
            @endif
        </ul>
    </nav>
@endif
