<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class WeeklyBackup extends Command
{
    protected $signature = 'backup:weekly';
    protected $description = 'Realizar copia de seguridad semanal completa de la base de datos';

    public function handle()
    {
        $this->info('🔄 Iniciando copia de seguridad semanal...');
        
        try {
            // Obtener configuración de la base de datos
            $dbHost = config('database.connections.mysql.host', '127.0.0.1');
            $dbPort = config('database.connections.mysql.port', '3306');
            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username', 'root');
            $dbPass = config('database.connections.mysql.password', '');
            
            if (empty($dbName)) {
                $this->error('❌ No se pudo obtener el nombre de la base de datos');
                return 1;
            }
            
            // Crear directorio de backups si no existe
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
                $this->info('✓ Directorio de backups creado');
            }
            
            // Nombre del archivo de backup
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $backupFileName = "backup_semanal_{$timestamp}.sql";
            $backupPath = $backupDir . '/' . $backupFileName;
            
            $this->info("📁 Creando backup: {$backupFileName}");
            
            // Buscar ejecutable de mysqldump
            $mysqldumpPath = $this->findMysqldumpExecutable();
            
            if (!$mysqldumpPath) {
                $this->error('❌ No se encontró mysqldump en el PATH');
                $this->info('🔄 Intentando método alternativo...');
                return $this->alternativeBackup($backupPath, $dbName);
            }
            
            // Construir comando mysqldump
            $command = sprintf(
                '%s -h %s -P %s -u %s%s %s > %s',
                escapeshellarg($mysqldumpPath),
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbUser),
                $dbPass ? ' -p' . escapeshellarg($dbPass) : '',
                escapeshellarg($dbName),
                escapeshellarg($backupPath)
            );
            
            // Ejecutar mysqldump
            exec($command, $output, $returnVar);
            
            if ($returnVar !== 0 || !file_exists($backupPath)) {
                $this->error('❌ Error al crear el backup con mysqldump');
                $this->error('Verifica que mysqldump esté instalado y en el PATH');
                
                // Intentar método alternativo usando Laravel
                $this->info('🔄 Intentando método alternativo...');
                return $this->alternativeBackup($backupPath, $dbName);
            }
            
            // Verificar tamaño del archivo
            $fileSize = filesize($backupPath);
            if ($fileSize === false || $fileSize == 0) {
                $this->error('❌ El archivo de backup está vacío');
                @unlink($backupPath);
                return 1;
            }
            
            $fileSizeFormatted = $this->formatBytes($fileSize);
            $this->info("✓ Backup creado exitosamente ({$fileSizeFormatted})");
            
            // Crear archivo de información
            $infoFile = $backupDir . '/backup_info_' . $timestamp . '.txt';
            $info = "INFORMACIÓN DEL BACKUP SEMANAL\n";
            $info .= "================================\n\n";
            $info .= "Fecha: " . Carbon::now()->format('Y-m-d H:i:s') . "\n";
            $info .= "Base de datos: {$dbName}\n";
            $info .= "Tamaño: {$fileSizeFormatted}\n";
            $info .= "Archivo: {$backupFileName}\n";
            $info .= "Tipo: Backup semanal automático\n";
            file_put_contents($infoFile, $info);
            
            // Limpiar backups antiguos (mantener solo los últimos 4)
            $this->cleanOldBackups($backupDir);
            
            $this->info('✅ Copia de seguridad semanal completada exitosamente');
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Error durante el backup: ' . $e->getMessage());
            return 1;
        }
    }
    
    private function alternativeBackup($backupPath, $dbName)
    {
        try {
            $this->info('📋 Usando método alternativo (Laravel DB)...');
            
            $sql = fopen($backupPath, 'w');
            if (!$sql) {
                throw new \Exception('No se pudo crear el archivo de backup');
            }
            
            // Encabezado
            fwrite($sql, "-- Backup semanal automático\n");
            fwrite($sql, "-- Base de datos: {$dbName}\n");
            fwrite($sql, "-- Fecha: " . Carbon::now()->format('Y-m-d H:i:s') . "\n\n");
            fwrite($sql, "SET FOREIGN_KEY_CHECKS=0;\n\n");
            
            // Obtener todas las tablas
            $tables = DB::select('SHOW TABLES');
            $tableKey = 'Tables_in_' . $dbName;
            
            foreach ($tables as $table) {
                $tableName = $table->$tableKey;
                $this->info("  Exportando tabla: {$tableName}");
                
                // Obtener estructura
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`")[0];
                fwrite($sql, "\n-- Estructura de tabla `{$tableName}`\n");
                fwrite($sql, "DROP TABLE IF EXISTS `{$tableName}`;\n");
                fwrite($sql, $createTable->{'Create Table'} . ";\n\n");
                
                // Obtener datos
                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    fwrite($sql, "-- Datos de tabla `{$tableName}`\n");
                    foreach ($rows as $row) {
                        $columns = array_keys((array)$row);
                        $values = array_values((array)$row);
                        
                        $columnsStr = '`' . implode('`, `', $columns) . '`';
                        $valuesStr = implode(', ', array_map(function($v) {
                            return $v === null ? 'NULL' : DB::connection()->getPdo()->quote($v);
                        }, $values));
                        
                        fwrite($sql, "INSERT INTO `{$tableName}` ({$columnsStr}) VALUES ({$valuesStr});\n");
                    }
                    fwrite($sql, "\n");
                }
            }
            
            fwrite($sql, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($sql);
            
            $fileSize = filesize($backupPath);
            $fileSizeFormatted = $this->formatBytes($fileSize);
            $this->info("✓ Backup alternativo creado ({$fileSizeFormatted})");
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Error en método alternativo: ' . $e->getMessage());
            if (file_exists($backupPath)) {
                @unlink($backupPath);
            }
            return 1;
        }
    }
    
    private function cleanOldBackups($backupDir)
    {
        $this->info('🧹 Limpiando backups antiguos...');
        
        // Buscar todos los archivos de backup
        $files = glob($backupDir . '/backup_semanal_*.sql');
        
        if (count($files) <= 4) {
            $this->info('✓ No hay backups antiguos para eliminar (manteniendo últimos 4)');
            return;
        }
        
        // Ordenar por fecha de modificación (más antiguos primero)
        usort($files, function($a, $b) {
            return filemtime($a) - filemtime($b);
        });
        
        // Mantener los últimos 4, eliminar el resto
        $filesToDelete = array_slice($files, 0, count($files) - 4);
        
        foreach ($filesToDelete as $file) {
            $deleted = @unlink($file);
            if ($deleted) {
                $fileName = basename($file);
                $this->info("  ✓ Eliminado: {$fileName}");
                
                // Eliminar también el archivo de información asociado
                $infoFile = $backupDir . '/backup_info_' . str_replace('backup_semanal_', '', str_replace('.sql', '', $fileName)) . '.txt';
                if (file_exists($infoFile)) {
                    @unlink($infoFile);
                }
            }
        }
        
        $this->info("✓ Limpieza completada. Se mantienen los últimos 4 backups");
    }
    
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
    
    /**
     * Busca el ejecutable de mysqldump en ubicaciones comunes de Windows
     */
    private function findMysqldumpExecutable()
    {
        // Primero intentar con 'mysqldump' directamente (si está en PATH)
        $testCommand = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'where mysqldump' : 'which mysqldump';
        exec($testCommand . ' 2>&1', $output, $returnVar);
        
        if ($returnVar === 0 && !empty($output[0])) {
            $path = trim($output[0]);
            if (file_exists($path)) {
                return $path;
            }
        }
        
        // Si estamos en Windows, buscar en ubicaciones comunes
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $commonPaths = [
                'C:\\xampp\\mysql\\bin\\mysqldump.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 8.4\\bin\\mysqldump.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 5.7\\bin\\mysqldump.exe',
                'C:\\wamp64\\bin\\mysql\\mysql8.0.27\\bin\\mysqldump.exe',
                'C:\\wamp\\bin\\mysql\\mysql8.0.27\\bin\\mysqldump.exe',
                'C:\\Program Files (x86)\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
                'C:\\Program Files (x86)\\MySQL\\MySQL Server 5.7\\bin\\mysqldump.exe',
            ];
            
            foreach ($commonPaths as $path) {
                if (file_exists($path)) {
                    return $path;
                }
            }
        }
        
        return null;
    }
}

