@if ($paginator->hasPages())
    <nav class="pagination">
        @if ($paginator->onFirstPage())
            <span class="disabled"><span><i class="fa-solid fa-chevron-left" style="font-size:.7rem;"></i></span></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"><i class="fa-solid fa-chevron-left" style="font-size:.7rem;"></i></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span><span>…</span></span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="active"><span>{{ $page }}</span></span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"><i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i></a>
        @else
            <span class="disabled"><span><i class="fa-solid fa-chevron-right" style="font-size:.7rem;"></i></span></span>
        @endif
    </nav>
@endif
