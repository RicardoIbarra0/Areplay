<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuickActionController extends Controller
{
    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'action' => 'required|in:set,add,subtract',
        ]);

        try {
            $oldStock = $product->stock;
            
            switch ($request->action) {
                case 'set':
                    $product->stock = $request->stock;
                    break;
                case 'add':
                    $product->stock += $request->stock;
                    break;
                case 'subtract':
                    $product->stock = max(0, $product->stock - $request->stock);
                    break;
            }
            
            $product->save();
            
            // Limpiar caché
            if (class_exists(\App\Services\DashboardService::class)) {
                app(\App\Services\DashboardService::class)->clearCache();
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Stock actualizado correctamente',
                'new_stock' => $product->stock,
                'old_stock' => $oldStock,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar stock: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    public function getProductStats(Product $product)
    {
        $stats = [
            'total_vendido' => Sale::where('product_id', $product->id)->sum('quantity'),
            'total_ventas' => Sale::where('product_id', $product->id)->sum('total_price'),
            'ganancia_total' => Sale::where('product_id', $product->id)->sum('profit'),
            'ventas_ultimos_30_dias' => Sale::where('product_id', $product->id)
                ->where('sold_at', '>=', now()->subDays(30))
                ->sum('quantity'),
        ];
        
        return response()->json($stats);
    }
}

