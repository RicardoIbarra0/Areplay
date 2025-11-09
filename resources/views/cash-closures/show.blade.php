@extends('layouts.app')

@section('title', 'Detalle Cierre de Caja')
@section('page-title', 'Detalle Cierre de Caja')
@section('page-description', 'Información detallada del cierre de caja')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Cierre de Caja - {{ $cashClosure->closure_date->format('d/m/Y') }}</h5>
                <p class="text-muted mb-0">
                    @if(auth()->user()->isAdmin())
                        Usuario: {{ $cashClosure->user->name }}
                    @else
                        Tu cierre de caja del día
                    @endif
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('cash-closures.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Volver
                </a>
                @if($cashClosure->status === 'open' && (auth()->user()->isAdmin() || $cashClosure->user_id === auth()->id()))
                    <button class="btn btn-warning" onclick="showCloseModal()">
                        <i class="fas fa-lock me-1"></i> Cerrar Caja
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Resumen del Cierre -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-body text-center">
                <div class="bg-success bg-gradient rounded-3 p-3 mb-3 mx-auto" style="width: 60px;">
                    <i class="fas fa-dollar-sign text-white fa-2x"></i>
                </div>
                <h6 class="text-muted mb-1">Monto Apertura</h6>
                <h4 class="fw-bold text-success">@gs($cashClosure->opening_amount)</h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-body text-center">
                <div class="bg-primary bg-gradient rounded-3 p-3 mb-3 mx-auto" style="width: 60px;">
                    <i class="fas fa-shopping-cart text-white fa-2x"></i>
                </div>
                <h6 class="text-muted mb-1">Total Ventas</h6>
                <h4 class="fw-bold text-primary">@gs($cashClosure->total_sales)</h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-body text-center">
                <div class="bg-info bg-gradient rounded-3 p-3 mb-3 mx-auto" style="width: 60px;">
                    <i class="fas fa-calculator text-white fa-2x"></i>
                </div>
                <h6 class="text-muted mb-1">Monto Esperado</h6>
                <h4 class="fw-bold text-info">@gs($cashClosure->expected_amount)</h4>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-body text-center">
                <div class="bg-warning bg-gradient rounded-3 p-3 mb-3 mx-auto" style="width: 60px;">
                    <i class="fas fa-balance-scale text-white fa-2x"></i>
                </div>
                <h6 class="text-muted mb-1">Diferencia</h6>
                <h4 class="fw-bold {{ $cashClosure->difference > 0 ? 'text-success' : ($cashClosure->difference < 0 ? 'text-danger' : 'text-muted') }}">
                    {{ $cashClosure->difference > 0 ? '+' : '' }}@gs($cashClosure->difference)
                </h4>
            </div>
        </div>
    </div>
</div>

<!-- Información Detallada -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i> Información del Cierre
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted d-block">Estado</small>
                        <span class="badge {{ $cashClosure->status === 'open' ? 'bg-warning' : 'bg-success' }}">
                            {{ $cashClosure->status === 'open' ? 'Abierto' : 'Cerrado' }}
                        </span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Transacciones</small>
                        <span class="fw-bold">{{ $cashClosure->total_transactions }}</span>
                    </div>
                    <div class="col-6 mt-3">
                        <small class="text-muted d-block">Apertura</small>
                        <span class="fw-bold">{{ $cashClosure->opened_at ? $cashClosure->opened_at->format('H:i') : 'N/A' }}</span>
                    </div>
                    <div class="col-6 mt-3">
                        <small class="text-muted d-block">Cierre</small>
                        <span class="fw-bold">{{ $cashClosure->closed_at ? $cashClosure->closed_at->format('H:i') : 'Pendiente' }}</span>
                    </div>
                </div>
                
                @if($cashClosure->notes)
                <hr>
                <div>
                    <small class="text-muted d-block">Notas</small>
                    <p class="mb-0">{{ $cashClosure->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-user me-2"></i> Información del Usuario
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-gradient rounded-circle p-3 me-3">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $cashClosure->user->name }}</div>
                        <small class="text-muted">{{ $cashClosure->user->email }}</small>
                        <div class="mt-1">
                            <span class="badge bg-secondary">{{ $cashClosure->user->role->display_name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ventas del Día -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-list me-2"></i> Ventas del Día ({{ $sales->count() }})
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="row p-3">
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                            <h6 class="mb-3"><i class="fas fa-wallet me-2"></i>Desglose por Método de Pago</h6>
                            <div class="d-flex justify-content-between"><span>Efectivo</span><strong>@gs($byMethod['efectivo'] ?? 0)</strong></div>
                            <div class="d-flex justify-content-between"><span>Tarjeta</span><strong>@gs($byMethod['tarjeta'] ?? 0)</strong></div>
                            <div class="d-flex justify-content-between"><span>Transferencia</span><strong>@gs($byMethod['transferencia'] ?? 0)</strong></div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="border rounded p-3 h-100">
                            <h6 class="mb-3"><i class="fas fa-boxes me-2"></i>Stock Vendido por Producto</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th class="text-end">Cantidad</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($soldStock as $row)
                                            <tr>
                                                <td>{{ $row['product'] }}</td>
                                                <td class="text-end"><span class="badge bg-secondary">{{ $row['quantity'] }}</span></td>
                                                <td class="text-end">@gs($row['total'])</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @if($sales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Hora</th>
                                <th>Producto</th>
                                <th>Cliente</th>
                                <th>Cantidad</th>
                                <th>Precio Unit.</th>
                                <th>Total</th>
                                <th>Método</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                            <tr>
                                <td>
                                    <small class="text-muted">{{ $sale->sold_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $sale->product->name }}</div>
                                    <small class="text-muted">ID: {{ $sale->product->id }}</small>
                                </td>
                                <td>
                                    {{ $sale->customer->name ?? 'Cliente General' }}
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $sale->quantity }}</span>
                                </td>
                                <td class="fw-semibold">@gs($sale->sale_price)</td>
                                <td class="fw-bold text-success">@gs($sale->total_price)</td>
                                <td><span class="badge bg-secondary text-uppercase">{{ $sale->payment_method }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No hay ventas registradas para este día</p>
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
            <form action="{{ route('cash-closures.close', $cashClosure) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="alert alert-info mb-0">
                            El monto de cierre se calculará automáticamente según las ventas del día.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas de Cierre</label>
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
function showCloseModal() {
    const modal = new bootstrap.Modal(document.getElementById('closeModal'));
    modal.show();
}
</script>
@endsection
