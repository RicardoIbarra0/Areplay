<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashClosure extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'closure_date',
        'opening_amount',
        'closing_amount',
        'total_sales',
        'total_transactions',
        'expected_amount',
        'difference',
        'notes',
        'status',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'closure_date' => 'date',
        'opening_amount' => 'decimal:2',
        'closing_amount' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'expected_amount' => 'decimal:2',
        'difference' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class, 'user_id', 'user_id')
                    ->whereDate('sold_at', $this->closure_date);
    }

    public function calculateTotals()
    {
        $sales = $this->sales;
        
        $this->total_sales = $sales->sum('total_price');
        $this->total_transactions = $sales->count();
        $this->expected_amount = $this->opening_amount + $this->total_sales;
        $this->difference = $this->closing_amount - $this->expected_amount;
        
        $this->save();
    }
}