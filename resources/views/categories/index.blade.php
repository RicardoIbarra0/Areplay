@extends('layouts.app')

@section('title', 'Categorías')
@section('page-title', 'Gestión de Categorías')
@section('page-description', 'Organiza tus productos por categorías')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Lista de Categorías</h5>
                <small class="text-muted">Organiza y gestiona las categorías de tus productos</small>
            </div>
            <a href="{{ route('categories.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-1"></i> Nueva Categoría
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    @forelse($categories as $category)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="mb-1 fw-bold">{{ $category->name }}</h5>
                            @if($category->description)
                                <p class="text-muted small mb-0">{{ Str::limit($category->description, 80) }}</p>
                            @endif
                        </div>
                        <span class="badge rounded-pill" style="background-color: {{ $category->color }}; color: white; font-size: 0.75rem;">
                            <i class="fas fa-circle" style="color: {{ $category->color }};"></i>
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Productos:</span>
                            <strong>{{ $category->products_count ?? 0 }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mt-1">
                            <span class="text-muted small">Estado:</span>
                            @if($category->is_active)
                                <span class="badge bg-success">Activa</span>
                            @else
                                <span class="badge bg-secondary">Inactiva</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="fas fa-edit me-1"></i> Editar
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-fill">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100" 
                                    onclick="return confirm('{{ $category->products_count > 0 ? '⚠️ Esta categoría tiene ' . $category->products_count . ' producto(s) asociado(s). Los productos quedarán sin categoría. ¿Continuar?' : '¿Eliminar esta categoría?' }}')">
                                <i class="fas fa-trash me-1"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No hay categorías creadas</h5>
                    <p class="text-muted">Crea tu primera categoría para organizar tus productos</p>
                    <a href="{{ route('categories.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i> Crear Categoría
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

@endsection

