@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header del Dashboard -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 fw-bold">Dashboard</h1>
                    <p class="text-muted mb-0">Bienvenido al sistema de ventas AREPLAY</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('export.sales') }}" class="btn btn-outline-primary btn-sm" target="_blank">
                        <i class="fas fa-file-excel me-1"></i> Exportar Ventas
                    </a>
                    <a href="{{ route('products.create') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-plus me-1"></i> Nuevo Producto
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-shopping-cart me-1"></i> Nueva Venta
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Métricas Principales -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-gradient rounded-3 p-3">
                                <i class="fas fa-dollar-sign text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Ventas Hoy</div>
                            <div class="h4 mb-0">@gs($ventasHoy)</div>
                            @if(isset($cambioVentas))
                            <div class="small {{ $cambioVentas >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-arrow-{{ $cambioVentas >= 0 ? 'up' : 'down' }} me-1"></i> 
                                {{ $cambioVentas >= 0 ? '+' : '' }}{{ number_format($cambioVentas, 1) }}% vs ayer
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(auth()->user()->canAccessSensitiveData())
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-gradient rounded-3 p-3">
                                    <i class="fas fa-chart-line text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small">Ganancia Hoy</div>
                                <div class="h4 mb-0">@gs($gananciaHoy)</div>
                                @if(isset($cambioGanancia))
                                <div class="small {{ $cambioGanancia >= 0 ? 'text-success' : 'text-danger' }}">
                                    <i class="fas fa-arrow-{{ $cambioGanancia >= 0 ? 'up' : 'down' }} me-1"></i> 
                                    {{ $cambioGanancia >= 0 ? '+' : '' }}{{ number_format($cambioGanancia, 1) }}% vs ayer
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-gradient rounded-3 p-3">
                                <i class="fas fa-boxes text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Productos</div>
                            <div class="h4 mb-0">{{ $totalProductos }}</div>
                            @if($productosBajoStock > 0)
                            <div class="text-danger small">
                                <i class="fas fa-exclamation-triangle me-1"></i> {{ $productosBajoStock }} bajo stock
                            </div>
                            @else
                            <div class="text-success small">
                                <i class="fas fa-check-circle me-1"></i> Todo OK
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-gradient rounded-3 p-3">
                                <i class="fas fa-users text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Clientes</div>
                            <div class="h4 mb-0">{{ $totalClientes }}</div>
                            <div class="text-muted small">
                                <i class="fas fa-users me-1"></i> Total registrados
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acordeón de Secciones -->
    <div class="row">
        <div class="col-12">
            <div class="accordion accordion-flush" id="dashboardAccordion">
                <!-- Gráficos -->
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="headingGraphs">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGraphs" aria-expanded="false" aria-controls="collapseGraphs">
                            <i class="fas fa-chart-line me-2"></i> <strong>Gráficos y Estadísticas</strong>
                        </button>
                    </h2>
                    <div id="collapseGraphs" class="accordion-collapse collapse" aria-labelledby="headingGraphs" data-bs-parent="#dashboardAccordion">
                        <div class="accordion-body p-0">
                            <div class="row g-0">
                                <!-- Gráfico de Ventas -->
                                <div class="col-xl-8">
                                    <div class="card border-0 h-100">
                                        <div class="card-header bg-white border-0 pb-0">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h5 class="card-title mb-0">Ventas por Período</h5>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <input type="radio" class="btn-check" name="period" id="period7d" checked>
                                                    <label class="btn btn-outline-primary" for="period7d">7 días</label>
                                                    
                                                    <input type="radio" class="btn-check" name="period" id="period30d">
                                                    <label class="btn btn-outline-primary" for="period30d">30 días</label>
                                                    
                                                    <input type="radio" class="btn-check" name="period" id="period90d">
                                                    <label class="btn btn-outline-primary" for="period90d">90 días</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="salesChart" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gráfico de Métodos de Pago -->
                                <div class="col-xl-4">
                                    <div class="card border-0 h-100">
                                        <div class="card-header bg-white border-0">
                                            <h5 class="card-title mb-0">Métodos de Pago</h5>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="paymentMethodChart" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Productos Más Vendidos -->
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="headingTopProducts">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTopProducts" aria-expanded="false" aria-controls="collapseTopProducts">
                            <i class="fas fa-star me-2"></i> <strong>Productos Más Vendidos</strong>
                            <span class="badge bg-primary ms-2">{{ $productosMasVendidos->count() }}</span>
                        </button>
                    </h2>
                    <div id="collapseTopProducts" class="accordion-collapse collapse" aria-labelledby="headingTopProducts" data-bs-parent="#dashboardAccordion">
                        <div class="accordion-body">
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        @foreach($productosMasVendidos as $index => $producto)
                                        <div class="list-group-item border-0 px-0">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <span class="text-white fw-bold">{{ $index + 1 }}</span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <div class="fw-semibold">{{ $producto->name }}</div>
                                                    <div class="text-muted small">{{ $producto->total_vendido }} unidades</div>
                                                </div>
                                                <div class="text-end">
                                                    <div class="fw-semibold text-success">@gs($producto->total_ventas)</div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alertas de Stock Bajo -->
                @if(isset($productosBajoStockList) && $productosBajoStockList->count() > 0)
                <div class="accordion-item border-0 shadow-sm mb-3 border-warning">
                    <h2 class="accordion-header" id="headingLowStock">
                        <button class="accordion-button collapsed text-warning" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLowStock" aria-expanded="false" aria-controls="collapseLowStock">
                            <i class="fas fa-exclamation-triangle me-2"></i> <strong>Productos con Stock Bajo</strong>
                            <span class="badge bg-warning text-dark ms-2">{{ $productosBajoStockList->count() }}</span>
                        </button>
                    </h2>
                    <div id="collapseLowStock" class="accordion-collapse collapse" aria-labelledby="headingLowStock" data-bs-parent="#dashboardAccordion">
                        <div class="accordion-body">
                            <div class="card border-0">
                                <div class="card-header bg-warning bg-opacity-10 border-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0 text-warning">Productos que requieren atención</h6>
                                        <a href="{{ route('products.index', ['stock_filter' => 'low']) }}" class="btn btn-warning btn-sm">
                                            Ver Todos
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Categoría</th>
                                                    <th>Stock Actual</th>
                                                    <th>Stock Mínimo</th>
                                                    <th>Estado</th>
                                                    <th>Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($productosBajoStockList->take(5) as $producto)
                                                <tr>
                                                    <td class="fw-bold">{{ $producto->name }}</td>
                                                    <td>
                                                        @if($producto->category)
                                                            <span class="badge" style="background-color: {{ $producto->category->color }};">
                                                                {{ $producto->category->name }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">Sin categoría</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger">{{ $producto->stock }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $producto->minimum_stock }}</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $porcentaje = $producto->minimum_stock > 0 
                                                                ? ($producto->stock / $producto->minimum_stock) * 100 
                                                                : 0;
                                                        @endphp
                                                        @if($producto->stock == 0)
                                                            <span class="badge bg-danger">Sin Stock</span>
                                                        @elseif($porcentaje <= 50)
                                                            <span class="badge bg-danger">Crítico</span>
                                                        @else
                                                            <span class="badge bg-warning">Bajo</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('products.edit', $producto) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-edit"></i> Editar
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Top Clientes -->
                @if(isset($topClientes) && $topClientes->count() > 0)
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="headingTopClients">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTopClients" aria-expanded="false" aria-controls="collapseTopClients">
                            <i class="fas fa-users me-2"></i> <strong>Top Clientes (30 días)</strong>
                            <span class="badge bg-info ms-2">{{ $topClientes->count() }}</span>
                        </button>
                    </h2>
                    <div id="collapseTopClients" class="accordion-collapse collapse" aria-labelledby="headingTopClients" data-bs-parent="#dashboardAccordion">
                        <div class="accordion-body">
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        @foreach($topClientes as $index => $cliente)
                                        <div class="list-group-item border-0 px-0">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="bg-info bg-gradient rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <span class="text-white fw-bold">{{ $index + 1 }}</span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <div class="fw-semibold">{{ $cliente->name }}</div>
                                                    <div class="text-muted small">{{ $cliente->total_compras ?? 0 }} compras</div>
                                                </div>
                                                <div class="text-end">
                                                    <div class="fw-semibold text-success">@gs($cliente->total_comprado ?? 0)</div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Ventas Recientes -->
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h2 class="accordion-header" id="headingRecentSales">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRecentSales" aria-expanded="false" aria-controls="collapseRecentSales">
                            <i class="fas fa-clock me-2"></i> <strong>Ventas Recientes</strong>
                            <span class="badge bg-success ms-2">{{ $ventasRecientes->count() }}</span>
                        </button>
                    </h2>
                    <div id="collapseRecentSales" class="accordion-collapse collapse" aria-labelledby="headingRecentSales" data-bs-parent="#dashboardAccordion">
                        <div class="accordion-body">
                            <div class="card border-0">
                                <div class="card-header bg-white border-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">Últimas ventas registradas</h6>
                                        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">
                                            Ver Todas
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Cliente</th>
                                                    <th>Producto</th>
                                                    <th>Cantidad</th>
                                                    <th>Total</th>
                                                    <th>Fecha</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($ventasRecientes as $venta)
                                                <tr>
                                                    <td class="fw-semibold">#{{ $venta->id }}</td>
                                                    <td>{{ $venta->customer->name ?? 'N/A' }}</td>
                                                    <td>{{ $venta->product->name }}</td>
                                                    <td>{{ $venta->quantity }}</td>
                                                    <td class="fw-semibold text-success">@gs($venta->total_price)</td>
                                                    <td>{{ $venta->sold_at->format('d/m/Y H:i') }}</td>
                                                    <td>
                                                        <span class="badge bg-success">Completada</span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts para gráficos -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Datos reales del backend
    const ventasPorDia = @json($ventasPorDia);
    
    // Gráfico de ventas (línea)
    const ctx = document.getElementById('salesChart');
    let salesChart = null;
    
    function createSalesChart(data) {
        // Preparar datos para el gráfico
        const labels = data.map(item => {
            const fecha = new Date(item.fecha);
            return fecha.toLocaleDateString('es-ES', { weekday: 'short', day: 'numeric' });
        });
        const ventas = data.map(item => parseFloat(item.ventas || 0));
        
        if (salesChart) {
            salesChart.destroy();
        }
        
        salesChart = new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: labels.length > 0 ? labels : ['Sin datos'],
                datasets: [{
                    label: 'Ventas',
                    data: ventas.length > 0 ? ventas : [0],
                    borderColor: 'rgb(13, 110, 253)',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointBackgroundColor: 'rgb(13, 110, 253)',
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Ventas: ' + new Intl.NumberFormat('es-PY', {
                                    style: 'currency',
                                    currency: 'PYG',
                                    minimumFractionDigits: 0
                                }).format(context.parsed.y).replace('PYG', 'Gs');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        },
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('es-PY', {
                                    style: 'currency',
                                    currency: 'PYG',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0
                                }).format(value).replace('PYG', 'Gs');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    if (ctx) {
        // Crear gráfico inicial con datos por defecto
        createSalesChart(ventasPorDia);
    }
    
    // Gráfico de métodos de pago (doughnut)
    const paymentCtx = document.getElementById('paymentMethodChart');
    if (paymentCtx) {
        // Obtener datos de métodos de pago
        fetch('{{ route("dashboard.payment-methods") }}')
            .then(response => response.json())
            .then(data => {
                new Chart(paymentCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: data.labels || ['Efectivo', 'Tarjeta', 'Transferencia'],
                        datasets: [{
                            data: data.values || [60, 30, 10],
                            backgroundColor: [
                                'rgb(13, 110, 253)',
                                'rgb(25, 135, 84)',
                                'rgb(255, 193, 7)'
                            ],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            })
            .catch(() => {
                // Datos por defecto si falla
                new Chart(paymentCtx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Efectivo', 'Tarjeta', 'Transferencia'],
                        datasets: [{
                            data: [60, 30, 10],
                            backgroundColor: [
                                'rgb(13, 110, 253)',
                                'rgb(25, 135, 84)',
                                'rgb(255, 193, 7)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            });
    }
    
    // Cambiar período del gráfico
    if (ctx) {
        document.querySelectorAll('input[name="period"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const days = this.id === 'period7d' ? 7 : (this.id === 'period30d' ? 30 : 90);
                
                // Ocultar el canvas temporalmente y mostrar indicador de carga
                const chartContainer = ctx.parentElement;
                const originalDisplay = ctx.style.display;
                ctx.style.display = 'none';
                
                let loadingIndicator = chartContainer.querySelector('.loading-indicator');
                if (!loadingIndicator) {
                    loadingIndicator = document.createElement('div');
                    loadingIndicator.className = 'loading-indicator text-center py-3';
                    chartContainer.appendChild(loadingIndicator);
                }
                loadingIndicator.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Cargando datos...';
                loadingIndicator.style.display = 'block';
                
                // Obtener datos para el período seleccionado
                fetch(`{{ route('dashboard.sales-by-period') }}?days=${days}`)
                    .then(response => response.json())
                    .then(data => {
                        // Actualizar gráfico con nuevos datos
                        createSalesChart(data);
                        // Restaurar visibilidad del canvas y ocultar indicador
                        ctx.style.display = originalDisplay;
                        loadingIndicator.style.display = 'none';
                    })
                    .catch(error => {
                        console.error('Error al cargar datos:', error);
                        loadingIndicator.innerHTML = '<div class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Error al cargar los datos</div>';
                        ctx.style.display = originalDisplay;
                    });
            });
        });
    }
    
    // Manejar estado de los acordeones (guardar en localStorage)
    const accordionItems = document.querySelectorAll('.accordion-collapse');
    
    accordionItems.forEach(item => {
        const itemId = item.id;
        
        // Restaurar estado guardado
        const savedState = localStorage.getItem(`accordion_${itemId}`);
        if (savedState === 'true') {
            const bsCollapse = new bootstrap.Collapse(item, {
                toggle: false
            });
            bsCollapse.show();
        }
        
        // Guardar estado cuando cambia
        item.addEventListener('shown.bs.collapse', function() {
            localStorage.setItem(`accordion_${itemId}`, 'true');
        });
        
        item.addEventListener('hidden.bs.collapse', function() {
            localStorage.setItem(`accordion_${itemId}`, 'false');
        });
    });
    
    // Expandir automáticamente la sección de alertas de stock bajo si hay productos
    @if(isset($productosBajoStockList) && $productosBajoStockList->count() > 0)
    const lowStockSection = document.getElementById('collapseLowStock');
    if (lowStockSection) {
        const savedState = localStorage.getItem('accordion_collapseLowStock');
        if (savedState !== 'false') {
            // Expandir si no está guardado como cerrado
            const bsCollapse = new bootstrap.Collapse(lowStockSection, {
                toggle: false
            });
            bsCollapse.show();
        }
    }
    @endif
});
</script>

<style>
.accordion-button {
    font-size: 1rem;
    padding: 1rem 1.25rem;
}

.accordion-button:not(.collapsed) {
    background-color: rgba(13, 110, 253, 0.05);
    color: var(--primary-color);
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.accordion-item {
    border-radius: 0.5rem;
    overflow: hidden;
}

.accordion-body {
    padding: 1.5rem;
}

@media (max-width: 768px) {
    .accordion-button {
        font-size: 0.9rem;
        padding: 0.75rem 1rem;
    }
    
    .accordion-body {
        padding: 1rem;
    }
}
</style>
@endsection
