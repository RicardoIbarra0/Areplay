@extends('layouts.app')

@section('title', 'Nueva Categoría')
@section('page-title', 'Crear Nueva Categoría')
@section('page-description', 'Agrega una nueva categoría para organizar tus productos')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-gradient rounded-3 p-2 me-3">
                        <i class="fas fa-tags text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Nueva Categoría</h5>
                        <small class="text-muted">Completa la información de la categoría</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre de la Categoría *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-tag"></i>
                            </span>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus>
                        </div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3" 
                                  placeholder="Descripción de la categoría (opcional)">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="color" class="form-label">Color de Identificación</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-palette"></i>
                            </span>
                            <input type="color" 
                                   class="form-control form-control-color @error('color') is-invalid @enderror" 
                                   id="color" 
                                   name="color" 
                                   value="{{ old('color', '#0d6efd') }}">
                            <input type="text" 
                                   class="form-control" 
                                   id="color-hex" 
                                   value="{{ old('color', '#0d6efd') }}" 
                                   placeholder="#0d6efd">
                        </div>
                        <small class="text-muted">Este color se usará para identificar visualmente la categoría</small>
                        @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                               {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Categoría activa
                        </label>
                        <small class="text-muted d-block">Las categorías inactivas no aparecerán en los formularios</small>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Crear Categoría
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const colorInput = document.getElementById('color');
    const colorHex = document.getElementById('color-hex');
    
    colorInput.addEventListener('input', function() {
        colorHex.value = this.value;
    });
    
    colorHex.addEventListener('input', function() {
        if (/^#[0-9A-F]{6}$/i.test(this.value)) {
            colorInput.value = this.value;
        }
    });
});
</script>
@endsection

