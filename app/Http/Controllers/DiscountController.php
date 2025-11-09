<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::with(['product', 'category'])
            ->orderBy('start_date', 'desc')
            ->paginate(15);
            
        return view('discounts.index', compact('discounts'));
    }
    
    public function create()
    {
        $products = Product::orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        
        return view('discounts.create', compact('products', 'categories'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'scope' => 'required|in:product,category,all',
            'product_id' => 'nullable|required_if:scope,product|exists:products,id',
            'category_id' => 'nullable|required_if:scope,category|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'min_quantity' => 'nullable|integer|min:1',
            'max_uses' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        Discount::create($validated);
        
        return redirect()->route('discounts.index')
            ->with('success', 'Descuento creado exitosamente.');
    }
    
    public function edit(Discount $discount)
    {
        $products = Product::orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        
        return view('discounts.edit', compact('discount', 'products', 'categories'));
    }
    
    public function update(Request $request, Discount $discount)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'scope' => 'required|in:product,category,all',
            'product_id' => 'nullable|required_if:scope,product|exists:products,id',
            'category_id' => 'nullable|required_if:scope,category|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'min_quantity' => 'nullable|integer|min:1',
            'max_uses' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:500',
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        $discount->update($validated);
        
        return redirect()->route('discounts.index')
            ->with('success', 'Descuento actualizado exitosamente.');
    }
    
    public function destroy(Discount $discount)
    {
        $discount->delete();
        
        return redirect()->route('discounts.index')
            ->with('success', 'Descuento eliminado exitosamente.');
    }
}

