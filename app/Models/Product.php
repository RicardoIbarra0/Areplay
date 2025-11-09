<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'purchase_price', 'sale_price', 'stock', 'description', 'category_id', 'minimum_stock', 'barcode'
    ];

    protected $casts = [
        'minimum_stock' => 'integer',
    ];

    // Relación con ventas
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    // Relación con categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Verificar si está bajo stock mínimo
    public function isLowStock(): bool
    {
        return $this->minimum_stock > 0 && $this->stock <= $this->minimum_stock;
    }

    // Obtener margen de ganancia en porcentaje
    public function getProfitMarginAttribute(): float
    {
        if ($this->purchase_price > 0) {
            return (($this->sale_price - $this->purchase_price) / $this->purchase_price) * 100;
        }
        return 0;
    }

    // Relación con historial de precios
    public function priceHistory()
    {
        return $this->hasMany(PriceHistory::class);
    }
}

