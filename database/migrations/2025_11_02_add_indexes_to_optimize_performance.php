<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Agregar índices para mejorar performance de consultas frecuentes
            if (!$this->indexExists('sales', 'sales_sold_at_index')) {
                $table->index('sold_at', 'sales_sold_at_index');
            }
            if (!$this->indexExists('sales', 'sales_product_id_index')) {
                $table->index('product_id', 'sales_product_id_index');
            }
            if (!$this->indexExists('sales', 'sales_customer_id_index')) {
                $table->index('customer_id', 'sales_customer_id_index');
            }
            if (!$this->indexExists('sales', 'sales_user_id_index')) {
                $table->index('user_id', 'sales_user_id_index');
            }
            if (!$this->indexExists('sales', 'sales_sale_id_index')) {
                $table->index('sale_id', 'sales_sale_id_index');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (!$this->indexExists('products', 'products_stock_index')) {
                $table->index('stock', 'products_stock_index');
            }
            if (!$this->indexExists('products', 'products_name_index')) {
                $table->index('name', 'products_name_index');
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            if (!$this->indexExists('invoices', 'invoices_customer_id_index')) {
                $table->index('customer_id', 'invoices_customer_id_index');
            }
            if (!$this->indexExists('invoices', 'invoices_invoice_date_index')) {
                $table->index('invoice_date', 'invoices_invoice_date_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex('sales_sold_at_index');
            $table->dropIndex('sales_product_id_index');
            $table->dropIndex('sales_customer_id_index');
            $table->dropIndex('sales_user_id_index');
            $table->dropIndex('sales_sale_id_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_stock_index');
            $table->dropIndex('products_name_index');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex('invoices_customer_id_index');
            $table->dropIndex('invoices_invoice_date_index');
        });
    }

    private function indexExists(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $databaseName = $connection->getDatabaseName();
        
        $result = $connection->select("
            SELECT COUNT(*) as count 
            FROM information_schema.statistics 
            WHERE table_schema = ? 
            AND table_name = ? 
            AND index_name = ?
        ", [$databaseName, $table, $index]);

        return $result[0]->count > 0;
    }
};

