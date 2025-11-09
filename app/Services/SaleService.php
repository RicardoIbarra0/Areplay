<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SaleService
{
    public function processSale(array $cart, int $customerId, string $paymentMethod): array
    {
        $saleId = Str::uuid();
        $sales = [];

        try {
            DB::beginTransaction();

            foreach ($cart as $productId => $details) {
                $product = Product::lockForUpdate()->find($productId);

                if (!$product) {
                    throw new \Exception("Producto con ID {$productId} no encontrado.");
                }

                // Usar el precio modificado del carrito (puede tener descuento aplicado)
                $salePrice = floatval($details['price']); // Precio final con descuentos aplicados
                $quantity = intval($details['quantity']);
                
                if ($product->stock < $quantity) {
                    throw new \Exception("Stock insuficiente para el producto: {$product->name}. Stock disponible: {$product->stock}.");
                }

                $totalPrice = $salePrice * $quantity;
                $profit = $totalPrice - ($product->purchase_price * $quantity);

                $sale = Sale::create([
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'sale_price' => $salePrice, // Precio final con descuentos aplicados
                    'payment_method' => $paymentMethod,
                    'purchase_price' => $product->purchase_price,
                    'profit' => $profit,
                    'total_price' => $totalPrice, // Total con precios modificados
                    'customer_id' => $customerId,
                    'user_id' => Auth::id(),
                    'sold_at' => now(),
                    'sale_id' => $saleId,
                ]);

                $product->decrement('stock', $quantity);

                $sales[] = $sale;
            }

            DB::commit();

            $this->createSaleNotification(count($sales), $saleId);

            return $sales;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al procesar la venta', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'cart' => $cart,
                'customer_id' => $customerId,
                'user_id' => Auth::id(),
            ]);
            throw $e;
        }
    }

    private function createSaleNotification(int $itemsCount, string $saleId): void
    {
        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Venta completada',
            'type' => 'sale',
            'body' => (Auth::user()->name ?? 'Usuario') . ' registró una venta (' . $itemsCount . ' items)',
            'data' => ['sale_id' => $saleId],
        ]);
    }
}

