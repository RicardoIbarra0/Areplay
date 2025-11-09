@extends('layouts.app')

@section('title', 'Carrito de Compras')
@section('page-title', 'Carrito de Compras')
@section('page-description', 'Revisa y finaliza tu compra')

@section('content')
<!-- Selección de Cliente -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <form id="customer-form" action="{{ route('cart.setCustomer') }}" method="POST">
                            @csrf
                            <label class="form-label fw-semibold mb-2">
                                <i class="fas fa-user me-2"></i>Seleccionar Cliente
                            </label>
                            <div class="input-group">
                                <select name="customer_id" id="customer_id" class="form-select" required>
                                    <option value="">Seleccione un cliente</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ session('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                            @if($customer->ci)
                                                - CI: {{ $customer->ci }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check me-1"></i> Seleccionar
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        @if(session('customer_id'))
                            <div class="alert alert-success mb-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-check fa-2x text-success me-3"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Cliente Actual</h6>
                                        <p class="mb-0">{{ session('customer_name') }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div>
                                        <small class="mb-0">Debes seleccionar un cliente para finalizar la compra</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('cart') && count(session('cart')) > 0)
<!-- Carrito con Productos -->
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Productos en el Carrito</h5>
                    <span class="badge bg-primary fs-6">{{ count(session('cart')) }} productos</span>
                </div>
            </div>
            <div class="card-body p-0">
                <form action="{{ route('cart.update') }}" method="POST" id="cart-form">
                    @csrf
                    @method('PUT')
                    
                    @foreach(session('cart') as $id => $details)
                    <div class="cart-item border-bottom p-3" data-product-id="{{ $id }}">
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-gradient rounded-3 p-2 me-3">
                                        <i class="fas fa-box text-white"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold">{{ $details['name'] }}</h6>
                                        <small class="text-muted">ID: {{ $id }}</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label small">Cantidad</label>
                                <input type="number" 
                                       name="cart[{{ $id }}][quantity]" 
                                       value="{{ $details['quantity'] }}" 
                                       min="1" 
                                       class="form-control form-control-sm quantity-input"
                                       data-product-id="{{ $id }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label small">Precio Unitario</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Gs</span>
                                    <input type="number" 
                                           name="cart[{{ $id }}][new_price]" 
                                           value="{{ $details['price'] }}" 
                                           min="0" 
                                           step="1"
                                           class="form-control price-input"
                                           data-product-id="{{ $id }}">
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <label class="form-label small">Total</label>
                                <div class="fw-bold text-success" id="total-{{ $id }}">
                                    @gs($details['quantity'] * $details['price'])
                                </div>
                            </div>
                            
                            <div class="col-md-2">
                                <button type="button" 
                                        class="btn btn-outline-danger btn-sm remove-item"
                                        data-product-id="{{ $id }}"
                                        data-product-name="{{ $details['name'] }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </form>
            </div>
        </div>
        
        <!-- Acciones del Carrito -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" form="cart-form" class="btn btn-primary">
                        <i class="fas fa-sync me-1"></i> Actualizar Carrito
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-1"></i> Seguir Comprando
                    </a>
                    <form action="{{ route('cart.clear') }}" method="GET" class="d-inline">
                        <button type="submit" class="btn btn-outline-warning" onclick="return confirm('¿Estás seguro de vaciar el carrito?')">
                            <i class="fas fa-trash me-1"></i> Vaciar Carrito
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Resumen de Compra -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
            <div class="card-header bg-primary text-white" style="background-color: var(--primary-color) !important;">
                <h5 class="mb-0">
                    <i class="fas fa-receipt me-2"></i> Resumen de Compra
                </h5>
            </div>
            <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <span id="subtotal">@gs(0.00)</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Descuento:</span>
                            <div class="d-flex align-items-center">
                                <input type="number" 
                                       id="discount-input" 
                                       class="form-control form-control-sm me-2" 
                                       style="width: 80px;" 
                                       min="0" 
                                       max="100" 
                                       step="0.01" 
                                       placeholder="0">
                                <span class="text-muted small">%</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Descuento:</span>
                            <span class="text-success" id="discount-amount">@gs(-0.00)</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total:</span>
                            <span id="grand-total" class="text-primary">@gs(0.00)</span>
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-bold">Método de pago</label>
                            <div class="btn-group w-100" role="group" aria-label="Método de pago">
                                <input type="radio" class="btn-check payment-method-radio" name="payment_method" id="pm-efectivo" value="efectivo" checked>
                                <label class="btn btn-outline-success" for="pm-efectivo">
                                    <i class="fas fa-money-bill-wave me-1"></i> Efectivo
                                </label>

                                <input type="radio" class="btn-check payment-method-radio" name="payment_method" id="pm-tarjeta" value="tarjeta">
                                <label class="btn btn-outline-primary" for="pm-tarjeta">
                                    <i class="fas fa-credit-card me-1"></i> Tarjeta
                                </label>

                                <input type="radio" class="btn-check payment-method-radio" name="payment_method" id="pm-transferencia" value="transferencia">
                                <label class="btn btn-outline-info" for="pm-transferencia">
                                    <i class="fas fa-building-columns me-1"></i> Transferencia
                                </label>
                            </div>
                        </div>
                    </div>
                
                @if(session('customer_id'))
                    <form action="{{ route('cart.confirm') }}" method="POST" id="checkout-form">
                        @csrf
                        <input type="hidden" name="payment_method" id="payment_method_input" value="efectivo">
                        <input type="hidden" name="discount_percentage" id="discount_percentage_input" value="0">
                        <!-- Incluir todos los datos del carrito en el formulario -->
                        @foreach(session('cart') as $id => $details)
                            <input type="hidden" name="cart[{{ $id }}][product_id]" value="{{ $id }}">
                            <input type="hidden" name="cart[{{ $id }}][quantity]" id="hidden_quantity_{{ $id }}" value="{{ $details['quantity'] }}">
                            <input type="hidden" name="cart[{{ $id }}][new_price]" id="hidden_price_{{ $id }}" value="{{ $details['price'] }}">
                        @endforeach
                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            <i class="fas fa-credit-card me-2"></i> Finalizar Compra
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Selecciona un cliente para continuar
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@else
<!-- Carrito Vacío -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-4"></i>
                <h4 class="text-muted mb-3">Tu carrito está vacío</h4>
                <p class="text-muted mb-4">Agrega algunos productos para comenzar tu compra</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i> Ir a Productos
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function formatGs(value) {
            const n = Math.round(parseFloat(value) || 0);
            return new Intl.NumberFormat('es-PY').format(n) + ' Gs';
        }
        // Calcular totales iniciales
        calculateTotals();
        
        // Sincronizar método de pago - usar eventos tanto click como change
        const paymentMethodInput = document.getElementById('payment_method_input');
        const paymentRadios = document.querySelectorAll('.payment-method-radio');
        
        // Función para actualizar el método de pago
        function updatePaymentMethod(value) {
            if (paymentMethodInput) {
                paymentMethodInput.value = value;
                console.log('✅ Método de pago actualizado a:', value);
                
                // Actualizar visualmente los botones
                paymentRadios.forEach(radio => {
                    const label = document.querySelector(`label[for="${radio.id}"]`);
                    if (radio.value === value) {
                        radio.checked = true;
                        if (label) {
                            label.classList.remove('btn-outline-success', 'btn-outline-primary', 'btn-outline-info');
                            label.classList.add(radio.id === 'pm-efectivo' ? 'btn-success' : 
                                             radio.id === 'pm-tarjeta' ? 'btn-primary' : 'btn-info');
                        }
                    } else {
                        radio.checked = false;
                        if (label) {
                            label.classList.remove('btn-success', 'btn-primary', 'btn-info');
                            label.classList.add(radio.id === 'pm-efectivo' ? 'btn-outline-success' : 
                                             radio.id === 'pm-tarjeta' ? 'btn-outline-primary' : 'btn-outline-info');
                        }
                    }
                });
            }
        }
        
        if (paymentMethodInput) {
            // Establecer valor inicial
            const checkedRadio = document.querySelector('.payment-method-radio:checked');
            if (checkedRadio) {
                updatePaymentMethod(checkedRadio.value);
            }
            
            // Sincronizar cuando cambia el método de pago - múltiples eventos
            paymentRadios.forEach(radio => {
                // Evento change (estándar)
                radio.addEventListener('change', function() {
                    updatePaymentMethod(this.value);
                });
                
                // Evento click (backup)
                radio.addEventListener('click', function() {
                    updatePaymentMethod(this.value);
                });
                
                // También en el label
                const label = document.querySelector(`label[for="${radio.id}"]`);
                if (label) {
                    label.addEventListener('click', function(e) {
                        e.preventDefault();
                        radio.checked = true;
                        updatePaymentMethod(radio.value);
                    });
                }
            });
        }
        
        // Sincronizar descuento y precios actualizados antes de enviar el formulario
        const checkoutForm = document.getElementById('checkout-form');
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function(e) {
                console.log('📤 Formulario de checkout iniciado');
                
                // Verificar que hay productos en el carrito
                const cartItems = document.querySelectorAll('.cart-item');
                if (cartItems.length === 0) {
                    e.preventDefault();
                    alert('⚠️ El carrito está vacío. Agrega productos antes de finalizar la compra.');
                    console.error('Carrito vacío');
                    return false;
                }
                console.log(`✅ Carrito tiene ${cartItems.length} productos`);
                
                // Actualizar método de pago (crítico)
                const selectedPaymentMethod = document.querySelector('.payment-method-radio:checked');
                if (!selectedPaymentMethod) {
                    e.preventDefault();
                    alert('⚠️ Por favor, selecciona un método de pago.');
                    console.error('No hay método de pago seleccionado');
                    return false;
                }
                
                if (paymentMethodInput) {
                    paymentMethodInput.value = selectedPaymentMethod.value;
                    console.log('✅ Método de pago final:', paymentMethodInput.value);
                } else {
                    e.preventDefault();
                    alert('⚠️ Error: No se pudo establecer el método de pago.');
                    console.error('Input de método de pago no encontrado');
                    return false;
                }
                
                // Actualizar descuento
                const discountInput = document.getElementById('discount-input');
                const discountPercentageInput = document.getElementById('discount_percentage_input');
                if (discountInput && discountPercentageInput) {
                    const discountPercentage = parseFloat(discountInput.value) || 0;
                    discountPercentageInput.value = discountPercentage;
                    console.log('✅ Descuento aplicado:', discountPercentage + '%');
                }
                
                // Actualizar todos los precios y cantidades ocultos con los valores actuales del formulario
                let itemsUpdated = 0;
                document.querySelectorAll('.cart-item').forEach(item => {
                    const productId = item.dataset.productId;
                    const quantityInput = document.querySelector(`input[name="cart[${productId}][quantity]"]`);
                    const priceInput = document.querySelector(`input[name="cart[${productId}][new_price]"]`);
                    const hiddenQuantity = document.getElementById(`hidden_quantity_${productId}`);
                    const hiddenPrice = document.getElementById(`hidden_price_${productId}`);
                    const hiddenProductId = document.querySelector(`input[name="cart[${productId}][product_id]"]`);
                    
                    // Asegurar que product_id esté presente
                    if (!hiddenProductId) {
                        const productIdInput = document.createElement('input');
                        productIdInput.type = 'hidden';
                        productIdInput.name = `cart[${productId}][product_id]`;
                        productIdInput.value = productId;
                        checkoutForm.appendChild(productIdInput);
                    } else {
                        hiddenProductId.value = productId;
                    }
                    
                    if (quantityInput && hiddenQuantity) {
                        hiddenQuantity.value = quantityInput.value;
                        itemsUpdated++;
                    }
                    if (priceInput && hiddenPrice) {
                        hiddenPrice.value = priceInput.value;
                    }
                });
                console.log(`✅ ${itemsUpdated} items actualizados en el formulario`);
                
                // Validar datos críticos antes de enviar
                const finalPaymentMethod = paymentMethodInput.value;
                if (!finalPaymentMethod || finalPaymentMethod.trim() === '') {
                    e.preventDefault();
                    alert('⚠️ Error: Método de pago no válido.');
                    console.error('Método de pago vacío');
                    return false;
                }
                
                // Mostrar loading y enviar
                const submitButton = checkoutForm.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Procesando venta...';
                }
                
                // Preparar datos para envío
                const formData = {
                    payment_method: finalPaymentMethod,
                    discount: discountPercentageInput ? discountPercentageInput.value : 0,
                    items: itemsUpdated
                };
                
                console.log('📤 Enviando formulario con:', formData);
                
                // Mostrar en consola todos los datos del formulario para debugging
                const formDataObj = new FormData(checkoutForm);
                console.log('📋 Datos del formulario:', Object.fromEntries(formDataObj));
                
                // NO prevenir el envío - dejar que el formulario se envíe normalmente
                // El return true es implícito, pero lo dejamos explícito
                return true;
            });
        } else {
            console.error('❌ Formulario de checkout no encontrado');
        }

        // Event listeners para cambios en cantidad y precio
        document.querySelectorAll('.quantity-input, .price-input').forEach(input => {
            input.addEventListener('input', function() {
                updateProductTotal(this);
                calculateTotals();
            });
        });
        
        // Event listener para descuento
        const discountInput = document.getElementById('discount-input');
        if (discountInput) {
            discountInput.addEventListener('input', function() {
                calculateTotals();
            });
        }
        
        // Event listener para eliminar productos
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.productId;
                const productName = this.dataset.productName;
                
                if (confirm(`¿Estás seguro de eliminar "${productName}" del carrito?`)) {
                    window.location.href = `{{ url('remove-from-cart') }}/${productId}`;
                }
            });
        });
        
        function updateProductTotal(input) {
            const productId = input.dataset.productId;
            const quantity = document.querySelector(`input[name="cart[${productId}][quantity]"]`).value;
            const price = document.querySelector(`input[name="cart[${productId}][new_price]"]`).value;
            const total = quantity * price;
            
            document.getElementById(`total-${productId}`).textContent = formatGs(total);
        }
        
        function calculateTotals() {
            let subtotal = 0;
            
            document.querySelectorAll('.cart-item').forEach(item => {
                const productId = item.dataset.productId;
                const quantity = parseFloat(document.querySelector(`input[name="cart[${productId}][quantity]"]`).value) || 0;
                const price = parseFloat(document.querySelector(`input[name="cart[${productId}][new_price]"]`).value) || 0;
                subtotal += quantity * price;
            });
            
            // Calcular descuento
            const discountPercentage = parseFloat(document.getElementById('discount-input').value) || 0;
            const discountAmount = (subtotal * discountPercentage) / 100;
            const grandTotal = subtotal - discountAmount;
            
            // Actualizar la interfaz
            document.getElementById('subtotal').textContent = formatGs(subtotal);
            document.getElementById('discount-amount').textContent = formatGs(-discountAmount);
            document.getElementById('grand-total').textContent = formatGs(grandTotal);
        }
        
        // Animación de hover en items del carrito
        document.querySelectorAll('.cart-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
                this.style.transition = 'background-color 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = 'transparent';
            });
        });
    });
    
    // Manejar selección de cliente - permitir envío normal del formulario
    // El formulario se enviará normalmente y redirigirá al carrito con el cliente seleccionado
</script>
@endsection