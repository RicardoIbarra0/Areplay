@if ($paginator->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3 py-2 border-top">
        {{-- Información compacta --}}
        <div class="text-muted small">
            <strong>{{ $paginator->firstItem() }}</strong>-<strong>{{ $paginator->lastItem() }}</strong> de <strong>{{ $paginator->total() }}</strong>
        </div>

        {{-- Controles --}}
        <div class="d-flex gap-1 align-items-center">
            {{-- Anterior --}}
            @if ($paginator->onFirstPage())
                <button class="btn btn-sm btn-outline-secondary" disabled style="min-width: 38px;">
                    <i class="fas fa-chevron-left"></i>
                </button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-sm btn-outline-primary" rel="prev" style="min-width: 38px;">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            {{-- Página actual / Total --}}
            <span class="px-2 text-muted" style="font-size: 0.875rem;">
                <strong>{{ $paginator->currentPage() }}</strong>/<strong>{{ $paginator->lastPage() }}</strong>
            </span>

            {{-- Siguiente --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-sm btn-outline-primary" rel="next" style="min-width: 38px;">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <button class="btn btn-sm btn-outline-secondary" disabled style="min-width: 38px;">
                    <i class="fas fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
@endif
