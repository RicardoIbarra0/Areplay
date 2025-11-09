@extends('layouts.app')

@section('title', 'Productos')
@section('page-title', 'Gestión de Productos')
@section('page-description', 'Administra tu inventario de productos')

@if(session('invoiceUrl'))
    <script>
        window.open('{{ session('invoiceUrl') }}', '_blank');
    </script>
    {{ session()->forget('invoiceUrl') }}
@endif

@section('content')
<!-- Filtros y Búsqueda -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-3">
                    <!-- Búsqueda -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Buscar Producto</label>
                        <form action="{{ route('products.index') }}" method="GET" id="search-form">
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                            <input type="hidden" name="stock_filter" value="{{ request('stock_filter') }}">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Nombre..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Filtro por Categoría -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Categoría</label>
                        <form action="{{ route('products.index') }}" method="GET" id="category-form">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="stock_filter" value="{{ request('stock_filter') }}">
                            <select name="category_id" class="form-select" onchange="this.form.submit()">
                                <option value="">Todas las categorías</option>
                                @foreach($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    
                    <!-- Filtro por Stock -->
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Filtrar por Stock</label>
                        <form action="{{ route('products.index') }}" method="GET" id="stock-form">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                            <select name="stock_filter" class="form-select" onchange="this.form.submit()">
                                <option value="">Todos</option>
                                <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>Stock Bajo</option>
                            </select>
                        </form>
                    </div>
                    
                    <!-- Botón Crear Categoría -->
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-tags me-1"></i> Gestionar Categorías
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('cart.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-cart me-1"></i> Ver Carrito
                @if(session('cart'))
                    <span class="badge bg-secondary ms-1">{{ count(session('cart')) }}</span>
                @endif
            </a>
                 @if(auth()->user()->hasPermission('create_products'))
                     <a href="{{ route('products.create') }}" class="btn btn-success">
                         <i class="fas fa-plus me-1"></i> Agregar Producto
                     </a>
                 @endif
            <a href="{{ route('customers.create') }}" class="btn btn-info">
                <i class="fas fa-user-plus me-1"></i> Nuevo Cliente
            </a>
            <a href="{{ route('export.products') }}" class="btn btn-success" target="_blank">
                <i class="fas fa-file-excel me-1"></i> Exportar Productos
            </a>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-chart-bar me-1"></i> Reportes
            </a>
        </div>
    </div>
</div>

<!-- Grid de Productos -->
<div class="row" id="productsGrid">
    @forelse ($products as $product)
         <div class="col-xl-3 col-lg-4 col-md-6 mb-4 product-card fade-in-up" data-stock="{{ $product->stock }}">
             <div class="card border-0 shadow-sm h-100 product-item hover-lift">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h6 class="card-title mb-1 fw-bold">{{ $product->name }}</h6>
                        <div class="d-flex gap-2 align-items-center">
                            @if($product->category)
                                <span class="badge" style="background-color: {{ $product->category->color ?? '#0d6efd' }}; color: white;">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            @if($product->isLowStock())
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation-triangle"></i> Stock Bajo
                                </span>
                            @endif
                        </div>
                    </div>
                    <span class="badge stock-badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }} fs-6" data-product-id="{{ $product->id }}">
                        {{ $product->stock }}
                    </span>
                </div>
                
                <div class="mb-3">
                    <div class="row g-2">
                        @if(auth()->user()->canAccessSensitiveData())
                            <div class="col-6">
                                <small class="text-muted d-block">Precio Compra</small>
                                <span class="fw-semibold">@gs($product->purchase_price)</span>
                            </div>
                        @endif
                        <div class="col-6">
                            <small class="text-muted d-block">Precio Venta</small>
                            <span class="fw-semibold text-success">@gs($product->sale_price)</span>
                        </div>
                    </div>
                    @if(auth()->user()->canAccessSensitiveData())
                        <div class="mt-2">
                            <small class="text-muted d-block">Ganancia</small>
                            <span class="fw-bold text-success">@gs($product->sale_price - $product->purchase_price)</span>
                        </div>
                    @endif
                </div>
                
                <form action="{{ route('cart.add') }}" method="POST" class="mb-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="input-group">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                               class="form-control form-control-sm" placeholder="Cantidad">
                        <button type="submit" class="btn btn-success btn-sm" {{ $product->stock == 0 ? 'disabled' : '' }}>
                            <i class="fas fa-cart-plus"></i> Agregar
                        </button>
                    </div>
                </form>
                
                     <div class="d-flex gap-1">
                         <a href="{{ route('products.show', $product) }}" class="btn btn-outline-info btn-sm flex-fill" title="Ver detalles">
                             <i class="fas fa-eye"></i>
                         </a>
                         @if(auth()->user()->hasPermission('edit_products') || auth()->user()->canAccessSensitiveData())
                             <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning btn-sm flex-fill" title="Editar">
                                 <i class="fas fa-edit"></i>
                             </a>
                             <button type="button" 
                                     class="btn btn-outline-success btn-sm flex-fill" 
                                     title="Actualizar stock rápido"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#quickStockModal{{ $product->id }}">
                                 <i class="fas fa-boxes"></i>
                             </button>
                         @endif
                     </div>
                     
                     <!-- Modal Quick Stock Update -->
                     @if(auth()->user()->hasPermission('edit_products') || auth()->user()->canAccessSensitiveData())
                     <div class="modal fade" id="quickStockModal{{ $product->id }}" tabindex="-1">
                         <div class="modal-dialog modal-sm">
                             <div class="modal-content">
                                 <div class="modal-header">
                                     <h6 class="modal-title">Actualizar Stock: {{ $product->name }}</h6>
                                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                 </div>
                                 <div class="modal-body">
                                     <p class="small text-muted mb-3">Stock actual: <strong>{{ $product->stock }}</strong></p>
                                     <div class="btn-group w-100 mb-3" role="group">
                                         <input type="radio" class="btn-check" name="action{{ $product->id }}" id="set{{ $product->id }}" value="set" checked>
                                         <label class="btn btn-outline-primary btn-sm" for="set{{ $product->id }}">Establecer</label>
                                         
                                         <input type="radio" class="btn-check" name="action{{ $product->id }}" id="add{{ $product->id }}" value="add">
                                         <label class="btn btn-outline-success btn-sm" for="add{{ $product->id }}">Sumar</label>
                                         
                                         <input type="radio" class="btn-check" name="action{{ $product->id }}" id="subtract{{ $product->id }}" value="subtract">
                                         <label class="btn btn-outline-danger btn-sm" for="subtract{{ $product->id }}">Restar</label>
                                     </div>
                                     <div class="input-group">
                                         <input type="number" 
                                                class="form-control form-control-sm" 
                                                id="stockValue{{ $product->id }}" 
                                                value="0" 
                                                min="0"
                                                autofocus>
                                         <button class="btn btn-primary btn-sm" 
                                                 onclick="updateStock({{ $product->id }})">
                                             <i class="fas fa-save"></i>
                                         </button>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay productos registrados</h5>
                <p class="text-muted">Comienza agregando tu primer producto al sistema.</p>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Agregar Producto
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

<!-- Paginación Compacta -->
@if($products->hasPages())
<div class="mt-3">
    {{ $products->links('vendor.pagination.bootstrap-5') }}
</div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filtro por stock
    const stockFilter = document.getElementById('stockFilter');
    const productCards = document.querySelectorAll('.product-card');
    
    stockFilter.addEventListener('change', function() {
        const filter = this.value;
        
        productCards.forEach(card => {
            const stock = parseInt(card.dataset.stock);
            let show = true;
            
            switch(filter) {
                case 'low':
                    show = stock <= 10;
                    break;
                case 'medium':
                    show = stock > 10 && stock <= 50;
                    break;
                case 'high':
                    show = stock > 50;
                    break;
                default:
                    show = true;
            }
            
            card.style.display = show ? 'block' : 'none';
        });
    });
    
    // Animación de hover en las cards
    const productItems = document.querySelectorAll('.product-item');
    productItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});

function updateStock(productId) {
    const stockValue = parseInt(document.getElementById('stockValue' + productId).value);
    const action = document.querySelector('input[name="action' + productId + '"]:checked').value;
    
    if (isNaN(stockValue) || stockValue < 0) {
        alert('Por favor ingresa un valor válido');
        return;
    }
    
    fetch(`/quick-action/products/${productId}/stock`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            stock: stockValue,
            action: action
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Actualizar el badge de stock en la tarjeta
            const stockBadge = document.querySelector(`[data-product-id="${productId}"] .stock-badge`);
            if (stockBadge) {
                stockBadge.textContent = data.new_stock;
                stockBadge.className = 'badge bg-' + (data.new_stock > 10 ? 'success' : (data.new_stock > 0 ? 'warning' : 'danger')) + ' fs-6';
            }
            
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('quickStockModal' + productId));
            if (modal) modal.hide();
            
            // Mostrar mensaje de éxito
            alert('Stock actualizado correctamente: ' + data.new_stock);
            
            // Recargar página para actualizar todo
            setTimeout(() => location.reload(), 500);
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al actualizar el stock');
    });
}
</script>
@endsection