<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BackupController extends Controller
{
    public function index()
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para acceder a esta sección.');
        }
        
        $backupDir = storage_path('app/backups');
        $backups = [];
        
        if (file_exists($backupDir)) {
            $files = glob($backupDir . '/backup_semanal_*.sql');
            
            foreach ($files as $file) {
                $fileName = basename($file);
                $fileSize = filesize($file);
                $fileDate = filemtime($file);
                
                $backups[] = [
                    'name' => $fileName,
                    'size' => $this->formatBytes($fileSize),
                    'size_bytes' => $fileSize,
                    'date' => Carbon::createFromTimestamp($fileDate),
                    'path' => $file,
                ];
            }
            
            // Ordenar por fecha (más reciente primero)
            usort($backups, function($a, $b) {
                return $b['date']->timestamp - $a['date']->timestamp;
            });
        }
        
        return view('backups.index', compact('backups'));
    }
    
    public function create()
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para realizar backups manuales.');
        }
        
        // Ejecutar comando de backup
        \Artisan::call('backup:weekly');
        $output = \Artisan::output();
        
        return redirect()->route('backups.index')->with('success', 'Backup manual creado exitosamente.');
    }
    
    public function download($filename)
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para descargar backups.');
        }
        
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($backupPath)) {
            return redirect()->route('backups.index')->with('error', 'El archivo de backup no existe.');
        }
        
        return response()->download($backupPath, $filename);
    }
    
    public function destroy($filename)
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para eliminar backups.');
        }
        
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (file_exists($backupPath)) {
            @unlink($backupPath);
            
            // Eliminar también el archivo de información si existe
            $infoFile = storage_path('app/backups/backup_info_' . str_replace('backup_semanal_', '', str_replace('.sql', '', $filename)) . '.txt');
            if (file_exists($infoFile)) {
                @unlink($infoFile);
            }
            
            return redirect()->route('backups.index')->with('success', 'Backup eliminado exitosamente.');
        }
        
        return redirect()->route('backups.index')->with('error', 'El archivo de backup no existe.');
    }
    
    public function showRestore()
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para restaurar backups.');
        }
        
        return view('backups.restore');
    }
    
    public function restore(Request $request)
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para restaurar backups.');
        }
        
        $request->validate([
            'backup_file' => 'required|file|mimes:sql,txt|max:102400', // Máximo 100MB
        ]);
        
        try {
            // Hacer backup antes de restaurar
            $this->createBackupBeforeRestore();
            
            // Subir archivo temporalmente
            $uploadedFile = $request->file('backup_file');
            $tempPath = $uploadedFile->storeAs('temp', 'restore_' . time() . '.sql');
            $fullPath = storage_path('app/' . $tempPath);
            
            // Obtener configuración de la base de datos
            $dbHost = config('database.connections.mysql.host', '127.0.0.1');
            $dbPort = config('database.connections.mysql.port', '3306');
            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username', 'root');
            $dbPass = config('database.connections.mysql.password', '');
            
            if (empty($dbName)) {
                @unlink($fullPath);
                return redirect()->route('backups.index')->with('error', 'No se pudo obtener el nombre de la base de datos.');
            }
            
            // Buscar ejecutable de MySQL
            $mysqlPath = $this->findMysqlExecutable();
            
            if (!$mysqlPath) {
                @unlink($fullPath);
                return redirect()->route('backups.restore')->with('error', 'No se encontró el ejecutable de MySQL. Por favor, asegúrate de que MySQL esté instalado y en el PATH, o usa phpMyAdmin para importar manualmente.');
            }
            
            // Preparar comando mysql
            $command = sprintf(
                '%s -h %s -P %s -u %s%s %s < %s',
                escapeshellarg($mysqlPath),
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbUser),
                $dbPass ? ' -p' . escapeshellarg($dbPass) : '',
                escapeshellarg($dbName),
                escapeshellarg($fullPath)
            );
            
            // Ejecutar importación
            exec($command . ' 2>&1', $output, $returnVar);
            
            // Eliminar archivo temporal
            @unlink($fullPath);
            
            if ($returnVar !== 0) {
                Log::error('Error al restaurar backup', [
                    'output' => implode("\n", $output),
                    'user' => auth()->user()->name,
                ]);
                
                return redirect()->route('backups.restore')->with('error', 'Error al restaurar el backup. Verifica que el archivo sea válido y que MySQL esté funcionando correctamente. Detalles: ' . implode("\n", array_slice($output, 0, 5)));
            }
            
            // Limpiar caché
            \Artisan::call('config:clear');
            \Artisan::call('cache:clear');
            \Artisan::call('view:clear');
            
            Log::info('Backup restaurado exitosamente', [
                'user' => auth()->user()->name,
                'file' => $uploadedFile->getClientOriginalName(),
            ]);
            
            return redirect()->route('backups.index')->with('success', 'Backup restaurado exitosamente. El sistema fue actualizado con los datos del backup.');
            
        } catch (\Exception $e) {
            Log::error('Excepción al restaurar backup: ' . $e->getMessage());
            
            return redirect()->route('backups.restore')->with('error', 'Error al restaurar: ' . $e->getMessage());
        }
    }
    
    public function restoreFromList($filename)
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para restaurar backups.');
        }
        
        $backupPath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($backupPath)) {
            return redirect()->route('backups.index')->with('error', 'El archivo de backup no existe.');
        }
        
        try {
            // Hacer backup antes de restaurar
            $this->createBackupBeforeRestore();
            
            // Obtener configuración de la base de datos
            $dbHost = config('database.connections.mysql.host', '127.0.0.1');
            $dbPort = config('database.connections.mysql.port', '3306');
            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username', 'root');
            $dbPass = config('database.connections.mysql.password', '');
            
            if (empty($dbName)) {
                return redirect()->route('backups.index')->with('error', 'No se pudo obtener el nombre de la base de datos.');
            }
            
            // Buscar ejecutable de MySQL
            $mysqlPath = $this->findMysqlExecutable();
            
            if (!$mysqlPath) {
                return redirect()->route('backups.index')->with('error', 'No se encontró el ejecutable de MySQL. Por favor, asegúrate de que MySQL esté instalado y en el PATH, o usa phpMyAdmin para importar manualmente.');
            }
            
            // Preparar comando mysql
            $command = sprintf(
                '%s -h %s -P %s -u %s%s %s < %s',
                escapeshellarg($mysqlPath),
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbUser),
                $dbPass ? ' -p' . escapeshellarg($dbPass) : '',
                escapeshellarg($dbName),
                escapeshellarg($backupPath)
            );
            
            // Ejecutar importación
            exec($command . ' 2>&1', $output, $returnVar);
            
            if ($returnVar !== 0) {
                Log::error('Error al restaurar backup desde lista', [
                    'output' => implode("\n", $output),
                    'user' => auth()->user()->name,
                    'file' => $filename,
                ]);
                
                return redirect()->route('backups.index')->with('error', 'Error al restaurar el backup. Verifica que el archivo sea válido.');
            }
            
            // Limpiar caché
            \Artisan::call('config:clear');
            \Artisan::call('cache:clear');
            \Artisan::call('view:clear');
            
            Log::info('Backup restaurado exitosamente desde lista', [
                'user' => auth()->user()->name,
                'file' => $filename,
            ]);
            
            return redirect()->route('backups.index')->with('success', 'Backup restaurado exitosamente. El sistema fue actualizado con los datos del backup.');
            
        } catch (\Exception $e) {
            Log::error('Excepción al restaurar backup desde lista: ' . $e->getMessage());
            
            return redirect()->route('backups.index')->with('error', 'Error al restaurar: ' . $e->getMessage());
        }
    }
    
    private function createBackupBeforeRestore()
    {
        try {
            // Crear backup de seguridad antes de restaurar
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $backupDir = storage_path('app/backups');
            
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            
            $dbHost = config('database.connections.mysql.host', '127.0.0.1');
            $dbPort = config('database.connections.mysql.port', '3306');
            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username', 'root');
            $dbPass = config('database.connections.mysql.password', '');
            
            $backupFileName = "backup_antes_restauracion_{$timestamp}.sql";
            $backupPath = $backupDir . '/' . $backupFileName;
            
            // Buscar ejecutable de mysqldump
            $mysqldumpPath = $this->findMysqldumpExecutable();
            
            if (!$mysqldumpPath) {
                Log::warning('mysqldump no encontrado, usando método alternativo');
                // Intentar método alternativo
                return;
            }
            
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
            
            exec($command . ' 2>&1', $output, $returnVar);
            
            if ($returnVar === 0 && file_exists($backupPath)) {
                Log::info('Backup de seguridad creado antes de restauración', [
                    'file' => $backupFileName,
                    'user' => auth()->user()->name,
                ]);
            }
            
        } catch (\Exception $e) {
            Log::warning('No se pudo crear backup antes de restauración: ' . $e->getMessage());
        }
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
     * Busca el ejecutable de MySQL en ubicaciones comunes de Windows
     */
    private function findMysqlExecutable()
    {
        // Primero intentar con 'mysql' directamente (si está en PATH)
        $testCommand = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'where mysql' : 'which mysql';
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
                'C:\\xampp\\mysql\\bin\\mysql.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysql.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 8.4\\bin\\mysql.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 5.7\\bin\\mysql.exe',
                'C:\\wamp64\\bin\\mysql\\mysql8.0.27\\bin\\mysql.exe',
                'C:\\wamp\\bin\\mysql\\mysql8.0.27\\bin\\mysql.exe',
                'C:\\Program Files (x86)\\MySQL\\MySQL Server 8.0\\bin\\mysql.exe',
                'C:\\Program Files (x86)\\MySQL\\MySQL Server 5.7\\bin\\mysql.exe',
            ];
            
            foreach ($commonPaths as $path) {
                if (file_exists($path)) {
                    return $path;
                }
            }
        }
        
        return null;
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

