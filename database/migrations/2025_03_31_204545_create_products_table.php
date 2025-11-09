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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->decimal('purchase_price', 10, 2); // Precio de compra
        $table->decimal('sale_price', 10, 2); // Precio de venta
        $table->integer('stock'); // Stock disponible
        $table->text('description')->nullable(); // Descripción (opcional)
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('products');
}

};
