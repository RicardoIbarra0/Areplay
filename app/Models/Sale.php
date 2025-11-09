<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 
        'quantity', 
        'sale_price', 
        'payment_method',
        'purchase_price', 
        'profit', 
        'total_price',
        'customer_id',
        'user_id',
        'sold_at',
        'sale_id',
    ];

    // Definimos el cast para sold_at para asegurarnos de que sea una instancia de Carbon
    protected $casts = [
        'sold_at' => 'datetime',  // Esto convierte sold_at automáticamente a un objeto Carbon
    ];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);  // Relación con Customer
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Puedes agregar un método para calcular la ganancia si es necesario
    public function calculateProfit()
    {
        $totalPrice = $this->sale_price * $this->quantity;
        $this->profit = $totalPrice - ($this->purchase_price * $this->quantity);
        $this->total_price = $totalPrice;
    }

    // También puedes agregar la lógica de asignar los valores al modelo antes de guardar si lo necesitas.
    public static function boot()
    {
        parent::boot();

        static::creating(function ($sale) {
            $sale->calculateProfit(); // Asegúrate de calcular la ganancia antes de guardar
        });
    }
}
