@if ($paginator->hasPages())
    <nav class="rz-pager" role="navigation" aria-label="Paginación">
        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span class="rz-pager__nav is-disabled" aria-disabled="true">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="rz-pager__nav" rel="prev" aria-label="Anterior">‹</a>
        @endif

        {{-- Números de página (solo en paginación completa) --}}
        @foreach (($elements ?? []) as $element)
            @if (is_string($element))
                <span class="rz-pager__dots" aria-disabled="true">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="rz-pager__page is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="rz-pager__page">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="rz-pager__nav" rel="next" aria-label="Siguiente">›</a>
        @else
            <span class="rz-pager__nav is-disabled" aria-disabled="true">›</span>
        @endif
    </nav>
@endif
