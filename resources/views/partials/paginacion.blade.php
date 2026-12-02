@if ($paginator->hasPages())
    <nav class="paginacion">
        @if ($paginator->onFirstPage())
            <span class="paginacion__boton desactivado">Anterior</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="paginacion__boton">Anterior</a>
        @endif

        <span>Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="paginacion__boton">Siguiente</a>
        @else
            <span class="paginacion__boton desactivado">Siguiente</span>
        @endif
    </nav>
@endif
