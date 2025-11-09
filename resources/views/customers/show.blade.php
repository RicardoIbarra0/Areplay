@extends('layouts.app')

@section('title', 'Detalles del Cliente')
@section('page-title', 'Detalles del Cliente')
@section('page-description', 'Información completa del cliente')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Información del Cliente -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-gradient rounded-3 p-2 me-3">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">{{ $customer->name }}</h5>
                        <small class="text-muted">Información del cliente</small>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nombre Completo</label>
                            <p class="mb-0">{{ $customer->name }}</p>
                        </div>
                        
                        @if($customer->email)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Correo Electrónico</label>
                            <p class="mb-0">
                                <i class="fas fa-envelope me-1 text-muted"></i>
                                {{ $customer->email }}
                            </p>
                        </div>
                        @endif
                        
                        @if($customer->phone)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Teléfono</label>
                            <p class="mb-0">
                                <i class="fas fa-phone me-1 text-muted"></i>
                                {{ $customer->phone }}
                            </p>
                        </div>
                        @endif
                    </div>
                    
                    <div class="col-md-6">
                        @if($customer->ci)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Cédula de Identidad</label>
                            <p class="mb-0">
                                <i class="fas fa-id-card me-1 text-muted"></i>
                                {{ $customer->ci }}
                            </p>
                        </div>
                        @endif
                        
                        @if($customer->address)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Dirección</label>
                            <p class="mb-0">
                                <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                                {{ $customer->address }}
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
                
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Editar Cliente
                    </a>
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Volver a Clientes
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Historial de Ventas -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i> Historial de Ventas
                </h6>
            </div>
            <div class="card-body">
                @if($customer->sales->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->sales as $sale)
                                    <tr>
                                        <td>{{ $sale->sold_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $sale->product->name }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $sale->quantity }}</span>
                                        </td>
                                        <td>${{ number_format($sale->sale_price, 2) }}</td>
                                        <td class="fw-semibold text-success">${{ number_format($sale->total_price, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No hay ventas registradas</h6>
                        <p class="text-muted">Este cliente aún no ha realizado compras.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Resumen -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i> Resumen
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total de Ventas</span>
                        <span class="fw-bold fs-5">{{ $customer->sales->count() }}</span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Monto Total</span>
                        <span class="fw-bold text-success fs-5">
                            ${{ number_format($customer->sales->sum('total_price'), 2) }}
                        </span>
                    </div>
                </div>
                
                @if(auth()->user()->canAccessSensitiveData())
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Ganancia Total</span>
                        <span class="fw-bold text-primary fs-5">
                            ${{ number_format($customer->sales->sum('profit'), 2) }}
                        </span>
                    </div>
                </div>
                @endif
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Promedio por Venta</span>
                        <span class="fw-bold text-info">
                            ${{ $customer->sales->count() > 0 ? number_format($customer->sales->avg('total_price'), 2) : '0.00' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection