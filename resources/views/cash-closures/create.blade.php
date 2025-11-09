@extends('layouts.app')

@section('title', 'Nuevo Cierre de Caja')
@section('page-title', 'Nuevo Cierre de Caja')
@section('page-description', 'Iniciar un nuevo cierre de caja para el día')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-gradient rounded-3 p-2 me-3">
                        <i class="fas fa-cash-register text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Iniciar Cierre de Caja</h5>
                        <small class="text-muted">Fecha: {{ now()->format('d/m/Y') }}</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form action="{{ route('cash-closures.store') }}" method="POST" id="create-closure-form">
                    @csrf
                    
                    <div class="mb-2">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Ya no es necesario ingresar monto de apertura. El sistema calculará lo vendido en el día.
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="notes" class="form-label">Notas Iniciales</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-sticky-note"></i>
                            </span>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Observaciones sobre el inicio del turno">{{ old('notes') }}</textarea>
                        </div>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="alert alert-info border-0">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x text-info me-3"></i>
                            <div>
                                <h6 class="mb-1 fw-bold">Información Importante</h6>
                                <ul class="mb-0 small">
                                    <li>El cierre de caja se registrará para la fecha actual</li>
                                    <li>Podrás cerrar la caja al final del turno</li>
                                    <li>Todas las ventas realizadas se asociarán automáticamente</li>
                                    <li>Solo puedes tener un cierre abierto por día</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-play me-1"></i> Iniciar Cierre de Caja
                        </button>
                        <a href="{{ route('cash-closures.index') }}" class="btn btn-outline-secondary">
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
    // Animación de entrada para los campos
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach((input, index) => {
        input.style.opacity = '0';
        input.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            input.style.transition = 'all 0.5s ease';
            input.style.opacity = '1';
            input.style.transform = 'translateX(0)';
        }, index * 100);
    });
    
    // Sin validación extra necesaria
});
</script>
@endsection
