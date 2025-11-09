@extends('layouts.app')

@section('title', 'Cierre de Caja')
@section('page-title', 'Cierre de Caja')
@section('page-description', 'Gestión de cierres de caja por usuario')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Cierres de Caja</h5>
                <p class="text-muted mb-0">
                    @if(auth()->user()->isAdmin())
                        Gestiona todos los cierres de caja del sistema
                    @else
                        Tus cierres de caja del día
                    @endif
                </p>
            </div>
            <div class="d-flex gap-2">
                @if(auth()->user()->hasPermission('create_cash_closures'))
                    <a href="{{ route('cash-closures.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i> Nuevo Cierre
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                @if(auth()->user()->isAdmin())
                                    <th>Usuario</th>
                                @endif
                                <th>Fecha</th>
                                <th>Monto Apertura</th>
                                <th>Monto Cierre</th>
                                <th>Total Ventas</th>
                                <th>Transacciones</th>
                                <th>Diferencia</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($closures as $closure)
                            <tr>
                                @if(auth()->user()->isAdmin())
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-gradient rounded-circle p-2 me-2">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $closure->user->name }}</div>
                                                <small class="text-muted">{{ $closure->user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                @endif
                                <td>
                                    <div class="fw-semibold">{{ $closure->closure_date->format('d/m/Y') }}</div>
                                    <small class="text-muted">
                                        {{ $closure->opened_at ? $closure->opened_at->format('H:i') : 'N/A' }}
                                        @if($closure->closed_at)
                                            - {{ $closure->closed_at->format('H:i') }}
                                        @endif
                                    </small>
                                </td>
                                <td class="fw-semibold text-success">@gs($closure->opening_amount)</td>
                                <td class="fw-semibold text-primary">@gs($closure->closing_amount)</td>
                                <td class="fw-semibold text-info">@gs($closure->total_sales)</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $closure->total_transactions }}</span>
                                </td>
                                <td>
                                    @if($closure->difference > 0)
                                        <span class="badge bg-success">+@gs($closure->difference)</span>
                                    @elseif($closure->difference < 0)
                                        <span class="badge bg-danger">@gs($closure->difference)</span>
                                    @else
                                        <span class="badge bg-secondary">@gs(0)</span>
                                    @endif
                                </td>
                                <td>
                                    @if($closure->status === 'open')
                                        <span class="badge bg-warning">Abierto</span>
                                    @else
                                        <span class="badge bg-success">Cerrado</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('cash-closures.show', $closure) }}" class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($closure->status === 'open' && (auth()->user()->isAdmin() || $closure->user_id === auth()->id()))
                                            <button class="btn btn-outline-warning" onclick="showCloseModal({{ $closure->id }})">
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        @endif
                                        @if(auth()->user()->isAdmin() && $closure->status === 'closed')
                                            <form action="{{ route('cash-closures.reopen', $closure) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-info" onclick="return confirm('¿Reabrir este cierre de caja?')">
                                                    <i class="fas fa-unlock"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($closure->status === 'closed')
                                            <a href="{{ route('cash-closures.pdf', $closure) }}" class="btn btn-outline-secondary" title="Descargar PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        @endif
                                        @if(auth()->user()->isAdmin())
                                            <form action="{{ route('cash-closures.destroy', $closure) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger" 
                                                        onclick="return confirm('⚠️ ¿Estás seguro de eliminar este cierre de caja?\n\nFecha: {{ $closure->closure_date->format('d/m/Y') }}\nUsuario: {{ $closure->user->name }}\n\n⚠️ Esta acción no se puede deshacer. Las ventas asociadas NO serán eliminadas.')"
                                                        title="Eliminar cierre de caja">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? '9' : '8' }}" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-cash-register fa-3x mb-3"></i>
                                        <p>No hay cierres de caja registrados</p>
                                        @if(auth()->user()->hasPermission('create_cash_closures'))
                                            <a href="{{ route('cash-closures.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus me-1"></i> Crear Primer Cierre
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($closures->hasPages())
                <div class="mt-3">
                    {{ $closures->links('vendor.pagination.bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal para cerrar caja -->
<div class="modal fade" id="closeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cerrar Caja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="closeForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="closing_amount" class="form-label">Monto de Cierre *</label>
                        <input type="number" class="form-control" id="closing_amount" name="closing_amount" step="0.01" min="0" required>
                        <div class="form-text">Ingresa el monto total que tienes en caja</div>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Observaciones sobre el cierre de caja"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-lock me-1"></i> Cerrar Caja
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showCloseModal(closureId) {
    const form = document.getElementById('closeForm');
    form.action = `/cash-closures/${closureId}/close`;
    
    const modal = new bootstrap.Modal(document.getElementById('closeModal'));
    modal.show();
}
</script>
@endsection
