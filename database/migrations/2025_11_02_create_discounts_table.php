<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nombre de la promoción
            $table->enum('type', ['percentage', 'fixed'])->default('percentage'); // Porcentaje o monto fijo
            $table->decimal('value', 10, 2); // Valor del descuento
            $table->enum('scope', ['product', 'category', 'all'])->default('product'); // Alcance
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('min_quantity')->nullable(); // Cantidad mínima para aplicar
            $table->boolean('is_active')->default(true);
            $table->integer('max_uses')->nullable(); // Máximo de usos
            $table->integer('used_count')->default(0); // Usos actuales
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index('is_active');
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};

