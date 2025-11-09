<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'old_price',
        'new_price',
        'changed_by',
        'price_type',
        'reason',
    ];

    protected $casts = [
        'old_price' => 'decimal:2',
        'new_price' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getPriceChangeAttribute(): float
    {
        return $this->new_price - $this->old_price;
    }

    public function getPriceChangePercentageAttribute(): float
    {
        if ($this->old_price == 0) return 0;
        return (($this->new_price - $this->old_price) / $this->old_price) * 100;
    }
}

