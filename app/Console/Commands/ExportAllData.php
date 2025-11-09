<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Invoice;
use App\Models\User;
use App\Models\CashClosure;
use Illuminate\Support\Facades\Storage;

class ExportAllData extends Command
{
    protected $signature = 'export:all-data {--path=storage/backups}';
    protected $description = 'Exportar todos los datos del sistema a archivos CSV';

    public function handle()
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $basePath = $this->option('path') . '/backup_' . $timestamp;
        
        // Crear directorio si no existe
        if (!file_exists($basePath)) {
            mkdir($basePath, 0755, true);
        }

        $this->info("Iniciando exportación de datos...");
        $this->info("Guardando en: {$basePath}");

        // Exportar productos
        $this->exportProducts($basePath);
        
        // Exportar clientes
        $this->exportCustomers($basePath);
        
        // Exportar ventas
        $this->exportSales($basePath);
        
        // Exportar facturas
        $this->exportInvoices($basePath);
        
        // Exportar usuarios
        $this->exportUsers($basePath);
        
        // Exportar cierres de caja
        $this->exportCashClosures($basePath);

        $this->info("✅ Exportación completada exitosamente en: {$basePath}");
        
        return 0;
    }

    private function exportProducts($basePath)
    {
        $this->info("Exportando productos...");
        
        $products = Product::all();
        $file = fopen($basePath . '/products.csv', 'w');
        
        // Encabezados
        fputcsv($file, [
            'id', 'name', 'description', 'purchase_price', 'sale_price', 
            'stock', 'category', 'created_at', 'updated_at'
        ]);
        
        foreach ($products as $product) {
            fputcsv($file, [
                $product->id,
                $product->name,
                $product->description,
                $product->purchase_price,
                $product->sale_price,
                $product->stock,
                $product->category,
                $product->created_at,
                $product->updated_at
            ]);
        }
        
        fclose($file);
        $this->info("✓ Productos exportados: " . $products->count());
    }

    private function exportCustomers($basePath)
    {
        $this->info("Exportando clientes...");
        
        $customers = Customer::all();
        $file = fopen($basePath . '/customers.csv', 'w');
        
        // Encabezados
        fputcsv($file, [
            'id', 'name', 'email', 'phone', 'ci', 'address', 'created_at', 'updated_at'
        ]);
        
        foreach ($customers as $customer) {
            fputcsv($file, [
                $customer->id,
                $customer->name,
                $customer->email,
                $customer->phone,
                $customer->ci,
                $customer->address,
                $customer->created_at,
                $customer->updated_at
            ]);
        }
        
        fclose($file);
        $this->info("✓ Clientes exportados: " . $customers->count());
    }

    private function exportSales($basePath)
    {
        $this->info("Exportando ventas...");
        
        $sales = Sale::with(['product', 'customer', 'user'])->get();
        $file = fopen($basePath . '/sales.csv', 'w');
        
        // Encabezados
        fputcsv($file, [
            'id', 'product_id', 'product_name', 'customer_id', 'customer_name', 
            'user_id', 'user_name', 'quantity', 'unit_price', 'total_price', 
            'sale_id', 'sold_at', 'created_at', 'updated_at'
        ]);
        
        foreach ($sales as $sale) {
            fputcsv($file, [
                $sale->id,
                $sale->product_id,
                $sale->product ? $sale->product->name : '',
                $sale->customer_id,
                $sale->customer ? $sale->customer->name : '',
                $sale->user_id,
                $sale->user ? $sale->user->name : '',
                $sale->quantity,
                $sale->unit_price,
                $sale->total_price,
                $sale->sale_id,
                $sale->sold_at,
                $sale->created_at,
                $sale->updated_at
            ]);
        }
        
        fclose($file);
        $this->info("✓ Ventas exportadas: " . $sales->count());
    }

    private function exportInvoices($basePath)
    {
        $this->info("Exportando facturas...");
        
        $invoices = Invoice::all();
        $file = fopen($basePath . '/invoices.csv', 'w');
        
        // Encabezados
        fputcsv($file, [
            'id', 'invoice_number', 'customer_id', 'sale_id', 'total_amount', 
            'invoice_date', 'created_at', 'updated_at'
        ]);
        
        foreach ($invoices as $invoice) {
            fputcsv($file, [
                $invoice->id,
                $invoice->invoice_number,
                $invoice->customer_id,
                $invoice->sale_id,
                $invoice->total_amount,
                $invoice->invoice_date,
                $invoice->created_at,
                $invoice->updated_at
            ]);
        }
        
        fclose($file);
        $this->info("✓ Facturas exportadas: " . $invoices->count());
    }

    private function exportUsers($basePath)
    {
        $this->info("Exportando usuarios...");
        
        $users = User::with('role')->get();
        $file = fopen($basePath . '/users.csv', 'w');
        
        // Encabezados
        fputcsv($file, [
            'id', 'name', 'email', 'role_id', 'role_name', 'status', 
            'email_verified_at', 'created_at', 'updated_at'
        ]);
        
        foreach ($users as $user) {
            fputcsv($file, [
                $user->id,
                $user->name,
                $user->email,
                $user->role_id,
                $user->role ? $user->role->name : '',
                $user->status,
                $user->email_verified_at,
                $user->created_at,
                $user->updated_at
            ]);
        }
        
        fclose($file);
        $this->info("✓ Usuarios exportados: " . $users->count());
    }

    private function exportCashClosures($basePath)
    {
        $this->info("Exportando cierres de caja...");
        
        $cashClosures = CashClosure::with('user')->get();
        $file = fopen($basePath . '/cash_closures.csv', 'w');
        
        // Encabezados
        fputcsv($file, [
            'id', 'user_id', 'user_name', 'start_amount', 'end_amount', 
            'expected_amount', 'difference', 'closure_date', 'status', 
            'created_at', 'updated_at'
        ]);
        
        foreach ($cashClosures as $closure) {
            fputcsv($file, [
                $closure->id,
                $closure->user_id,
                $closure->user ? $closure->user->name : '',
                $closure->start_amount,
                $closure->end_amount,
                $closure->expected_amount,
                $closure->difference,
                $closure->closure_date,
                $closure->status,
                $closure->created_at,
                $closure->updated_at
            ]);
        }
        
        fclose($file);
        $this->info("✓ Cierres de caja exportados: " . $cashClosures->count());
    }
}

