@php
    use Carbon\Carbon;
@endphp
@extends('layouts.app')

@section('title', 'Reportes de Ventas')
@section('page-title', 'Reportes y Análisis')
@section('page-description', 'Análisis detallado de ventas y rendimiento del negocio')

@section('content')
<!-- Filtros de Fecha -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i> Filtros de Reporte
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('export.sales', request()->only(['start_date', 'end_date'])) }}" 
                           class="btn btn-success btn-sm" target="_blank">
                            <i class="fas fa-file-excel me-1"></i> Exportar a Excel
                        </a>
                        <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#filtroFechas">
                            <i class="fas fa-calendar-alt me-1"></i> Filtro por Fecha
                        </button>
                    </div>
                </div>
                
                <div id="filtroFechas" class="collapse">
                    <form action="{{ route('reports.index') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Fecha de Inicio</label>
                                <input type="date" class="form-control" name="start_date" value="{{ request()->input('start_date', $fechaInicio->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">Fecha de Fin</label>
                                <input type="date" class="form-control" name="end_date" value="{{ request()->input('end_date', $fechaFin->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-1"></i> Aplicar Filtro
                                </button>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-times me-1"></i> Limpiar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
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
                        <div class="bg-info bg-gradient rounded-3 p-3">
                            <i class="fas fa-calendar-day text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Ventas Hoy</div>
                        <div class="h4 mb-0">@gs($ventasHoy)</div>
                        <div class="text-muted small">Ganancia: @gs($gananciaHoy)</div>
                        @if ($ventasAyer > 0)
                            @php
                                $porcentajeDia = (($ventasHoy - $ventasAyer) / $ventasAyer) * 100;
                            @endphp
                            <div class="text-{{ $porcentajeDia > 0 ? 'success' : 'danger' }} small">
                                <i class="fas fa-arrow-{{ $porcentajeDia > 0 ? 'up' : 'down' }} me-1"></i>
                                {{ number_format($porcentajeDia, 1) }}% vs ayer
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
                        <div class="bg-success bg-gradient rounded-3 p-3">
                            <i class="fas fa-calendar-week text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Ventas Esta Semana</div>
                        <div class="h4 mb-0">@gs($ventasSemana)</div>
                        <div class="text-muted small">Ganancia: @gs($gananciaSemana)</div>
                        @if ($ventasSemanaAnterior > 0)
                            @php
                                $porcentajeSemana = (($ventasSemana - $ventasSemanaAnterior) / $ventasSemanaAnterior) * 100;
                            @endphp
                            <div class="text-{{ $porcentajeSemana > 0 ? 'success' : 'danger' }} small">
                                <i class="fas fa-arrow-{{ $porcentajeSemana > 0 ? 'up' : 'down' }} me-1"></i>
                                {{ number_format($porcentajeSemana, 1) }}% vs semana pasada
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
                        <div class="bg-warning bg-gradient rounded-3 p-3">
                            <i class="fas fa-calendar-alt text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Ventas Este Mes</div>
                        <div class="h4 mb-0">@gs($ventasMes)</div>
                        <div class="text-muted small">Ganancia: @gs($gananciaMes)</div>
                        @if ($ventasMesAnterior > 0)
                            @php
                                $porcentajeMes = (($ventasMes - $ventasMesAnterior) / $ventasMesAnterior) * 100;
                            @endphp
                            <div class="text-{{ $porcentajeMes > 0 ? 'success' : 'danger' }} small">
                                <i class="fas fa-arrow-{{ $porcentajeMes > 0 ? 'up' : 'down' }} me-1"></i>
                                {{ number_format($porcentajeMes, 1) }}% vs mes pasado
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
                        <div class="bg-danger bg-gradient rounded-3 p-3">
                            <i class="fas fa-calendar text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="text-muted small">Ventas Este Año</div>
                        <div class="h4 mb-0">@gs($ventasAño)</div>
                        <div class="text-muted small">Ganancia: @gs($gananciaAño)</div>
                        @if ($ventasAñoAnterior > 0)
                            @php
                                $porcentajeAño = (($ventasAño - $ventasAñoAnterior) / $ventasAñoAnterior) * 100;
                            @endphp
                            <div class="text-{{ $porcentajeAño > 0 ? 'success' : 'danger' }} small">
                                <i class="fas fa-arrow-{{ $porcentajeAño > 0 ? 'up' : 'down' }} me-1"></i>
                                {{ number_format($porcentajeAño, 1) }}% vs año pasado
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráficos y Análisis -->
<div class="row mb-4">
    <div class="col-xl-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i> Tendencias de Ventas
                </h5>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h5 class="mb-0">
                    <i class="fas fa-boxes me-2"></i> Información de Stock
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Productos en Stock</span>
                        <span class="fw-bold fs-5">{{ $totalProductosStock }}</span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Valor Total</span>
                        <span class="fw-bold text-success">@gs($valorTotalStock)</span>
                    </div>
                </div>
                @php
                    $gananciaPotencialStock = 0;
                    foreach (\App\Models\Product::all() as $product) {
                        $gananciaPotencialStock += ($product->sale_price - $product->purchase_price) * $product->stock;
                    }
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Ganancia Potencial</span>
                        <span class="fw-bold text-primary">@gs($gananciaPotencialStock)</span>
                    </div>
                </div>
                
                <!-- Gráfico de Stock -->
                <div class="mt-4">
                    <canvas id="stockChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ventas Detalladas -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i> Ventas Detalladas
                    </h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary active" data-filter="all">Todas</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="today">Hoy</button>
                        <button type="button" class="btn btn-outline-primary" data-filter="week">Esta Semana</button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="accordion" id="ventasAccordion">
                    @php
                        $ventaNumero = 1;
                    @endphp
                    @foreach ($ventasAgrupadas as $ventaId => $ventas)
                        @php
                            $fechaVenta = $ventas[0]->sold_at;
                            $esHoy = $fechaVenta->isToday();
                            // Verificar si es de esta semana (lunes a domingo actual)
                            $inicioSemana = Carbon::now()->startOfWeek();
                            $finSemana = Carbon::now()->endOfWeek();
                            $esEstaSemana = $fechaVenta->between($inicioSemana, $finSemana);
                            // Asignar múltiples filtros: todas las ventas tienen 'all', además pueden tener 'today' o 'week'
                            $filtros = ['all'];
                            if ($esHoy) {
                                $filtros[] = 'today';
                            }
                            if ($esEstaSemana || $esHoy) {
                                $filtros[] = 'week';
                            }
                            $dataFilter = implode(' ', $filtros);
                        @endphp
                        <div class="accordion-item border-0" data-venta-filter="{{ $dataFilter }}" data-venta-date="{{ $fechaVenta->format('Y-m-d') }}">
                            <h2 class="accordion-header" id="heading{{ $ventaId }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $ventaId }}" aria-expanded="false" aria-controls="collapse{{ $ventaId }}">
                                    <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                        <div>
                                            <span class="badge bg-primary me-2">#{{ $ventaNumero }}</span>
                                            <strong>{{ $ventas[0]->sold_at->format('d/m/Y H:i') }}</strong>
                                            <span class="text-muted ms-2">{{ $ventas[0]->customer ? $ventas[0]->customer->name : 'Sin Cliente' }}</span>
                                        </div>
                                        <div class="text-end">
                                            @php
                                                $totalVenta = $ventas->sum('total_price');
                                                $totalGanancia = $ventas->sum('profit');
                                            @endphp
                                            <div class="fw-bold text-success">@gs($totalVenta)</div>
                                            <small class="text-muted">Ganancia: @gs($totalGanancia)</small>
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse{{ $ventaId }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $ventaId }}" data-bs-parent="#ventasAccordion">
                                <div class="accordion-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Cantidad</th>
                                                    <th>Precio Unitario</th>
                                                    <th>Total</th>
                                                    <th>Ganancia</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($ventas as $venta)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $venta->product->name }}</td>
                                                        <td>
                                                            <span class="badge bg-info">{{ $venta->quantity }}</span>
                                                        </td>
                                                        <td>@gs($venta->sale_price)</td>
                                                        <td class="fw-semibold text-success">@gs($venta->total_price)</td>
                                                        <td class="fw-semibold text-primary">@gs($venta->profit)</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            <strong>Total Venta: @gs($totalVenta)</strong>
                                            <br>
                                            <small class="text-muted">Total Ganancia: @gs($totalGanancia)</small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            @if (!empty($ventas) && isset($ventas[0]) && isset($ventas[0]->sale_id))
                                                <a href="{{ route('invoices.create', ['sale_id' => $ventas[0]->sale_id]) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-file-invoice me-1"></i> Generar Factura
                                                </a>
                                            @else
                                                <span class="text-muted">No se puede generar factura</span>
                                            @endif
                                            @if (!empty($ventas) && isset($ventas[0]) && isset($ventas[0]->sale_id))
                                                <form action="{{ route('sales.destroyGroup', ['sale_id' => $ventas[0]->sale_id]) }}" method="POST" onsubmit="return confirm('¿Eliminar toda la venta y revertir stock?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="fas fa-trash me-1"></i> Eliminar Venta
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $ventaNumero++;
                        @endphp
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de Ventas
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
            datasets: [{
                label: 'Ventas',
                data: [1200, 1900, 3000, 5000, 2000, 3000, 4500],
                borderColor: 'rgb(13, 110, 253)',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Ganancias',
                data: [200, 350, 500, 800, 300, 450, 700],
                borderColor: 'rgb(25, 135, 84)',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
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
    
    // Gráfico de Stock
    const stockCtx = document.getElementById('stockChart').getContext('2d');
    const stockChart = new Chart(stockCtx, {
        type: 'doughnut',
        data: {
            labels: ['Stock Alto', 'Stock Medio', 'Stock Bajo'],
            datasets: [{
                data: [12, 19, 3],
                backgroundColor: [
                    'rgb(25, 135, 84)',
                    'rgb(255, 193, 7)',
                    'rgb(220, 53, 69)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
    
    // Filtros de ventas
    const ventasAccordion = document.getElementById('ventasAccordion');
    let mensajeNoVentas = null;
    
    // Función para filtrar ventas
    function filtrarVentas(filtro) {
        if (!ventasAccordion) {
            console.log('No se encontró el elemento ventasAccordion');
            return;
        }
        
        // Obtener todos los elementos de venta (solo los que tienen data-venta-filter)
        const ventasItems = Array.from(ventasAccordion.querySelectorAll('.accordion-item')).filter(item => {
            return item.hasAttribute('data-venta-filter');
        });
        
        let ventasVisibles = 0;
        
        // Si no hay elementos, verificar si realmente no hay ventas o si hay un problema
        if (ventasItems.length === 0) {
            console.log('No se encontraron elementos de venta con data-venta-filter');
            // Verificar si hay algún accordion-item sin el atributo
            const todosItems = ventasAccordion.querySelectorAll('.accordion-item');
            console.log('Total de accordion-items encontrados:', todosItems.length);
        }
        
        // Filtrar las ventas
        ventasItems.forEach(item => {
            const itemFilter = item.getAttribute('data-venta-filter') || '';
            const filtros = itemFilter.split(' ').filter(f => f.length > 0);
            let mostrar = false;
            
            if (filtro === 'all') {
                // Todas las ventas tienen 'all' en sus filtros
                mostrar = filtros.includes('all');
            } else if (filtro === 'today') {
                mostrar = filtros.includes('today');
            } else if (filtro === 'week') {
                // Mostrar ventas de esta semana (incluye las de hoy)
                mostrar = filtros.includes('week') || filtros.includes('today');
            }
            
            if (mostrar) {
                item.style.display = '';
                ventasVisibles++;
            } else {
                item.style.display = 'none';
                // Cerrar el accordion si está abierto
                const collapseId = item.querySelector('.accordion-collapse')?.id;
                if (collapseId) {
                    const collapseElement = document.getElementById(collapseId);
                    if (collapseElement && collapseElement.classList.contains('show')) {
                        const bsCollapse = bootstrap.Collapse.getInstance(collapseElement);
                        if (bsCollapse) {
                            bsCollapse.hide();
                        }
                    }
                }
            }
        });
        
        // Mostrar mensaje solo si realmente no hay ventas visibles
        if (ventasVisibles === 0 && ventasItems.length > 0) {
            // Hay ventas pero ninguna coincide con el filtro
            if (!mensajeNoVentas) {
                mensajeNoVentas = document.createElement('div');
                mensajeNoVentas.className = 'alert alert-info m-4 text-center';
                mensajeNoVentas.innerHTML = '<i class="fas fa-info-circle me-2"></i>No hay ventas para este período';
                mensajeNoVentas.setAttribute('id', 'mensaje-no-ventas');
            }
            // Asegurarse de que el mensaje esté en el DOM
            if (!document.getElementById('mensaje-no-ventas')) {
                ventasAccordion.insertBefore(mensajeNoVentas, ventasAccordion.firstChild);
            }
            mensajeNoVentas.style.display = 'block';
        } else if (ventasVisibles === 0 && ventasItems.length === 0) {
            // No hay ventas en absoluto
            if (!mensajeNoVentas) {
                mensajeNoVentas = document.createElement('div');
                mensajeNoVentas.className = 'alert alert-warning m-4 text-center';
                mensajeNoVentas.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>No hay ventas registradas en el rango de fechas seleccionado';
                mensajeNoVentas.setAttribute('id', 'mensaje-no-ventas');
            }
            if (!document.getElementById('mensaje-no-ventas')) {
                ventasAccordion.insertBefore(mensajeNoVentas, ventasAccordion.firstChild);
            }
            mensajeNoVentas.style.display = 'block';
        } else {
            // Hay ventas visibles, ocultar el mensaje
            if (mensajeNoVentas) {
                mensajeNoVentas.style.display = 'none';
            }
        }
    }
    
    // Agregar event listeners a los botones de filtro
    document.querySelectorAll('[data-filter]').forEach(button => {
        button.addEventListener('click', function() {
            const filtro = this.dataset.filter;
            
            // Remover clase active de todos los botones
            document.querySelectorAll('[data-filter]').forEach(btn => btn.classList.remove('active'));
            // Agregar clase active al botón clickeado
            this.classList.add('active');
            
            // Filtrar las ventas
            filtrarVentas(filtro);
        });
    });
    
    // No inicializar automáticamente, dejar que se muestren todas las ventas por defecto
    // Solo aplicar el filtro cuando se hace clic en un botón
});
</script>
@endsection