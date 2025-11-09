<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Notification;
use Illuminate\Console\Command;

class CheckLowStock extends Command
{
    protected $signature = 'products:check-low-stock';
    protected $description = 'Verifica productos con stock bajo y crea notificaciones';

    public function handle()
    {
        $products = Product::whereColumn('stock', '<=', 'minimum_stock')
            ->where('minimum_stock', '>', 0)
            ->get();

        $count = 0;

        foreach ($products as $product) {
            // Verificar si ya hay una notificación reciente para este producto
            $recentNotification = \App\Models\Notification::where('type', 'low_stock')
                ->where('data->product_id', $product->id)
                ->where('created_at', '>', now()->subHours(24))
                ->exists();

            if (!$recentNotification) {
                Notification::create([
                    'user_id' => 1, // Admin o primer usuario
                    'title' => 'Stock bajo',
                    'type' => 'low_stock',
                    'body' => "El producto {$product->name} tiene stock bajo ({$product->stock} unidades). Stock mínimo: {$product->minimum_stock}",
                    'data' => [
                        'product_id' => $product->id,
                        'stock' => $product->stock,
                        'minimum_stock' => $product->minimum_stock,
                    ],
                ]);
                $count++;
            }
        }

        $this->info("Se crearon {$count} notificaciones de stock bajo.");
        return 0;
    }
}

