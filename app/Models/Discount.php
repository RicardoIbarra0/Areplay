<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'value',
        'scope',
        'product_id',
        'category_id',
        'start_date',
        'end_date',
        'min_quantity',
        'is_active',
        'max_uses',
        'used_count',
        'description',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'min_quantity' => 'integer',
        'max_uses' => 'integer',
        'used_count' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = Carbon::now();
        if ($now->lt($this->start_date) || $now->gt($this->end_date)) {
            return false;
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(float $originalPrice, int $quantity = 1): float
    {
        if (!$this->isActive()) {
            return 0;
        }

        if ($this->min_quantity && $quantity < $this->min_quantity) {
            return 0;
        }

        if ($this->type === 'percentage') {
            return ($originalPrice * $this->value) / 100;
        }

        return min($this->value, $originalPrice); // No más que el precio original
    }
}

