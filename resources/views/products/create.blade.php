@extends('layouts.app')

@section('title', 'Nuevo Producto')
@section('page-title', 'Agregar Nuevo Producto')
@section('page-description', 'Registra un nuevo producto en el inventario')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card border-0 shadow-sm fade-in-up hover-lift">
            <div class="card-header bg-white border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-gradient rounded-3 p-2 me-3">
                        <i class="fas fa-plus text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Nuevo Producto</h5>
                        <small class="text-muted">Completa la información del producto</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" id="create-product-form">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nombre del Producto *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-box"></i>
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
                        
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Categoría</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-tags"></i>
                                </span>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" 
                                        name="category_id">
                                    <option value="">Sin categoría</option>
                                    @foreach($categories ?? [] as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}
                                                data-color="{{ $category->color }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stock Inicial *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-warehouse"></i>
                                </span>
                                <input type="number" 
                                       class="form-control @error('stock') is-invalid @enderror" 
                                       id="stock" 
                                       name="stock" 
                                       value="{{ old('stock') }}" 
                                       min="0" 
                                       required>
                            </div>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="minimum_stock" class="form-label">Stock Mínimo</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </span>
                                <input type="number" 
                                       class="form-control @error('minimum_stock') is-invalid @enderror" 
                                       id="minimum_stock" 
                                       name="minimum_stock" 
                                       value="{{ old('minimum_stock', 10) }}" 
                                       min="0" 
                                       placeholder="10">
                                <span class="input-group-text bg-transparent border-0">
                                    <small class="text-muted">Se alertará cuando el stock llegue a este nivel</small>
                                </span>
                            </div>
                            @error('minimum_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        @if(auth()->user()->canAccessSensitiveData())
                            <div class="col-md-6 mb-3">
                                <label for="purchase_price" class="form-label">Precio de Compra *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-dollar-sign"></i>
                                    </span>
                                    <input type="number" 
                                           class="form-control @error('purchase_price') is-invalid @enderror" 
                                           id="purchase_price" 
                                           name="purchase_price" 
                                           value="{{ old('purchase_price') }}" 
                                           min="0" 
                                           step="0.01" 
                                           required>
                                </div>
                                @error('purchase_price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                        
                        <div class="col-md-6 mb-3">
                            <label for="sale_price" class="form-label">Precio de Venta *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-tag"></i>
                                </span>
                                <input type="number" 
                                       class="form-control @error('sale_price') is-invalid @enderror" 
                                       id="sale_price" 
                                       name="sale_price" 
                                       value="{{ old('sale_price') }}" 
                                       min="0" 
                                       step="0.01" 
                                       required>
                            </div>
                            @error('sale_price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descripción</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-align-left"></i>
                                </span>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="3" 
                                          placeholder="Descripción del producto (opcional)">{{ old('description') }}</textarea>
                            </div>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Información de Ganancia (solo para administradores) -->
                    @if(auth()->user()->canAccessSensitiveData())
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info border-0">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-info-circle fa-2x text-info me-3"></i>
                                        <div>
                                            <h6 class="mb-1 fw-bold">Información de Ganancia</h6>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <small class="text-muted d-block">Ganancia por Unidad</small>
                                                    <span class="fw-bold text-success" id="profit-per-unit">$0.00</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted d-block">Ganancia Total</small>
                                                    <span class="fw-bold text-primary" id="total-profit">$0.00</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="text-muted d-block">Margen de Ganancia</small>
                                                    <span class="fw-bold text-info" id="profit-margin">0%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Crear Producto
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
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
    // Calcular ganancia en tiempo real (solo para administradores)
    @if(auth()->user()->canAccessSensitiveData())
    const purchasePriceInput = document.getElementById('purchase_price');
    const salePriceInput = document.getElementById('sale_price');
    const stockInput = document.getElementById('stock');
    
    function calculateProfit() {
        const purchasePrice = parseFloat(purchasePriceInput.value) || 0;
        const salePrice = parseFloat(salePriceInput.value) || 0;
        const stock = parseFloat(stockInput.value) || 0;
        
        const profitPerUnit = salePrice - purchasePrice;
        const totalProfit = profitPerUnit * stock;
        const profitMargin = purchasePrice > 0 ? (profitPerUnit / purchasePrice) * 100 : 0;
        
        document.getElementById('profit-per-unit').textContent = `$${profitPerUnit.toFixed(2)}`;
        document.getElementById('total-profit').textContent = `$${totalProfit.toFixed(2)}`;
        document.getElementById('profit-margin').textContent = `${profitMargin.toFixed(1)}%`;
    }
    
    if (purchasePriceInput && salePriceInput && stockInput) {
        purchasePriceInput.addEventListener('input', calculateProfit);
        salePriceInput.addEventListener('input', calculateProfit);
        stockInput.addEventListener('input', calculateProfit);
    }
    @endif
    
    // Validación del formulario
    const form = document.getElementById('create-product-form');
    form.addEventListener('submit', function(e) {
        const salePrice = parseFloat(document.getElementById('sale_price').value);
        @if(auth()->user()->canAccessSensitiveData())
        const purchasePrice = parseFloat(document.getElementById('purchase_price').value);
        
        if (salePrice <= purchasePrice) {
            e.preventDefault();
            alert('El precio de venta debe ser mayor al precio de compra para generar ganancia.');
            return false;
        }
        @endif
        
        if (salePrice <= 0) {
            e.preventDefault();
            alert('El precio de venta debe ser mayor a 0.');
            return false;
        }
    });
    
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
});
</script>
@endsection