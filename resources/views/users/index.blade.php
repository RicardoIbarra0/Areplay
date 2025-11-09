@extends('layouts.app')

@section('title', 'Gestión de Usuarios')
@section('page-title', 'Gestión de Usuarios')
@section('page-description', 'Administra los usuarios del sistema')

@section('content')
<!-- Acciones Rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Usuarios del Sistema</h5>
                <small class="text-muted">Gestiona los usuarios y sus permisos</small>
            </div>
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-1"></i> Nuevo Usuario
            </a>
        </div>
    </div>
</div>

<!-- Lista de Usuarios -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Usuario</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Último Acceso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-gradient rounded-circle p-2 me-3">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @php $role = $user->role; @endphp
                                        <span class="badge bg-{{ ($role->name ?? '') === 'admin' ? 'danger' : ((($role->name ?? '') === 'employee') ? 'info' : 'warning') }}">
                                            {{ $role->display_name ?? 'Sin Rol' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i> Activo
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times me-1"></i> Inactivo
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->last_login_at)
                                            <small class="text-muted">
                                                {{ $user->last_login_at->diffForHumans() }}
                                            </small>
                                        @else
                                            <small class="text-muted">Nunca</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('users.toggle-status', $user) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline-{{ $user->is_active ? 'warning' : 'success' }}">
                                                        <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                                                    </button>
                                                </form>
                                                
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No hay usuarios registrados</h5>
                                        <p class="text-muted">Comienza agregando el primer usuario al sistema.</p>
                                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                                            <i class="fas fa-user-plus me-1"></i> Agregar Usuario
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

<!-- Paginación Compacta -->
@if($users->hasPages())
<div class="mt-3">
    {{ $users->links('vendor.pagination.bootstrap-5') }}
</div>
@endif

<!-- Información de Roles -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i> Información de Roles
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-danger bg-gradient rounded-3 p-2 me-3">
                                <i class="fas fa-crown text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Administrador</h6>
                                <small class="text-muted">Acceso completo al sistema</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-info bg-gradient rounded-3 p-2 me-3">
                                <i class="fas fa-user-tie text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Empleado</h6>
                                <small class="text-muted">Acceso limitado para empleados</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning bg-gradient rounded-3 p-2 me-3">
                                <i class="fas fa-cash-register text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Cajero</h6>
                                <small class="text-muted">Solo acceso a ventas y clientes</small>
                            </div>
                        </div>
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
    // Animación de hover en las filas - respeta el tema
    const tableRows = document.querySelectorAll('tbody tr');
    
    function updateHoverColors() {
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
    }
    
    updateHoverColors();
    
    // Observar cambios de tema
    const observer = new MutationObserver(updateHoverColors);
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });
});
</script>
@endsection
