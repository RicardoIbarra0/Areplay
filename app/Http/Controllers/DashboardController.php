<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    public function index()
    {
        try {
            $metrics = $this->dashboardService->getMetrics();
            $productosMasVendidos = $this->dashboardService->getTopProducts(5);
            $ventasRecientes = $this->dashboardService->getRecentSales(10);
            $ventasPorDia = $this->dashboardService->getSalesByDay(7);
            $productosBajoStockList = $this->dashboardService->getLowStockProducts(10);
            $topClientes = $this->dashboardService->getTopCustomers(5);

            return view('dashboard', array_merge($metrics, [
                'productosMasVendidos' => $productosMasVendidos,
                'ventasRecientes' => $ventasRecientes,
                'ventasPorDia' => $ventasPorDia,
                'productosBajoStockList' => $productosBajoStockList,
                'topClientes' => $topClientes,
            ]));
        } catch (\Exception $e) {
            \Log::error('Error en dashboard: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al cargar el dashboard. Por favor, intenta nuevamente.');
        }
    }
    
    public function paymentMethods()
    {
        return response()->json($this->dashboardService->getPaymentMethods());
    }
    
    public function salesByPeriod(Request $request)
    {
        $days = $request->input('days', 7);
        $ventasPorDia = $this->dashboardService->getSalesByDay($days);
        return response()->json($ventasPorDia);
    }
}
