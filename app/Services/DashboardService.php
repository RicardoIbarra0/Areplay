<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    private const CACHE_DURATION = 300; // 5 minutos

    public function getMetrics(): array
    {
        return Cache::remember('dashboard.metrics', self::CACHE_DURATION, function () {
            $ventasHoy = $this->calcularVentas('today');
            $ventasAyer = $this->calcularVentas('yesterday');
            $gananciaHoy = $this->calcularGanancia('today');
            $gananciaAyer = $this->calcularGanancia('yesterday');
            
            // Calcular cambios porcentuales
            $cambioVentas = $ventasAyer > 0 
                ? (($ventasHoy - $ventasAyer) / $ventasAyer) * 100 
                : ($ventasHoy > 0 ? 100 : 0);
            
            $cambioGanancia = $gananciaAyer > 0 
                ? (($gananciaHoy - $gananciaAyer) / $gananciaAyer) * 100 
                : ($gananciaHoy > 0 ? 100 : 0);
            
            return [
                'ventasHoy' => $ventasHoy,
                'gananciaHoy' => $gananciaHoy,
                'ventasAyer' => $ventasAyer,
                'gananciaAyer' => $gananciaAyer,
                'cambioVentas' => round($cambioVentas, 1),
                'cambioGanancia' => round($cambioGanancia, 1),
                'totalProductos' => Product::count(),
                'totalClientes' => Customer::count(),
                'productosBajoStock' => Product::whereColumn('stock', '<=', 'minimum_stock')
                    ->where('minimum_stock', '>', 0)
                    ->count(),
            ];
        });
    }
    
    public function getLowStockProducts(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("dashboard.low_stock_products.{$limit}", self::CACHE_DURATION, function () use ($limit) {
            return Product::with('category')
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->where('minimum_stock', '>', 0)
                ->orderByRaw('(stock / NULLIF(minimum_stock, 0)) ASC')
                ->limit($limit)
                ->get();
        });
    }
    
    public function getTopCustomers(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("dashboard.top_customers.{$limit}", self::CACHE_DURATION, function () use ($limit) {
            return Customer::select('customers.*')
                ->join('sales', 'customers.id', '=', 'sales.customer_id')
                ->selectRaw('SUM(sales.total_price) as total_comprado, COUNT(sales.id) as total_compras')
                ->whereBetween('sales.sold_at', [Carbon::now()->subDays(30), Carbon::now()])
                ->groupBy('customers.id', 'customers.name', 'customers.email', 'customers.ci', 'customers.phone', 'customers.address', 'customers.created_at', 'customers.updated_at')
                ->orderBy('total_comprado', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function getTopProducts(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("dashboard.top_products.{$limit}", self::CACHE_DURATION, function () use ($limit) {
            return Sale::select('product_id', 'products.name')
                ->join('products', 'sales.product_id', '=', 'products.id')
                ->selectRaw('products.name, SUM(sales.quantity) as total_vendido, SUM(sales.total_price) as total_ventas')
                ->whereBetween('sales.sold_at', [Carbon::now()->subDays(30), Carbon::now()])
                ->groupBy('product_id', 'products.name')
                ->orderBy('total_vendido', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    public function getRecentSales(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Sale::with(['customer:id,name', 'product:id,name'])
            ->select('id', 'customer_id', 'product_id', 'total_price', 'sold_at', 'payment_method')
            ->orderBy('sold_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getSalesByDay(int $days = 7): array
    {
        return Cache::remember("dashboard.sales_by_day.{$days}", self::CACHE_DURATION, function () use ($days) {
            $sales = Sale::select(
                DB::raw('DATE(sold_at) as fecha'),
                DB::raw('SUM(total_price) as ventas'),
                DB::raw('SUM(profit) as ganancia'),
                DB::raw('COUNT(*) as cantidad')
            )
                ->whereBetween('sold_at', [Carbon::now()->subDays($days), Carbon::now()])
                ->groupBy('fecha')
                ->orderBy('fecha')
                ->get()
                ->toArray();
                
            // Rellenar días faltantes con 0
            $result = [];
            for ($i = $days - 1; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $found = collect($sales)->firstWhere('fecha', $date);
                $result[] = [
                    'fecha' => $date,
                    'ventas' => $found['ventas'] ?? 0,
                    'ganancia' => $found['ganancia'] ?? 0,
                    'cantidad' => $found['cantidad'] ?? 0
                ];
            }
            
            return $result;
        });
    }
    
    public function getPaymentMethods(): array
    {
        return Cache::remember('dashboard.payment_methods', self::CACHE_DURATION, function () {
            $methods = Sale::selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
                ->where('sold_at', '>=', Carbon::now()->subDays(30))
                ->groupBy('payment_method')
                ->get();
                
            return [
                'labels' => $methods->pluck('payment_method')->map(fn($m) => ucfirst($m))->toArray(),
                'values' => $methods->pluck('count')->toArray(),
                'totals' => $methods->pluck('total')->toArray()
            ];
        });
    }

    private function calcularVentas(string $periodo): float
    {
        $query = Sale::query();

        match ($periodo) {
            'today' => $query->whereDate('sold_at', Carbon::today()),
            'yesterday' => $query->whereDate('sold_at', Carbon::yesterday()),
            'week' => $query->whereBetween('sold_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]),
            'month' => $query->whereMonth('sold_at', Carbon::now()->month)
                ->whereYear('sold_at', Carbon::now()->year),
            default => null,
        };

        return (float) $query->sum('total_price');
    }

    private function calcularGanancia(string $periodo): float
    {
        $query = Sale::query();

        match ($periodo) {
            'today' => $query->whereDate('sold_at', Carbon::today()),
            'yesterday' => $query->whereDate('sold_at', Carbon::yesterday()),
            'week' => $query->whereBetween('sold_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]),
            'month' => $query->whereMonth('sold_at', Carbon::now()->month)
                ->whereYear('sold_at', Carbon::now()->year),
            default => null,
        };

        return (float) $query->sum('profit');
    }

    public function clearCache(): void
    {
        Cache::forget('dashboard.metrics');
        Cache::forget('dashboard.top_products.5');
        Cache::forget('dashboard.sales_by_day.7');
        Cache::forget('dashboard.payment_methods');
        Cache::forget('dashboard.low_stock_products.10');
        Cache::forget('dashboard.top_customers.5');
    }
}

