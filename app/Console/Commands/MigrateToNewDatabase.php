<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class MigrateToNewDatabase extends Command
{
    protected $signature = 'migrate:new-database {--backup-old} {--verify-only}';
    protected $description = 'Migrar a la nueva base de datos de forma segura';

    public function handle()
    {
        $this->info("🔄 Iniciando migración a nueva base de datos...");
        
        if ($this->option('verify-only')) {
            return $this->verifyNewDatabase();
        }

        // Paso 1: Respaldar base de datos actual si se solicita
        if ($this->option('backup-old')) {
            $this->backupCurrentDatabase();
        }

        // Paso 2: Verificar que existe la nueva base de datos
        if (!$this->verifyNewDatabaseExists()) {
            $this->error("❌ No se encontró la nueva base de datos.");
            return 1;
        }

        // Paso 3: Hacer el reemplazo
        if (!$this->replaceDatabase()) {
            $this->error("❌ Error al reemplazar la base de datos.");
            return 1;
        }

        // Paso 4: Verificar que todo funciona
        if (!$this->verifyMigration()) {
            $this->error("❌ Error en la verificación post-migración.");
            return 1;
        }

        $this->info("✅ Migración completada exitosamente!");
        $this->showDatabaseStats();
        
        return 0;
    }

    private function backupCurrentDatabase()
    {
        $this->info("📦 Respaldando base de datos actual...");
        
        $currentDb = database_path('database.sqlite');
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $backupPath = database_path("database_backup_antigua_{$timestamp}.sqlite");
        
        if (File::exists($currentDb)) {
            File::copy($currentDb, $backupPath);
            $this->info("✓ Base de datos respaldada en: {$backupPath}");
        } else {
            $this->warn("⚠️  No se encontró base de datos actual para respaldar");
        }
    }

    private function verifyNewDatabaseExists()
    {
        $newDbPath = base_path('nueva_base_datos.sqlite');
        
        if (!File::exists($newDbPath)) {
            $this->error("❌ No se encontró 'nueva_base_datos.sqlite' en la raíz del proyecto.");
            $this->info("💡 Instrucciones:");
            $this->info("   1. Copia tu nueva base de datos a la raíz del proyecto");
            $this->info("   2. Renómbrala como 'nueva_base_datos.sqlite'");
            $this->info("   3. Ejecuta este comando nuevamente");
            return false;
        }
        
        $this->info("✓ Nueva base de datos encontrada");
        return true;
    }

    private function replaceDatabase()
    {
        $this->info("🔄 Reemplazando base de datos...");
        
        $newDbPath = base_path('nueva_base_datos.sqlite');
        $currentDbPath = database_path('database.sqlite');
        
        try {
            // Cerrar conexiones existentes
            DB::disconnect();
            
            // Reemplazar archivo
            File::copy($newDbPath, $currentDbPath);
            
            // Reconectar
            DB::reconnect();
            
            $this->info("✓ Base de datos reemplazada exitosamente");
            return true;
            
        } catch (\Exception $e) {
            $this->error("❌ Error al reemplazar base de datos: " . $e->getMessage());
            return false;
        }
    }

    private function verifyMigration()
    {
        $this->info("🔍 Verificando migración...");
        
        try {
            // Verificar conexión
            DB::connection()->getPdo();
            $this->info("✓ Conexión a base de datos exitosa");
            
            // Verificar tablas principales
            $tables = ['products', 'customers', 'sales', 'users'];
            foreach ($tables as $table) {
                $count = DB::table($table)->count();
                $this->info("✓ Tabla {$table}: {$count} registros");
            }
            
            // Limpiar cache
            $this->call('config:clear');
            $this->call('cache:clear');
            $this->call('view:clear');
            
            return true;
            
        } catch (\Exception $e) {
            $this->error("❌ Error en verificación: " . $e->getMessage());
            return false;
        }
    }

    private function verifyNewDatabase()
    {
        $this->info("🔍 Verificando contenido de la nueva base de datos...");
        
        $newDbPath = base_path('nueva_base_datos.sqlite');
        
        if (!File::exists($newDbPath)) {
            $this->error("❌ No se encontró 'nueva_base_datos.sqlite'");
            return 1;
        }
        
        // Conectar temporalmente a la nueva base de datos
        config(['database.connections.temp_sqlite' => [
            'driver' => 'sqlite',
            'database' => $newDbPath,
        ]]);
        
        try {
            $products = DB::connection('temp_sqlite')->table('products')->count();
            $customers = DB::connection('temp_sqlite')->table('customers')->count();
            $sales = DB::connection('temp_sqlite')->table('sales')->count();
            $users = DB::connection('temp_sqlite')->table('users')->count();
            
            $this->info("📊 Contenido de la nueva base de datos:");
            $this->info("   🛍️  Productos: {$products}");
            $this->info("   👥 Clientes: {$customers}");
            $this->info("   💰 Ventas: {$sales}");
            $this->info("   👤 Usuarios: {$users}");
            
            // Verificar usuario Gabo
            $gabo = DB::connection('temp_sqlite')->table('users')->where('name', 'Gabo')->first();
            if ($gabo) {
                $this->info("   ✓ Usuario Gabo encontrado (ID: {$gabo->id})");
            } else {
                $this->warn("   ⚠️  Usuario Gabo no encontrado");
            }
            
            $this->info("✅ La nueva base de datos parece estar correcta");
            return 0;
            
        } catch (\Exception $e) {
            $this->error("❌ Error al verificar nueva base de datos: " . $e->getMessage());
            return 1;
        }
    }

    private function showDatabaseStats()
    {
        $this->info("📊 Estadísticas de la base de datos migrada:");
        
        try {
            $products = DB::table('products')->count();
            $customers = DB::table('customers')->count();
            $sales = DB::table('sales')->count();
            $users = DB::table('users')->count();
            
            $this->info("   🛍️  Productos: {$products}");
            $this->info("   👥 Clientes: {$customers}");
            $this->info("   💰 Ventas: {$sales}");
            $this->info("   👤 Usuarios: {$users}");
            
        } catch (\Exception $e) {
            $this->warn("⚠️  No se pudieron obtener estadísticas: " . $e->getMessage());
        }
    }
}

