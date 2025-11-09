@extends('layouts.app')

@section('title', 'Gestión de Clientes')
@section('page-title', 'Gestión de Clientes')
@section('page-description', 'Administra tu base de datos de clientes')

@section('content')
<!-- Acciones Rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Clientes Registrados</h5>
                <small class="text-muted">Gestiona la información de tus clientes</small>
            </div>
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-1"></i> Nuevo Cliente
            </a>
        </div>
    </div>
</div>

<!-- Lista de Clientes -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Cliente</th>
                                <th>Contacto</th>
                                <th>Información</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($customers as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $customer->name }}</h6>
                                                @if($customer->ci)
                                                    <small class="text-muted">CI: {{ $customer->ci }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($customer->email)
                                            <div class="mb-1">
                                                <i class="fas fa-envelope me-1 text-muted"></i>
                                                <small>{{ $customer->email }}</small>
                                            </div>
                                        @endif
                                        @if($customer->phone)
                                            <div>
                                                <i class="fas fa-phone me-1 text-muted"></i>
                                                <small>{{ $customer->phone }}</small>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($customer->address)
                                            <div class="mb-1">
                                                <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                                                <small class="text-muted">{{ Str::limit($customer->address, 30) }}</small>
                                            </div>
                                        @endif
                                        <div>
                                            <span class="badge bg-info">
                                                {{ $customer->sales->count() }} ventas
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No hay clientes registrados</h5>
                                        <p class="text-muted">Comienza agregando tu primer cliente al sistema.</p>
                                        <a href="{{ route('customers.create') }}" class="btn btn-primary">
                                            <i class="fas fa-user-plus me-1"></i> Agregar Cliente
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Paginación -->
@if($customers->hasPages())
<div class="mt-3">
    {{ $customers->links('vendor.pagination.bootstrap-5') }}
</div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animación de hover en las filas - respeta el tema
    const tableRows = document.querySelectorAll('tbody tr');
    const isDarkMode = document.documentElement.getAttribute('data-theme') === 'dark';
    
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            if (isDarkMode) {
                this.style.backgroundColor = '#3d3d3d';
            } else {
                this.style.backgroundColor = '#f8f9fa';
            }
            this.style.transition = 'background-color 0.3s ease';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = 'transparent';
        });
    });
    
    // Actualizar cuando cambia el tema
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'data-theme') {
                const newIsDarkMode = document.documentElement.getAttribute('data-theme') === 'dark';
                // Los estilos CSS se aplicarán automáticamente, esto es solo para hover
            }
        });
    });
    
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });
});
</script>
@endsection
