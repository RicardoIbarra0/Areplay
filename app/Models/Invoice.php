<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'customer_id',
        'invoice_number',
        'invoice_date',
        'invoice_pdf',
    ];

    // Relación con el modelo Sale
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // Relación con el modelo Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}