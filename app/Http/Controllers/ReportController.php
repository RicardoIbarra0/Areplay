<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Obtener fechas de inicio y fin del filtro
        // Si no se proporcionan fechas, mostrar el último mes por defecto
        if ($request->has('start_date') && $request->has('end_date')) {
            $fechaInicio = $request->input('start_date');
            $fechaFin = $request->input('end_date');
        } else {
            // Por defecto mostrar el último mes
            $fechaInicio = Carbon::now()->subMonth()->startOfDay();
            $fechaFin = Carbon::now()->endOfDay();
        }
        
        if (is_string($fechaInicio)) {
            $fechaInicio = Carbon::parse($fechaInicio)->startOfDay();
        }
        if (is_string($fechaFin)) {
            $fechaFin = Carbon::parse($fechaFin)->endOfDay();
        }

        // Calcular ventas y ganancias por períodos
        $ventasHoy = $this->calcularVentas('today');
        $gananciaHoy = $this->calcularGanancia('today');
        $ventasAyer = $this->calcularVentas('yesterday');
        $gananciaAyer = $this->calcularGanancia('yesterday');
        $ventasSemana = $this->calcularVentas('week');
        $gananciaSemana = $this->calcularGanancia('week');
        $ventasSemanaAnterior = $this->calcularVentas('lastWeek');
        $gananciaSemanaAnterior = $this->calcularGanancia('lastWeek');
        $ventasMes = $this->calcularVentas('month');
        $gananciaMes = $this->calcularGanancia('month');
        $ventasMesAnterior = $this->calcularVentas('lastMonth');
        $gananciaMesAnterior = $this->calcularGanancia('lastMonth');
        $ventasAño = $this->calcularVentas('year');
        $gananciaAño = $this->calcularGanancia('year');
        $ventasAñoAnterior = $this->calcularVentas('lastYear');
        $gananciaAñoAnterior = $this->calcularGanancia('lastYear');

        // Obtener productos vendidos y ganancia total dentro del rango de fechas
        $productosVendidos = Sale::with(['product', 'customer'])
            ->whereBetween('sold_at', [$fechaInicio, $fechaFin])
            ->get();
        $gananciaTotal = Sale::whereBetween('sold_at', [$fechaInicio, $fechaFin])->sum('profit');

        // Calcular stock total y valor total del stock
        $totalProductosStock = Product::sum('stock');
        $valorTotalStock = Product::sum(DB::raw('sale_price * stock'));

        // Agrupar ventas por ID de venta
        $ventasAgrupadas = Sale::with(['product', 'customer'])
            ->whereBetween('sold_at', [$fechaInicio, $fechaFin])
            ->get()
            ->groupBy('sale_id');

        // Calcular comparativas
        $comparativaSemana = $ventasSemanaAnterior > 0 
            ? (($ventasSemana - $ventasSemanaAnterior) / $ventasSemanaAnterior) * 100 
            : ($ventasSemana > 0 ? 100 : 0);
        
        $comparativaMes = $ventasMesAnterior > 0 
            ? (($ventasMes - $ventasMesAnterior) / $ventasMesAnterior) * 100 
            : ($ventasMes > 0 ? 100 : 0);

        return view('reports.index', compact(
            'ventasHoy', 'gananciaHoy',
            'ventasAyer', 'gananciaAyer',
            'ventasSemana', 'gananciaSemana',
            'ventasSemanaAnterior', 'gananciaSemanaAnterior',
            'ventasMes', 'gananciaMes',
            'ventasMesAnterior', 'gananciaMesAnterior',
            'ventasAño', 'gananciaAño',
            'ventasAñoAnterior', 'gananciaAñoAnterior',
            'productosVendidos', 'gananciaTotal', 'fechaInicio', 'fechaFin',
            'totalProductosStock', 'valorTotalStock', 'ventasAgrupadas',
            'comparativaSemana', 'comparativaMes'
        ));
    }

    // Funciones auxiliares para calcular ventas y ganancias
    private function calcularVentas($periodo)
    {
        switch ($periodo) {
            case 'today':
                return Sale::whereDate('sold_at', Carbon::today())->sum('total_price');
            case 'yesterday':
                return Sale::whereDate('sold_at', Carbon::yesterday())->sum('total_price');
            case 'week':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfWeek(), now()])->sum('total_price');
            case 'lastWeek':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfWeek()->subWeek(), Carbon::now()->startOfWeek()->subDay()])->sum('total_price');
            case 'month':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfMonth(), now()])->sum('total_price');
            case 'lastMonth':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfMonth()->subMonth(), Carbon::now()->startOfMonth()->subDay()])->sum('total_price');
            case 'year':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfYear(), now()])->sum('total_price');
            case 'lastYear':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfYear()->subYear(), Carbon::now()->startOfYear()->subDay()])->sum('total_price');
            default:
                return 0;
        }
    }

    private function calcularGanancia($periodo)
    {
        switch ($periodo) {
            case 'today':
                return Sale::whereDate('sold_at', Carbon::today())->sum('profit');
            case 'yesterday':
                return Sale::whereDate('sold_at', Carbon::yesterday())->sum('profit');
            case 'week':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfWeek(), now()])->sum('profit');
            case 'lastWeek':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfWeek()->subWeek(), Carbon::now()->startOfWeek()->subDay()])->sum('profit');
            case 'month':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfMonth(), now()])->sum('profit');
            case 'lastMonth':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfMonth()->subMonth(), Carbon::now()->startOfMonth()->subDay()])->sum('profit');
            case 'year':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfYear(), now()])->sum('profit');
            case 'lastYear':
                return Sale::whereBetween('sold_at', [Carbon::now()->startOfYear()->subYear(), Carbon::now()->startOfYear()->subDay()])->sum('profit');
            default:
                return 0;
        }
    }
}
