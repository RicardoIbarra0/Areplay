<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function globalSearch(Request $request)
    {
        $query = $request->input('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'products' => [],
                'customers' => [],
                'sales' => []
            ]);
        }
        
        $results = [
            'products' => Product::where('name', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->with('category')
                ->limit(5)
                ->get()
                ->map(function($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'stock' => $product->stock,
                        'price' => $product->sale_price,
                        'category' => $product->category->name ?? null,
                        'url' => route('products.show', $product->id),
                        'type' => 'product'
                    ];
                }),
            
            'customers' => Customer::where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->orWhere('ci', 'like', "%{$query}%")
                ->limit(5)
                ->get()
                ->map(function($customer) {
                    return [
                        'id' => $customer->id,
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'url' => route('customers.show', $customer->id),
                        'type' => 'customer'
                    ];
                }),
        ];
        
        return response()->json($results);
    }
}

