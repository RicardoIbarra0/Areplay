<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Notification;
use App\Models\PriceHistory;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $stockFilter = $request->input('stock_filter');
        
        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('barcode', 'like', '%' . $search . '%');
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->when($stockFilter === 'low', function ($query) {
                return $query->whereColumn('stock', '<=', 'minimum_stock')
                    ->where('minimum_stock', '>', 0);
            })
            ->orderBy('name')
            ->paginate(10);

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $product = Product::create($request->validated());
            
            Notification::create([
                'user_id' => auth()->id(),
                'title' => 'Nuevo producto creado',
                'type' => 'product',
                'body' => auth()->user()->name . ' creó el producto ' . $product->name,
                'data' => ['product_id' => $product->id],
            ]);

            // Verificar stock bajo y crear notificación
            if ($product->isLowStock()) {
                Notification::create([
                    'user_id' => auth()->id(),
                    'title' => 'Stock bajo detectado',
                    'type' => 'low_stock',
                    'body' => "El producto {$product->name} tiene stock bajo ({$product->stock} unidades)",
                    'data' => ['product_id' => $product->id],
                ]);
            }

            // Limpiar caché del dashboard si existe
            if (class_exists(\App\Services\DashboardService::class)) {
                app(\App\Services\DashboardService::class)->clearCache();
            }

            return redirect()->route('products.index')->with('success', 'Producto creado exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error al crear producto: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Error al crear el producto. Por favor, intenta nuevamente.');
        }
    }
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function destroy($id)
{
    $product = Product::find($id);
    $product->delete();

    return redirect()->route('products.index')->with('success', 'Producto eliminado correctamente.');
}

    public function update(UpdateProductRequest $request, Product $product)
    {
        try {
            $oldPurchasePrice = $product->purchase_price;
            $oldSalePrice = $product->sale_price;
            
            $product->update($request->validated());
            
            // Registrar cambios de precios en historial
            if ($oldPurchasePrice != $product->purchase_price) {
                PriceHistory::create([
                    'product_id' => $product->id,
                    'old_price' => $oldPurchasePrice,
                    'new_price' => $product->purchase_price,
                    'changed_by' => auth()->id(),
                    'price_type' => 'purchase',
                    'reason' => 'Actualización manual',
                ]);
            }
            
            if ($oldSalePrice != $product->sale_price) {
                PriceHistory::create([
                    'product_id' => $product->id,
                    'old_price' => $oldSalePrice,
                    'new_price' => $product->sale_price,
                    'changed_by' => auth()->id(),
                    'price_type' => 'sale',
                    'reason' => 'Actualización manual',
                ]);
            }

            // Limpiar caché del dashboard si existe
            if (class_exists(\App\Services\DashboardService::class)) {
                app(\App\Services\DashboardService::class)->clearCache();
            }

            return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
        } catch (\Exception $e) {
            \Log::error('Error al actualizar producto: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Error al actualizar el producto. Por favor, intenta nuevamente.');
        }
    }
    public function show(Product $product)
    {
        $product->load(['sales.customer', 'sales.product', 'category']);
        $priceHistory = \App\Models\PriceHistory::where('product_id', $product->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        return view('products.show', compact('product', 'priceHistory'));
    }
}