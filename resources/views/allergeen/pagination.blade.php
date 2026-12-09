@if ($paginator->hasPages())
    <nav class="mt-4 flex flex-wrap items-center gap-3" aria-label="Paginering">
        @if ($paginator->onFirstPage())
            <span>Vorige</span>
        @else
            <a class="text-blue-600" href="{{ $paginator->previousPageUrl() }}">Vorige</a>
        @endif
        @foreach ($elements as $element)
            @if (is_string($element))
                <span>{{ $element }}</span>
            @else
                @foreach ($element as $pagina => $url)
                    @if ($pagina === $paginator->currentPage())
                        <span aria-current="page">{{ $pagina }}</span>
                    @else
                        <a class="text-blue-600" href="{{ $url }}">{{ $pagina }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a class="text-blue-600" href="{{ $paginator->nextPageUrl() }}">Volgende</a>
        @else
            <span>Volgende</span>
        @endif
    </nav>
@endif
