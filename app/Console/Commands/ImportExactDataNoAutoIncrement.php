<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Invoice;
use App\Models\CashClosure;
use Illuminate\Support\Facades\Hash;

class ImportExactDataNoAutoIncrement extends Command
{
    protected $signature = 'import:exact-data-no-auto';
    protected $description = 'Importar datos exactos sin auto-increment';

    public function handle()
    {
        $this->info('🧹 Limpiando datos actuales...');
        
        // Deshabilitar restricciones de claves foráneas temporalmente
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Limpiar datos actuales (excepto usuarios)
        DB::table('sales')->truncate();
        DB::table('products')->truncate();
        DB::table('customers')->truncate();
        DB::table('invoices')->truncate();
        DB::table('cash_closures')->truncate();
        
        // Rehabilitar restricciones de claves foráneas
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->info('✅ Datos actuales eliminados');
        
        $this->info('📥 Importando datos exactos sin auto-increment...');
        
        // Importar productos exactos
        $this->importProductsExact();
        
        // Importar clientes exactos
        $this->importCustomersExact();
        
        // Importar ventas exactas
        $this->importSalesExact();
        
        $this->info('✅ Importación exacta completada exitosamente!');
    }
    
    private function importProductsExact()
    {
        $csvFile = storage_path('exports/products.csv');
        if (!file_exists($csvFile)) {
            $this->warn('Archivo products.csv no encontrado');
            return;
        }
        
        $handle = fopen($csvFile, 'r');
        $header = fgetcsv($handle); // Saltar encabezados
        
        $count = 0;
        while (($data = fgetcsv($handle)) !== false) {
            // Usar los datos exactos del CSV sin modificar nada
            // Verificar que tenemos suficientes columnas
            if (count($data) >= 8) {
                // Insertar directamente en la base de datos sin usar Eloquent
                DB::table('products')->insert([
                    'id' => $data[0],
                    'name' => $data[1],
                    'purchase_price' => $data[2],
                    'sale_price' => $data[3],
                    'stock' => $data[4],
                    'description' => $data[5] ?? null,
                    'created_at' => $data[6] ?? now(),
                    'updated_at' => $data[7] ?? now(),
                ]);
                $count++;
            } else {
                $this->warn("Fila de producto incompleta, saltando: " . implode(',', $data));
            }
        }
        fclose($handle);
        
        $this->info("✅ Productos importados exactamente: {$count}");
    }
    
    private function importCustomersExact()
    {
        $csvFile = storage_path('exports/customers.csv');
        if (!file_exists($csvFile)) {
            $this->warn('Archivo customers.csv no encontrado');
            return;
        }
        
        $handle = fopen($csvFile, 'r');
        $header = fgetcsv($handle); // Saltar encabezados
        
        $count = 0;
        while (($data = fgetcsv($handle)) !== false) {
            // Usar los datos exactos del CSV, incluyendo "SIN NOMBRE" y emails vacíos
            $email = $data[2] ?: 'cliente_' . $data[0] . '@sinemail.com';
            
            DB::table('customers')->insert([
                'id' => $data[0],
                'name' => $data[1], // Mantener "SIN NOMBRE" exactamente como está
                'email' => $email,
                'ci' => $data[3] ?: null,
                'phone' => $data[4] ?: null,
                'address' => $data[5] ?: null,
                'created_at' => $data[6] ?? now(),
                'updated_at' => $data[7] ?? now(),
            ]);
            $count++;
        }
        fclose($handle);
        
        $this->info("✅ Clientes importados exactamente: {$count}");
    }
    
    private function importSalesExact()
    {
        $csvFile = storage_path('exports/sales.csv');
        if (!file_exists($csvFile)) {
            $this->warn('Archivo sales.csv no encontrado');
            return;
        }
        
        $handle = fopen($csvFile, 'r');
        $header = fgetcsv($handle); // Saltar encabezados
        
        $count = 0;
        $skipped = 0;
        while (($data = fgetcsv($handle)) !== false) {
            // Verificar que el producto existe
            $productId = $data[1];
            if (!DB::table('products')->where('id', $productId)->exists()) {
                $this->warn("Producto ID {$productId} no existe, saltando venta ID {$data[0]}...");
                $skipped++;
                continue;
            }
            
            // Usar los datos exactos del CSV respetando el orden original
            DB::table('sales')->insert([
                'id' => $data[0],
                'product_id' => $data[1],
                'quantity' => $data[2],
                'sale_price' => $data[3],
                'purchase_price' => $data[4],
                'profit' => $data[5],
                'created_at' => $data[6],
                'updated_at' => $data[7],
                'total_price' => $data[8],
                'customer_id' => $data[9],
                'sold_at' => $data[10],
                'sale_id' => $data[11] ?: null,
                'user_id' => 1, // Asignar al primer usuario
            ]);
            $count++;
        }
        fclose($handle);
        
        $this->info("✅ Ventas importadas exactamente: {$count}");
        if ($skipped > 0) {
            $this->warn("⚠️ Ventas saltadas (productos no encontrados): {$skipped}");
        }
    }
}
