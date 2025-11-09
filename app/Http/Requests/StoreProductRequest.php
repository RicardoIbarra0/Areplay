<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|min:2',
            'purchase_price' => 'required|numeric|min:0|max:999999.99',
            'sale_price' => 'required|numeric|min:0|gt:purchase_price',
            'stock' => 'required|integer|min:0|max:999999',
            'minimum_stock' => 'nullable|integer|min:0|max:999999',
            'barcode' => 'nullable|string|max:50|unique:products,barcode',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'purchase_price.required' => 'El precio de compra es obligatorio.',
            'purchase_price.numeric' => 'El precio de compra debe ser un número.',
            'purchase_price.min' => 'El precio de compra no puede ser negativo.',
            'sale_price.required' => 'El precio de venta es obligatorio.',
            'sale_price.gt' => 'El precio de venta debe ser mayor al precio de compra.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'purchase_price' => str_replace(',', '.', $this->purchase_price ?? ''),
            'sale_price' => str_replace(',', '.', $this->sale_price ?? ''),
        ]);
    }
}

