@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginação" class="flex items-center justify-between gap-3 whitespace-nowrap">
        <p class="text-sm text-gray-600">
            Página <span class="font-semibold">{{ $paginator->currentPage() }}</span> de <span class="font-semibold">{{ $paginator->lastPage() }}</span>
        </p>

        <div class="inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-md border border-gray-200 text-gray-400 text-sm cursor-not-allowed">Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="js-admin-paginator-link px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">Anterior</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-1 text-gray-400 text-sm">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="px-3 py-1.5 rounded-md bg-ideBlueDark text-white text-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="js-admin-paginator-link px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="js-admin-paginator-link px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">Próxima</a>
            @else
                <span class="px-3 py-1.5 rounded-md border border-gray-200 text-gray-400 text-sm cursor-not-allowed">Próxima</span>
            @endif
        </div>
    </nav>
@endif
