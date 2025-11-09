<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\SaleController as SalesController;
use App\Http\Controllers\AuthController;

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Logout debe estar dentro del middleware auth
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // Ruta principal - Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/payment-methods', [DashboardController::class, 'paymentMethods'])->name('dashboard.payment-methods');
    Route::get('/dashboard/sales-by-period', [DashboardController::class, 'salesByPeriod'])->name('dashboard.sales-by-period');

    // Definición de rutas de productos
    Route::resource('products', ProductController::class);
    
    // Rutas para categorías
    Route::resource('categories', App\Http\Controllers\CategoryController::class);

    // Rutas para el carrito y la compra
    Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/carrito', [CartController::class, 'showCart'])->name('cart.index');
    Route::post('/confirmar-compra', [CartController::class, 'confirmCheckout'])->name('cart.confirm');
    Route::get('/remove-from-cart/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::put('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
    Route::get('/clear-cart', [CartController::class, 'clear'])->name('cart.clear');

    // Rutas para clientes
    Route::resource('customers', CustomerController::class);

    // Ruta para actualizar la sesión con el cliente seleccionado
    Route::post('/cart/set-customer', [CartController::class, 'setCustomer'])->name('cart.setCustomer');

    // Ruta para ventas y reportes
    Route::get('/reportes', [ReportController::class, 'index'])->name('reports.index');

    // Rutas de exportación
    Route::get('/export/sales', [App\Http\Controllers\ExportController::class, 'exportSales'])->name('export.sales');
    Route::get('/export/products', [App\Http\Controllers\ExportController::class, 'exportProducts'])->name('export.products');
    
    // Rutas para facturas
    Route::get('/invoices', [InvoicesController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', function (App\Models\Invoice $invoice) {
        return response($invoice->invoice_pdf, 200)
                      ->header('Content-Type', 'application/pdf')
                      ->header('Content-Disposition', 'inline; filename="factura.pdf"');
    })->name('invoices.show');
    Route::get('/invoices/create/{sale_id}', [InvoicesController::class, 'create'])->name('invoices.create');
    Route::get('/invoices/{invoice}/download', [InvoicesController::class, 'download'])->name('invoices.download');
    Route::delete('/invoices/{invoice}', [InvoicesController::class, 'destroy'])->name('invoices.destroy');
    
    // Notificaciones
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    
    // Eliminación de ventas (individual y por grupo)
    Route::delete('/sales/{sale}', [SalesController::class, 'destroy'])->name('sales.destroy');
    Route::delete('/sales/group/{sale_id}', [SalesController::class, 'destroyGroup'])->name('sales.destroyGroup');
    
    // Rutas para gestión de usuarios (solo administradores)
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::patch('/users/{user}/toggle-status', [App\Http\Controllers\UserController::class, 'toggleStatus'])->name('users.toggle-status');
    
    // Rutas de cierre de caja
    Route::resource('cash-closures', App\Http\Controllers\CashClosureController::class);
    Route::post('/cash-closures/{cashClosure}/close', [App\Http\Controllers\CashClosureController::class, 'close'])->name('cash-closures.close');
    Route::post('/cash-closures/{cashClosure}/reopen', [App\Http\Controllers\CashClosureController::class, 'reopen'])->name('cash-closures.reopen');
    Route::get('/cash-closures/{cashClosure}/pdf', [App\Http\Controllers\CashClosureController::class, 'pdf'])->name('cash-closures.pdf');
    
    // Rutas de acciones rápidas
    Route::post('/quick-action/products/{product}/stock', [App\Http\Controllers\QuickActionController::class, 'updateStock'])->name('quick-action.update-stock');
    Route::get('/quick-action/products/{product}/stats', [App\Http\Controllers\QuickActionController::class, 'getProductStats'])->name('quick-action.product-stats');
    
    // Rutas para descuentos
    Route::resource('discounts', App\Http\Controllers\DiscountController::class);
    
    // Búsqueda global
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'globalSearch'])->name('search.global');
    
    // Rutas para gestión de backups (solo administradores)
    Route::get('/backups', [App\Http\Controllers\BackupController::class, 'index'])->name('backups.index');
    Route::post('/backups/create', [App\Http\Controllers\BackupController::class, 'create'])->name('backups.create');
    Route::get('/backups/download/{filename}', [App\Http\Controllers\BackupController::class, 'download'])->name('backups.download');
    Route::delete('/backups/{filename}', [App\Http\Controllers\BackupController::class, 'destroy'])->name('backups.destroy');
    Route::get('/backups/restore', [App\Http\Controllers\BackupController::class, 'showRestore'])->name('backups.restore');
    Route::post('/backups/restore', [App\Http\Controllers\BackupController::class, 'restore'])->name('backups.restore.submit');
    Route::post('/backups/restore/{filename}', [App\Http\Controllers\BackupController::class, 'restoreFromList'])->name('backups.restoreFromList');
    
    // Rutas para actualización del sistema (solo administradores)
    Route::get('/system-update', [App\Http\Controllers\SystemUpdateController::class, 'index'])->name('system-update.index');
    Route::post('/system-update', [App\Http\Controllers\SystemUpdateController::class, 'update'])->name('system-update.update');
    Route::get('/system-update/check', [App\Http\Controllers\SystemUpdateController::class, 'check'])->name('system-update.check');
    
    // Rutas para calendario de ventas
    Route::get('/calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/sales-date', [App\Http\Controllers\CalendarController::class, 'getSalesByDate'])->name('calendar.sales-date');
    Route::get('/calendar/sales-month', [App\Http\Controllers\CalendarController::class, 'getSalesForMonth'])->name('calendar.sales-month');
    Route::get('/calendar/sales-week', [App\Http\Controllers\CalendarController::class, 'getSalesForWeek'])->name('calendar.sales-week');
    Route::get('/calendar/sales-year', [App\Http\Controllers\CalendarController::class, 'getSalesForYear'])->name('calendar.sales-year');
});
