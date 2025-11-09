@extends('layouts.app')

@section('title', 'Calendario de Ventas')
@section('page-title', 'Calendario de Ventas')
@section('page-description', 'Visualiza y consulta las ventas por fecha')

@section('content')
<!-- Calendario -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i> Calendario
                    </h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <!-- Botones de Vista -->
                        <div class="btn-group btn-group-sm" role="group">
                            <input type="radio" class="btn-check" name="viewType" id="viewMonth" value="month" checked>
                            <label class="btn btn-outline-primary" for="viewMonth" title="Vista Mensual">
                                <i class="fas fa-calendar me-1"></i> Mes
                            </label>
                            
                            <input type="radio" class="btn-check" name="viewType" id="viewWeek" value="week">
                            <label class="btn btn-outline-primary" for="viewWeek" title="Vista Semanal">
                                <i class="fas fa-calendar-week me-1"></i> Semana
                            </label>
                            
                            <input type="radio" class="btn-check" name="viewType" id="viewYear" value="year">
                            <label class="btn btn-outline-primary" for="viewYear" title="Vista Anual">
                                <i class="fas fa-calendar-alt me-1"></i> Año
                            </label>
                        </div>
                        
                        <!-- Botones de Navegación -->
                        <button class="btn btn-outline-secondary btn-sm" id="prevBtn">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" id="todayBtn">
                            Hoy
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" id="nextBtn">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <h4 id="currentPeriod" class="mb-0"></h4>
                </div>
            </div>
            <div class="card-body">
                <div id="calendarContainer"></div>
            </div>
        </div>
    </div>
</div>

<!-- Panel de Ventas del Día Seleccionado -->
<div class="row" id="salesPanel" style="display: none;">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-cart me-2"></i> Ventas del <span id="selectedDateText"></span>
                    </h5>
                    <button type="button" class="btn btn-sm btn-outline-light" id="closeSalesPanel">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="salesContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-3 text-muted">Cargando ventas...</p>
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
    let currentDate = new Date();
    let selectedDate = null;
    let currentView = 'month'; // 'month', 'week', 'year'
    
    const calendarContainer = document.getElementById('calendarContainer');
    const currentPeriodElement = document.getElementById('currentPeriod');
    const salesPanel = document.getElementById('salesPanel');
    const salesContent = document.getElementById('salesContent');
    const selectedDateText = document.getElementById('selectedDateText');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const todayBtn = document.getElementById('todayBtn');
    const closeSalesPanel = document.getElementById('closeSalesPanel');
    const viewTypeRadios = document.querySelectorAll('input[name="viewType"]');
    
    const monthNames = [
        'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];
    
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }
    
    function formatDateDisplay(date) {
        const day = date.getDate();
        const month = monthNames[date.getMonth()];
        const year = date.getFullYear();
        return `${day} de ${month} de ${year}`;
    }
    
    function loadCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth() + 1;
        const day = currentDate.getDate();
        
        let url = '';
        
        if (currentView === 'month') {
            url = `{{ route('calendar.sales-month') }}?year=${year}&month=${month}`;
        } else if (currentView === 'week') {
            url = `{{ route('calendar.sales-week') }}?year=${year}&month=${month}&day=${day}`;
        } else if (currentView === 'year') {
            url = `{{ route('calendar.sales-year') }}?year=${year}`;
        }
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    return response.json().then(errData => {
                        throw new Error(errData.error || `HTTP error! status: ${response.status}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                // Verificar si hay un error en la respuesta
                if (data.error) {
                    throw new Error(data.error);
                }
                
                if (!data) {
                    throw new Error('No se recibieron datos del servidor');
                }
                
                if (currentView === 'month') {
                    if (!data.month_name || !data.year || !data.days) {
                        throw new Error('Datos incompletos para vista mensual');
                    }
                    currentPeriodElement.textContent = `${data.month_name} ${data.year}`;
                    renderMonthView(data);
                } else if (currentView === 'week') {
                    // Asegurar que days sea un array
                    if (!data.days) {
                        data.days = [];
                    }
                    if (!Array.isArray(data.days)) {
                        console.error('Datos de semana recibidos:', data);
                        throw new Error('Datos incompletos para vista semanal: days no es un array. Datos recibidos: ' + JSON.stringify(data));
                    }
                    const weekText = data.week_start_formatted && data.week_end_formatted 
                        ? `Semana del ${data.week_start_formatted} al ${data.week_end_formatted}`
                        : `Semana del ${data.year}-${String(data.month).padStart(2, '0')}-${String(data.day).padStart(2, '0')}`;
                    currentPeriodElement.textContent = weekText;
                    renderWeekView(data);
                } else if (currentView === 'year') {
                    if (!data.year || !data.months) {
                        throw new Error('Datos incompletos para vista anual');
                    }
                    currentPeriodElement.textContent = `Año ${data.year}`;
                    renderYearView(data);
                }
            })
            .catch(error => {
                console.error('Error al cargar calendario:', error);
                calendarContainer.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error al cargar el calendario: ${error.message}
                    </div>
                `;
            });
    }
    
    function renderMonthView(data) {
        // Obtener primer día del mes y día de la semana
        const firstDay = new Date(data.year, data.month - 1, 1);
        const startDay = firstDay.getDay(); // 0 = Domingo, 1 = Lunes, etc.
        
        // Ajustar para que Lunes sea 0
        const adjustedStartDay = (startDay === 0) ? 6 : startDay - 1;
        
        // Crear mapa de días con ventas
        const salesMap = {};
        data.days.forEach(day => {
            salesMap[day.date] = day;
        });
        
        let html = '<table class="table table-bordered mb-0">';
        
        // Encabezados de días de la semana
        html += '<thead><tr>';
        const weekDays = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
        weekDays.forEach(day => {
            html += `<th class="text-center bg-light">${day}</th>`;
        });
        html += '</tr></thead><tbody><tr>';
        
        // Espacios vacíos antes del primer día
        for (let i = 0; i < adjustedStartDay; i++) {
            html += '<td class="calendar-day-empty"></td>';
        }
        
        // Días del mes
        data.days.forEach((dayData, index) => {
            const date = new Date(dayData.date);
            const day = dayData.day;
            const hasSales = dayData.has_sales;
            const isToday = formatDate(new Date()) === dayData.date;
            const isSelected = selectedDate && formatDate(selectedDate) === dayData.date;
            
            let dayClass = 'calendar-day';
            if (isToday) dayClass += ' calendar-day-today';
            if (isSelected) dayClass += ' calendar-day-selected';
            if (hasSales) dayClass += ' calendar-day-with-sales';
            
            html += `<td class="${dayClass}" data-date="${dayData.date}" style="cursor: pointer; position: relative;">`;
            html += `<div class="calendar-day-number">${day}</div>`;
            
            if (hasSales) {
                html += `<div class="calendar-day-sales">`;
                html += `<small class="badge bg-success">${dayData.count} ventas</small>`;
                html += `<small class="d-block text-success fw-bold mt-1">${formatCurrency(dayData.total)}</small>`;
                html += `</div>`;
            }
            
            html += '</td>';
            
            // Nueva fila cada 7 días (domingo)
            if ((index + adjustedStartDay + 1) % 7 === 0 && index < data.days.length - 1) {
                html += '</tr><tr>';
            }
        });
        
        // Cerrar tabla
        html += '</tr></tbody></table>';
        
        calendarContainer.innerHTML = html;
        
        // Agregar event listeners a los días
        document.querySelectorAll('.calendar-day[data-date]').forEach(cell => {
            cell.addEventListener('click', function() {
                const date = this.dataset.date;
                selectDate(new Date(date + 'T00:00:00'));
            });
        });
    }
    
    function selectDate(date) {
        selectedDate = date;
        const dateStr = formatDate(date);
        selectedDateText.textContent = formatDateDisplay(date);
        
        // Actualizar estilo del calendario
        document.querySelectorAll('.calendar-day').forEach(cell => {
            cell.classList.remove('calendar-day-selected');
        });
        
        const selectedCell = document.querySelector(`[data-date="${dateStr}"]`);
        if (selectedCell) {
            selectedCell.classList.add('calendar-day-selected');
        }
        
        // Mostrar panel y cargar ventas
        salesPanel.style.display = 'block';
        loadSalesForDate(dateStr);
        
        // Scroll al panel
        salesPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
    
    function loadSalesForDate(dateStr) {
        salesContent.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
                <p class="mt-3 text-muted">Cargando ventas...</p>
            </div>
        `;
        
        fetch(`{{ route('calendar.sales-date') }}?date=${dateStr}`)
            .then(response => response.json())
            .then(data => {
                renderSales(data);
            })
            .catch(error => {
                console.error('Error al cargar ventas:', error);
                salesContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Error al cargar las ventas: ${error.message}
                    </div>
                `;
            });
    }
    
    function renderSales(data) {
        // Validar que data exista y tenga la estructura esperada
        if (!data || typeof data !== 'object') {
            salesContent.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Error: Datos inválidos recibidos del servidor.
                </div>
            `;
            return;
        }
        
        if (!data.total_sales || data.total_sales === 0 || !data.groups || data.groups.length === 0) {
            salesContent.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No hay ventas registradas</h5>
                    <p class="text-muted">No se realizaron ventas el ${data.date_formatted || 'en esta fecha'}</p>
                </div>
            `;
            return;
        }
        
        let html = `
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 bg-primary text-white">
                        <div class="card-body text-center">
                            <h6 class="mb-2">Total de Ventas</h6>
                            <h3 class="mb-0">${data.total_sales}</h3>
                            <small>transacciones</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-success text-white">
                        <div class="card-body text-center">
                            <h6 class="mb-2">Total Vendido</h6>
                            <h3 class="mb-0">${formatCurrency(data.total_amount)}</h3>
                            <small>monto total</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-info text-white">
                        <div class="card-body text-center">
                            <h6 class="mb-2">Ganancia Total</h6>
                            <h3 class="mb-0">${formatCurrency(data.total_profit)}</h3>
                            <small>ganancia</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Hora</th>
                            <th>Cliente</th>
                            <th>Productos</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Ganancia</th>
                            <th>Pago</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        if (data.groups && Array.isArray(data.groups)) {
            data.groups.forEach(group => {
                if (!group || !group.items || !Array.isArray(group.items) || group.items.length === 0) {
                    return; // Saltar grupos inválidos
                }
                
                const itemsList = group.items
                    .filter(item => item && item.product) // Filtrar items inválidos
                    .map(item => 
                        `${item.product || 'N/A'} (x${item.quantity || 0})`
                    )
                    .join(', ') || 'Sin productos';
                
                // Obtener método de pago de forma segura
                const paymentMethod = (group.items && group.items.length > 0 && group.items[0] && group.items[0].payment_method) 
                    ? group.items[0].payment_method 
                    : 'efectivo';
                
                // Validar que paymentMethod sea string válido
                const safePaymentMethod = (typeof paymentMethod === 'string' && paymentMethod.trim() !== '') 
                    ? paymentMethod.trim() 
                    : 'efectivo';
                
                html += `
                    <tr>
                        <td>
                            <strong>${group.sold_at || 'N/A'}</strong>
                        </td>
                        <td>${group.customer || 'Sin Cliente'}</td>
                        <td>
                            <small>${itemsList}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">${group.items ? group.items.length : 0}</span>
                        </td>
                        <td class="fw-bold text-success">${formatCurrency(group.total || 0)}</td>
                        <td class="text-info">${formatCurrency(group.profit || 0)}</td>
                        <td>
                            <span class="badge bg-${getPaymentMethodColor(safePaymentMethod)}">
                                ${safePaymentMethod.charAt(0).toUpperCase() + safePaymentMethod.slice(1)}
                            </span>
                        </td>
                    </tr>
                `;
            });
        }
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
        
        salesContent.innerHTML = html;
    }
    
    function formatCurrency(amount) {
        const num = Math.round(parseFloat(amount) || 0);
        return new Intl.NumberFormat('es-PY').format(num) + ' Gs';
    }
    
    function getPaymentMethodColor(method) {
        if (!method || typeof method !== 'string') {
            return 'secondary';
        }
        
        const colors = {
            'efectivo': 'success',
            'tarjeta': 'primary',
            'transferencia': 'info',
        };
        return colors[method.toLowerCase()] || 'secondary';
    }
    
    function renderWeekView(data) {
        // Validar que data y data.days existan
        if (!data || !data.days || !Array.isArray(data.days)) {
            console.error('Error: datos de semana inválidos', data);
            calendarContainer.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Error al cargar la vista semanal. Los datos no están disponibles.
                </div>
            `;
            return;
        }
        
        let html = '<div class="row g-3">';
        
        // Resumen de la semana
        html += `
            <div class="col-12 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <h6 class="mb-1">Total Ventas</h6>
                                <h4 class="mb-0">${data.total_count_week || 0}</h4>
                            </div>
                            <div class="col-md-4">
                                <h6 class="mb-1">Total Vendido</h6>
                                <h4 class="mb-0">${formatCurrency(data.total_week || 0)}</h4>
                            </div>
                            <div class="col-md-4">
                                <h6 class="mb-1">Ganancia</h6>
                                <h4 class="mb-0">${formatCurrency(data.total_profit_week || 0)}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Días de la semana
        data.days.forEach(dayData => {
            const date = new Date(dayData.date + 'T00:00:00');
            const isToday = formatDate(new Date()) === dayData.date;
            
            html += `
                <div class="col-md-12 col-lg-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 ${isToday ? 'border-warning border-2' : ''}" 
                         style="cursor: pointer;" data-date="${dayData.date}">
                        <div class="card-header ${dayData.has_sales ? 'bg-success text-white' : 'bg-light'}">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">
                                    <strong>${dayData.day_name}</strong> ${dayData.day}
                                </h6>
                                ${isToday ? '<span class="badge bg-warning text-dark">Hoy</span>' : ''}
                            </div>
                        </div>
                        <div class="card-body">
                            ${dayData.has_sales ? `
                                <div class="mb-2">
                                    <small class="text-muted">Ventas:</small>
                                    <div class="fw-bold">${dayData.count}</div>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Total:</small>
                                    <div class="fw-bold text-success">${formatCurrency(dayData.total)}</div>
                                </div>
                                <div>
                                    <small class="text-muted">Ganancia:</small>
                                    <div class="fw-bold text-info">${formatCurrency(dayData.profit)}</div>
                                </div>
                            ` : `
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                    <p class="mb-0">No hay ventas</p>
                                </div>
                            `}
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        calendarContainer.innerHTML = html;
        
        // Event listeners
        document.querySelectorAll('[data-date]').forEach(card => {
            card.addEventListener('click', function() {
                const date = new Date(this.dataset.date + 'T00:00:00');
                selectDate(date);
            });
        });
    }
    
    function renderYearView(data) {
        let html = '<div class="row g-3">';
        
        // Resumen del año
        html += `
            <div class="col-12 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <h6 class="mb-1">Total Ventas</h6>
                                <h4 class="mb-0">${data.total_count_year || 0}</h4>
                            </div>
                            <div class="col-md-4">
                                <h6 class="mb-1">Total Vendido</h6>
                                <h4 class="mb-0">${formatCurrency(data.total_year || 0)}</h4>
                            </div>
                            <div class="col-md-4">
                                <h6 class="mb-1">Ganancia</h6>
                                <h4 class="mb-0">${formatCurrency(data.total_profit_year || 0)}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Meses del año
        data.months.forEach(monthData => {
            const currentMonth = new Date().getMonth() + 1;
            const isCurrentMonth = monthData.month === currentMonth && currentDate.getFullYear() === data.year;
            
            html += `
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 ${isCurrentMonth ? 'border-warning border-2' : ''}" 
                         style="cursor: pointer;" data-month="${monthData.month}">
                        <div class="card-header ${monthData.has_sales ? 'bg-success text-white' : 'bg-light'}">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0"><strong>${monthData.month_name}</strong></h6>
                                ${isCurrentMonth ? '<span class="badge bg-warning text-dark">Actual</span>' : ''}
                            </div>
                        </div>
                        <div class="card-body">
                            ${monthData.has_sales ? `
                                <div class="mb-2">
                                    <small class="text-muted">Ventas:</small>
                                    <div class="fw-bold">${monthData.count}</div>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Total:</small>
                                    <div class="fw-bold text-success">${formatCurrency(monthData.total)}</div>
                                </div>
                                <div>
                                    <small class="text-muted">Ganancia:</small>
                                    <div class="fw-bold text-info">${formatCurrency(monthData.profit)}</div>
                                </div>
                            ` : `
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                    <p class="mb-0">No hay ventas</p>
                                </div>
                            `}
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        calendarContainer.innerHTML = html;
        
        // Event listeners - cambiar a vista mensual al hacer clic
        document.querySelectorAll('[data-month]').forEach(card => {
            card.addEventListener('click', function() {
                const month = parseInt(this.dataset.month);
                currentDate = new Date(data.year, month - 1, 1);
                currentView = 'month';
                document.getElementById('viewMonth').checked = true;
                loadCalendar();
            });
        });
    }
    
    // Cambiar tipo de vista
    viewTypeRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            currentView = this.value;
            loadCalendar();
            salesPanel.style.display = 'none';
            selectedDate = null;
        });
    });
    
    // Navegación del calendario
    prevBtn.addEventListener('click', function() {
        if (currentView === 'month') {
            currentDate.setMonth(currentDate.getMonth() - 1);
        } else if (currentView === 'week') {
            currentDate.setDate(currentDate.getDate() - 7);
        } else if (currentView === 'year') {
            currentDate.setFullYear(currentDate.getFullYear() - 1);
        }
        loadCalendar();
        salesPanel.style.display = 'none';
        selectedDate = null;
    });
    
    nextBtn.addEventListener('click', function() {
        if (currentView === 'month') {
            currentDate.setMonth(currentDate.getMonth() + 1);
        } else if (currentView === 'week') {
            currentDate.setDate(currentDate.getDate() + 7);
        } else if (currentView === 'year') {
            currentDate.setFullYear(currentDate.getFullYear() + 1);
        }
        loadCalendar();
        salesPanel.style.display = 'none';
        selectedDate = null;
    });
    
    todayBtn.addEventListener('click', function() {
        currentDate = new Date();
        loadCalendar();
        salesPanel.style.display = 'none';
        selectedDate = null;
    });
    
    closeSalesPanel.addEventListener('click', function() {
        salesPanel.style.display = 'none';
        selectedDate = null;
        document.querySelectorAll('.calendar-day-selected').forEach(cell => {
            cell.classList.remove('calendar-day-selected');
        });
    });
    
    // Cargar calendario inicial
    loadCalendar();
});
</script>

<style>
.calendar-day {
    height: 100px;
    padding: 8px;
    vertical-align: top;
    position: relative;
    transition: all 0.2s ease;
}

.calendar-day:hover {
    background-color: rgba(13, 110, 253, 0.1);
    transform: scale(1.02);
}

.calendar-day-today {
    background-color: rgba(255, 193, 7, 0.2);
    border: 2px solid #ffc107 !important;
}

.calendar-day-selected {
    background-color: rgba(13, 110, 253, 0.3);
    border: 2px solid #0d6efd !important;
}

.calendar-day-with-sales {
    background-color: rgba(25, 135, 84, 0.1);
}

.calendar-day-empty {
    background-color: #f8f9fa;
}

.calendar-day-number {
    font-weight: bold;
    font-size: 1.1rem;
    margin-bottom: 4px;
}

.calendar-day-sales {
    font-size: 0.75rem;
}

[data-theme="dark"] .calendar-day {
    border-color: var(--border-color) !important;
}

[data-theme="dark"] .calendar-day-empty {
    background-color: #1a1a1a;
}

[data-theme="dark"] .calendar-day-today {
    background-color: rgba(255, 193, 7, 0.3);
    border-color: #ffc107 !important;
}

[data-theme="dark"] .calendar-day-selected {
    background-color: rgba(13, 110, 253, 0.4);
    border-color: #0d6efd !important;
}

[data-theme="dark"] .calendar-day-with-sales {
    background-color: rgba(25, 135, 84, 0.2);
}

[data-theme="dark"] .calendar-day:hover {
    background-color: rgba(13, 110, 253, 0.2);
}

[data-theme="dark"] table.table thead th {
    background-color: #2d2d2d !important;
    color: var(--text-color) !important;
    border-color: var(--border-color) !important;
}

[data-theme="dark"] .table-bordered td,
[data-theme="dark"] .table-bordered th {
    border-color: var(--border-color) !important;
}
</style>
@endsection

