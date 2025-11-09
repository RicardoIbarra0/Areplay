@extends('layouts.app')

@section('title', 'Facturas')
@section('page-title', 'Facturas')
@section('page-description', 'Gestión de facturas del sistema')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">Lista de Facturas</h5>
                <p class="text-muted mb-0">Gestiona todas las facturas generadas</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-download me-1"></i> Exportar
                </button>
                <button class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Nueva Factura
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Número</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoices as $invoice)
                            <tr>
                                <td class="fw-semibold">{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->customer->name ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}</td>
                                <td class="fw-semibold text-success">@gs($invoice->sale->total_price ?? 0)</td>
                                <td>
                                    <span class="badge bg-success">Pagada</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-outline-primary" target="_blank" title="Ver factura">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-outline-secondary" title="Descargar factura">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta factura y la venta asociada? Esta acción revertirá el stock de los productos vendidos y no se puede deshacer.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Eliminar factura y venta">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                        <p>No hay facturas registradas</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($invoices->hasPages())
                <div class="mt-3">
                    {{ $invoices->links('vendor.pagination.bootstrap-5') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
