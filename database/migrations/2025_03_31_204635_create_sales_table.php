<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Relación con el producto
            $table->integer('quantity'); // Cantidad vendida
            $table->decimal('sale_price', 10, 2); // Precio de venta
            $table->decimal('purchase_price', 10, 2); // Precio de compra
            $table->decimal('profit', 10, 2); // Ganancia obtenida
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('sales');
    }
    
};
