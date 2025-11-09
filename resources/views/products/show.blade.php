@extends('layouts.app')

@section('title', 'Detalles del Producto')
@section('page-title', 'Detalles del Producto')
@section('page-description', 'Información completa del producto')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Información Principal del Producto -->
        <div class="card border-0 shadow-sm mb-4 fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-gradient rounded-3 p-2 me-3">
                        <i class="fas fa-box text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $product->name }}</h5>
                        <small class="text-muted">ID: {{ $product->id }}</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nombre del Producto</label>
                            <p class="mb-0 fs-5">{{ $product->name }}</p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Stock Disponible</label>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }} fs-6 me-2">
                                    {{ $product->stock }} unidades
                                </span>
                                @if($product->stock <= 10 && $product->stock > 0)
                                    <small class="text-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Stock bajo
                                    </small>
                                @elseif($product->stock == 0)
                                    <small class="text-danger">
                                        <i class="fas fa-times-circle me-1"></i>Sin stock
                                    </small>
                                @endif
                            </div>
                        </div>
                        
                        @if($product->description)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Descripción</label>
                            <p class="mb-0 text-muted">{{ $product->description }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        @if(auth()->user()->canAccessSensitiveData())
                            <div class="mb-3">
                            <label class="form-label fw-semibold">Precio de Compra</label>
                            <p class="mb-0 fs-5 text-primary">@gs($product->purchase_price)</p>
                            </div>
                        @endif
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Precio de Venta</label>
                            <p class="mb-0 fs-5 text-success">@gs($product->sale_price)</p>
                        </div>
                        
                        @if(auth()->user()->canAccessSensitiveData())
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Ganancia por Unidad</label>
                                <p class="mb-0 fs-5 text-success fw-bold">@gs($product->sale_price - $product->purchase_price)</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Ganancia Potencial Total</label>
                                <p class="mb-0 fs-5 text-info fw-bold">@gs(($product->sale_price - $product->purchase_price) * $product->stock)</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Editar Producto
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Volver a Productos
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Historial de Precios -->
        @if(isset($priceHistory) && $priceHistory->count() > 0)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-history me-2"></i> Historial de Precios
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Precio Anterior</th>
                                <th>Precio Nuevo</th>
                                <th>Cambio</th>
                                <th>Usuario</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($priceHistory as $history)
                            <tr>
                                <td>{{ $history->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $history->price_type == 'sale' ? 'success' : 'info' }}">
                                        {{ $history->price_type == 'sale' ? 'Venta' : 'Compra' }}
                                    </span>
                                </td>
                                <td>@gs($history->old_price)</td>
                                <td class="fw-bold">@gs($history->new_price)</td>
                                <td>
                                    @php
                                        $change = $history->price_change;
                                        $changePercent = $history->price_change_percentage;
                                    @endphp
                                    <span class="badge bg-{{ $change >= 0 ? 'success' : 'danger' }}">
                                        {{ $change >= 0 ? '+' : '' }}@gs($change) 
                                        ({{ number_format($changePercent, 1) }}%)
                                    </span>
                                </td>
                                <td>
                                    <small>{{ $history->user->name ?? 'N/A' }}</small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Historial de Ventas del Producto -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Historial de Ventas
                </h6>
            </div>
            <div class="card-body">
                @if($product->sales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Cantidad</th>
                                        <th>Precio Unitario</th>
                                        <th>Total</th>
                                    @if(auth()->user()->canAccessSensitiveData())
                                        <th>Ganancia</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->sales->take(10) as $sale)
                                    <tr>
                                        <td>{{ $sale->sold_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $sale->customer ? $sale->customer->name : 'Sin Cliente' }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $sale->quantity }}</span>
                                        </td>
                                        <td>@gs($sale->sale_price)</td>
                                        <td class="fw-semibold text-success">@gs($sale->total_price)</td>
                                        @if(auth()->user()->canAccessSensitiveData())
                                            <td class="fw-semibold text-primary">${{ number_format($sale->profit, 2) }}</td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($product->sales->count() > 10)
                        <div class="text-center mt-3">
                            <small class="text-muted">Mostrando las últimas 10 ventas de {{ $product->sales->count() }} totales</small>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No hay ventas registradas</h6>
                        <p class="text-muted">Este producto aún no ha sido vendido.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Panel Lateral -->
    <div class="col-lg-4">
        <!-- Acciones Rápidas -->
        <div class="card border-0 shadow-sm mb-4 fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-bolt me-2"></i> Acciones Rápidas
                </h6>
            </div>
            <div class="card-body">
                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="mb-3">
                            <label class="form-label">Cantidad</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                                   class="form-control" placeholder="Cantidad">
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-cart-plus me-1"></i> Agregar al Carrito
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Producto sin stock
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Estadísticas -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Estadísticas
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Vendido</span>
                        <span class="fw-bold fs-5">{{ $product->sales->sum('quantity') }} unidades</span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Ingresos Totales</span>
                        <span class="fw-bold text-success fs-5">@gs($product->sales->sum('total_price'))</span>
                    </div>
                </div>
                
                @if(auth()->user()->canAccessSensitiveData())
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Ganancia Total</span>
                        <span class="fw-bold text-primary fs-5">@gs($product->sales->sum('profit'))</span>
                    </div>
                </div>
                @endif
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Promedio por Venta</span>
                        <span class="fw-bold text-info">{{ $product->sales->count() > 0 ? trim(preg_replace('/\\.00$/','', number_format($product->sales->avg('total_price'), 0, ',', '.'))) . ' Gs' : '0 Gs' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animación de hover en las filas de la tabla
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8f9fa';
            this.style.transition = 'background-color 0.3s ease';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'transparent';
        });
    });
});
</script>
@endsection