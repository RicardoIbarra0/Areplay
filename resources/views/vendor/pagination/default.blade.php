@if ($paginator->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3 py-2">
        {{-- Información --}}
        <div class="text-muted small">
            <strong>{{ $paginator->firstItem() }}</strong>-<strong>{{ $paginator->lastItem() }}</strong> de <strong>{{ $paginator->total() }}</strong>
        </div>

        {{-- Controles simples --}}
        <div class="d-flex gap-2 align-items-center">
            {{-- Anterior --}}
            @if ($paginator->onFirstPage())
                <button class="btn btn-sm btn-outline-secondary" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-sm btn-outline-primary" rel="prev">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            {{-- Página actual y total --}}
            <span class="px-2 small text-muted">
                Página <strong>{{ $paginator->currentPage() }}</strong> de <strong>{{ $paginator->lastPage() }}</strong>
            </span>

            {{-- Siguiente --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-sm btn-outline-primary" rel="next">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <button class="btn btn-sm btn-outline-secondary" disabled>
                    <i class="fas fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
@endif
