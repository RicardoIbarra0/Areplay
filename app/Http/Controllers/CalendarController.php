<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CalendarController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasPermission('view_sales')) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para acceder a esta sección.');
        }
        
        return view('calendar.index');
    }
    
    public function getSalesByDate(Request $request)
    {
        if (!auth()->user()->hasPermission('view_sales')) {
            return response()->json(['error' => 'Sin permisos'], 403);
        }
        
        $request->validate([
            'date' => 'required|date',
        ]);
        
        try {
            $date = Carbon::parse($request->date);
            $startOfDay = $date->copy()->startOfDay();
            $endOfDay = $date->copy()->endOfDay();
            
            $sales = Sale::with([
                    'product' => function($query) {
                        $query->select('id', 'name');
                    },
                    'customer' => function($query) {
                        $query->select('id', 'name');
                    },
                    'user' => function($query) {
                        $query->select('id', 'name');
                    }
                ])
                ->whereBetween('sold_at', [$startOfDay, $endOfDay])
                ->orderBy('sold_at', 'desc')
                ->get();
            
            // Agrupar por sale_id si existe
            $groupedSales = $sales->groupBy('sale_id');
            
            $result = [
                'date' => $date->format('Y-m-d'),
                'date_formatted' => $date->format('d/m/Y'),
                'total_sales' => $sales->count(),
                'total_amount' => $sales->sum('total_price'),
                'total_profit' => $sales->sum('profit'),
                'groups' => $groupedSales->map(function ($group) {
                    $firstSale = $group->first();
                    if (!$firstSale) {
                        return null;
                    }
                    return [
                        'sale_id' => $firstSale->sale_id ?? $firstSale->id,
                        'customer' => $firstSale->customer->name ?? 'Sin Cliente',
                        'user' => $firstSale->user->name ?? 'N/A',
                        'sold_at' => $firstSale->sold_at ? $firstSale->sold_at->format('H:i:s') : 'N/A',
                        'items' => $group->map(function ($sale) {
                            if (!$sale) {
                                return null;
                            }
                            return [
                                'id' => $sale->id ?? 0,
                                'product' => $sale->product->name ?? 'N/A',
                                'quantity' => $sale->quantity ?? 0,
                                'sale_price' => $sale->sale_price ?? 0,
                                'total_price' => $sale->total_price ?? 0,
                                'payment_method' => $sale->payment_method ?? 'efectivo',
                            ];
                        })->filter()->values(),
                        'total' => $group->sum('total_price') ?? 0,
                        'profit' => $group->sum('profit') ?? 0,
                    ];
                })->filter()->values(),
            ];
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getSalesForMonth(Request $request)
    {
        if (!auth()->user()->hasPermission('view_sales')) {
            return response()->json(['error' => 'Sin permisos'], 403);
        }
        
        $request->validate([
            'year' => 'required|integer|min:2020|max:2100',
            'month' => 'required|integer|min:1|max:12',
        ]);
        
        try {
            $startDate = Carbon::create($request->year, $request->month, 1)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
            
            // Obtener ventas agrupadas por día
            $sales = Sale::select(
                    DB::raw('DATE(sold_at) as date'),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('SUM(total_price) as total'),
                    DB::raw('SUM(profit) as profit')
                )
                ->whereBetween('sold_at', [$startDate, $endDate])
                ->groupBy(DB::raw('DATE(sold_at)'))
                ->get()
                ->keyBy('date');
            
            // Crear array con todos los días del mes
            $calendarData = [];
            $currentDate = $startDate->copy();
            
            while ($currentDate <= $endDate) {
                $dateStr = $currentDate->format('Y-m-d');
                $daySales = $sales->get($dateStr);
                
                $calendarData[] = [
                    'date' => $dateStr,
                    'day' => $currentDate->day,
                    'has_sales' => $daySales !== null,
                    'count' => $daySales ? $daySales->count : 0,
                    'total' => $daySales ? (float)$daySales->total : 0,
                    'profit' => $daySales ? (float)$daySales->profit : 0,
                ];
                
                $currentDate->addDay();
            }
            
            return response()->json([
                'year' => $request->year,
                'month' => $request->month,
                'month_name' => $startDate->locale('es')->monthName,
                'days' => $calendarData,
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function getSalesForWeek(Request $request)
    {
        if (!auth()->user()->hasPermission('view_sales')) {
            return response()->json(['error' => 'Sin permisos'], 403);
        }
        
        $request->validate([
            'year' => 'required|integer|min:2020|max:2100',
            'month' => 'required|integer|min:1|max:12',
            'day' => 'required|integer|min:1|max:31',
        ]);
        
        try {
            $date = Carbon::create($request->year, $request->month, $request->day);
            $startOfWeek = $date->copy()->startOfWeek(Carbon::MONDAY);
            $endOfWeek = $date->copy()->endOfWeek(Carbon::SUNDAY);
            
            // Obtener ventas agrupadas por día
            // Solo agrupar por DATE para cumplir con sql_mode=only_full_group_by
            $sales = Sale::select(
                    DB::raw('DATE(sold_at) as date'),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('SUM(total_price) as total'),
                    DB::raw('SUM(profit) as profit')
                )
                ->whereBetween('sold_at', [$startOfWeek, $endOfWeek])
                ->groupBy(DB::raw('DATE(sold_at)'))
                ->orderBy('date')
                ->get()
                ->keyBy('date');
            
            // Crear array con todos los días de la semana
            $weekData = [];
            $currentDate = $startOfWeek->copy();
            
            while ($currentDate <= $endOfWeek) {
                $dateStr = $currentDate->format('Y-m-d');
                $daySales = $sales->get($dateStr);
                
                // Obtener nombre del día de forma segura
                try {
                    $dayName = $currentDate->locale('es')->dayName;
                } catch (\Exception $e) {
                    // Fallback si el locale falla
                    $dayNames = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                    $dayName = $dayNames[$currentDate->dayOfWeek] ?? 'N/A';
                }
                
                $weekData[] = [
                    'date' => $dateStr,
                    'day' => (int)$currentDate->day,
                    'day_name' => $dayName,
                    'has_sales' => $daySales !== null,
                    'count' => $daySales ? (int)$daySales->count : 0,
                    'total' => $daySales ? (float)$daySales->total : 0,
                    'profit' => $daySales ? (float)$daySales->profit : 0,
                ];
                
                $currentDate->addDay();
            }
            
            // Calcular totales de forma segura
            $totalWeek = $sales->sum('total') ?? 0;
            $totalProfitWeek = $sales->sum('profit') ?? 0;
            $totalCountWeek = $sales->sum('count') ?? 0;
            
            return response()->json([
                'year' => (int)$request->year,
                'month' => (int)$request->month,
                'day' => (int)$request->day,
                'week_start' => $startOfWeek->format('Y-m-d'),
                'week_end' => $endOfWeek->format('Y-m-d'),
                'week_start_formatted' => $startOfWeek->format('d/m/Y'),
                'week_end_formatted' => $endOfWeek->format('d/m/Y'),
                'days' => $weekData,
                'total_week' => (float)$totalWeek,
                'total_profit_week' => (float)$totalProfitWeek,
                'total_count_week' => (int)$totalCountWeek,
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error en getSalesForWeek: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return response()->json([
                'error' => $e->getMessage(),
                'days' => [], // Asegurar que siempre haya un array
                'total_week' => 0,
                'total_profit_week' => 0,
                'total_count_week' => 0,
            ], 500);
        }
    }
    
    public function getSalesForYear(Request $request)
    {
        if (!auth()->user()->hasPermission('view_sales')) {
            return response()->json(['error' => 'Sin permisos'], 403);
        }
        
        $request->validate([
            'year' => 'required|integer|min:2020|max:2100',
        ]);
        
        try {
            $startDate = Carbon::create($request->year, 1, 1)->startOfYear();
            $endDate = $startDate->copy()->endOfYear();
            
            // Obtener ventas agrupadas por mes
            $sales = Sale::select(
                    DB::raw('MONTH(sold_at) as month'),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('SUM(total_price) as total'),
                    DB::raw('SUM(profit) as profit')
                )
                ->whereBetween('sold_at', [$startDate, $endDate])
                ->groupBy(DB::raw('MONTH(sold_at)'))
                ->get()
                ->keyBy('month');
            
            // Crear array con todos los meses del año
            $yearData = [];
            $monthNames = [
                'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ];
            
            for ($month = 1; $month <= 12; $month++) {
                $monthSales = $sales->get($month);
                
                $yearData[] = [
                    'month' => $month,
                    'month_name' => $monthNames[$month - 1],
                    'has_sales' => $monthSales !== null,
                    'count' => $monthSales ? $monthSales->count : 0,
                    'total' => $monthSales ? (float)$monthSales->total : 0,
                    'profit' => $monthSales ? (float)$monthSales->profit : 0,
                ];
            }
            
            return response()->json([
                'year' => $request->year,
                'months' => $yearData,
                'total_year' => $sales->sum('total'),
                'total_profit_year' => $sales->sum('profit'),
                'total_count_year' => $sales->sum('count'),
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
