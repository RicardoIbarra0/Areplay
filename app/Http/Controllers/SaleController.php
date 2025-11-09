<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function destroy(Sale $sale): RedirectResponse
    {
        DB::transaction(function () use ($sale) {
            $product = Product::find($sale->product_id);
            if ($product) {
                $product->stock += $sale->quantity;
                $product->save();
            }

            // Eliminar facturas asociadas a esta venta si existen
            Invoice::where('sale_id', $sale->id)->delete();

            $sale->delete();
        });

        return back()->with('success', 'Venta eliminada y stock revertido.');
    }

    public function destroyGroup(string $saleId): RedirectResponse
    {
        DB::transaction(function () use ($saleId) {
            $sales = Sale::where('sale_id', $saleId)->get();

            foreach ($sales as $sale) {
                $product = Product::find($sale->product_id);
                if ($product) {
                    $product->stock += $sale->quantity;
                    $product->save();
                }

                // Eliminar facturas asociadas a la primera venta del grupo y/o con ese identificador
                Invoice::where('sale_id', $sale->id)->delete();

                $sale->delete();
            }
        });

        return back()->with('success', 'Venta completa eliminada y stock revertido.');
    }
}


