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

class ImportOldData extends Command
{
    protected $signature = 'import:old-data';
    protected $description = 'Importar datos antiguos desde storage/exports';

    public function handle()
    {
        $this->info('🧹 Limpiando datos de prueba...');
        
        // Deshabilitar restricciones de claves foráneas temporalmente
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Limpiar datos de prueba (excepto usuarios)
        DB::table('sales')->truncate();
        DB::table('products')->truncate();
        DB::table('customers')->truncate();
        DB::table('invoices')->truncate();
        DB::table('cash_closures')->truncate();
        
        // Rehabilitar restricciones de claves foráneas
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->info('✅ Datos de prueba eliminados');
        
        $this->info('📥 Importando datos antiguos...');
        
        // Importar productos
        $this->importProducts();
        
        // Importar clientes
        $this->importCustomers();
        
        // Importar ventas
        $this->importSales();
        
        // Importar facturas
        $this->importInvoices();
        
        // Crear usuario Gabo
        $this->createGaboUser();
        
        $this->info('✅ Importación completada exitosamente!');
    }
    
    private function importProducts()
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
            // Limpiar y validar los datos
            $purchasePrice = is_numeric($data[2]) ? $data[2] : 0;
            $salePrice = is_numeric($data[3]) ? $data[3] : 0;
            $stock = is_numeric($data[4]) ? $data[4] : 0;
            
            Product::create([
                'id' => $data[0],
                'name' => trim($data[1]),
                'purchase_price' => $purchasePrice,
                'sale_price' => $salePrice,
                'stock' => $stock,
                'description' => isset($data[5]) ? trim($data[5]) : null,
                'created_at' => isset($data[6]) ? $data[6] : now(),
                'updated_at' => isset($data[7]) ? $data[7] : now(),
            ]);
            $count++;
        }
        fclose($handle);
        
        $this->info("✅ Productos importados: {$count}");
    }
    
    private function importCustomers()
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
            $email = isset($data[2]) ? trim($data[2]) : null;
            // Si el email está vacío, generar uno único
            if (empty($email)) {
                $email = 'cliente_' . $data[0] . '@sinemail.com';
            }
            
            Customer::create([
                'id' => $data[0],
                'name' => trim($data[1]),
                'email' => $email,
                'phone' => isset($data[3]) ? trim($data[3]) : null,
                'ci' => isset($data[4]) ? trim($data[4]) : null,
                'address' => isset($data[5]) ? trim($data[5]) : null,
                'created_at' => isset($data[6]) ? $data[6] : now(),
                'updated_at' => isset($data[7]) ? $data[7] : now(),
            ]);
            $count++;
        }
        fclose($handle);
        
        $this->info("✅ Clientes importados: {$count}");
    }
    
    private function importSales()
    {
        $csvFile = storage_path('exports/sales.csv');
        if (!file_exists($csvFile)) {
            $this->warn('Archivo sales.csv no encontrado');
            return;
        }
        
        $handle = fopen($csvFile, 'r');
        $header = fgetcsv($handle); // Saltar encabezados
        
        $count = 0;
        while (($data = fgetcsv($handle)) !== false) {
            // Verificar que el producto existe
            $productId = $data[1];
            if (!Product::find($productId)) {
                $this->warn("Producto ID {$productId} no existe, saltando venta...");
                continue;
            }
            
            // Limpiar y validar los datos
            $customerId = isset($data[7]) && is_numeric($data[7]) ? $data[7] : 1;
            $userId = 1; // Siempre asignar al primer usuario (administrador)
            
            // Validar fecha
            $soldAt = now();
            if (isset($data[9]) && !empty($data[9]) && $data[9] !== '1969-12-31 20:00:01') {
                try {
                    $soldAt = \Carbon\Carbon::parse($data[9]);
                } catch (\Exception $e) {
                    $soldAt = now();
                }
            }
            
            Sale::create([
                'id' => $data[0],
                'product_id' => $productId,
                'quantity' => is_numeric($data[2]) ? $data[2] : 1,
                'sale_price' => is_numeric($data[3]) ? $data[3] : 0,
                'purchase_price' => is_numeric($data[4]) ? $data[4] : 0,
                'profit' => is_numeric($data[5]) ? $data[5] : 0,
                'total_price' => is_numeric($data[6]) ? $data[6] : 0,
                'customer_id' => $customerId,
                'user_id' => $userId,
                'sold_at' => $soldAt,
                'sale_id' => isset($data[10]) ? $data[10] : null,
                'created_at' => isset($data[11]) ? $data[11] : now(),
                'updated_at' => isset($data[12]) ? $data[12] : now(),
            ]);
            $count++;
        }
        fclose($handle);
        
        $this->info("✅ Ventas importadas: {$count}");
    }
    
    private function importInvoices()
    {
        $csvFile = storage_path('exports/invoices.csv');
        if (!file_exists($csvFile)) {
            $this->warn('Archivo invoices.csv no encontrado');
            return;
        }
        
        $handle = fopen($csvFile, 'r');
        $header = fgetcsv($handle); // Saltar encabezados
        
        $count = 0;
        while (($data = fgetcsv($handle)) !== false) {
            // Verificar que tenemos suficientes datos
            if (count($data) < 5) {
                $this->warn("Fila de factura incompleta, saltando...");
                continue;
            }
            
            Invoice::create([
                'id' => $data[0],
                'sale_id' => isset($data[1]) ? $data[1] : null,
                'customer_id' => isset($data[2]) ? $data[2] : 1,
                'invoice_number' => isset($data[3]) ? $data[3] : 'INV-' . $data[0],
                'invoice_date' => isset($data[4]) ? $data[4] : now(),
                'invoice_pdf' => isset($data[5]) ? $data[5] : null,
                'created_at' => isset($data[6]) ? $data[6] : now(),
                'updated_at' => isset($data[7]) ? $data[7] : now(),
            ]);
            $count++;
        }
        fclose($handle);
        
        $this->info("✅ Facturas importadas: {$count}");
    }
    
    private function createGaboUser()
    {
        // Buscar el rol de administrador
        $adminRole = \App\Models\Role::where('name', 'admin')->first();
        
        if (!$adminRole) {
            $this->warn('Rol de administrador no encontrado');
            return;
        }
        
        // Crear usuario Gabo
        $gabo = User::create([
            'name' => 'Gabo',
            'email' => 'gabo@areplay.com',
            'password' => Hash::make('gabo123'),
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);
        
        $this->info("✅ Usuario Gabo creado: gabo@areplay.com / gabo123");
    }
}