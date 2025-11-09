<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Categoría (se agregará en otra migración con foreign key)
            
            // Stock mínimo para alertas
            $table->integer('minimum_stock')->default(10)->after('stock');
            
            // Código de barras
            $table->string('barcode', 50)->nullable()->unique()->after('name');
            
            // Índice para búsqueda rápida por código de barras
            $table->index('barcode');
            $table->index('minimum_stock');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['barcode']);
            $table->dropIndex(['minimum_stock']);
            $table->dropColumn(['minimum_stock', 'barcode']);
        });
    }
};

