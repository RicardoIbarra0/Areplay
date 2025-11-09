<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class UpdateSystem extends Command
{
    protected $signature = 'system:update {--force}';
    protected $description = 'Actualizar el sistema desde GitHub usando git pull';

    public function handle()
    {
        $this->info('🔄 Iniciando actualización del sistema...');
        
        try {
            // Verificar que estamos en un repositorio git
            $gitDir = base_path('.git');
            if (!is_dir($gitDir)) {
                $this->error('❌ Este no es un repositorio git. No se puede actualizar.');
                return 1;
            }
            
            // Verificar que git está instalado
            exec('git --version 2>&1', $output, $returnVar);
            if ($returnVar !== 0) {
                $this->error('❌ Git no está instalado o no está en el PATH.');
                return 1;
            }
            
            $this->info('✓ Git detectado correctamente');
            
            // Cambiar al directorio del proyecto
            $projectPath = base_path();
            chdir($projectPath);
            
            // Obtener el estado actual
            $this->info('📋 Obteniendo estado actual del repositorio...');
            exec('git status 2>&1', $statusOutput, $statusReturn);
            $status = implode("\n", $statusOutput);
            
            // Verificar si hay cambios locales sin commitear
            if (strpos($status, 'Changes not staged for commit') !== false || 
                strpos($status, 'Untracked files') !== false) {
                if (!$this->option('force')) {
                    $this->warn('⚠️  Hay cambios locales sin commitear.');
                    $this->warn('Usa --force para actualizar de todas formas (puede perder cambios locales).');
                    return 1;
                } else {
                    $this->warn('⚠️  Hay cambios locales. Forzando actualización...');
                    exec('git stash 2>&1', $stashOutput);
                    $this->info('✓ Cambios locales guardados en stash');
                }
            }
            
            // Obtener commit actual antes de actualizar
            exec('git rev-parse HEAD 2>&1', $currentCommitOutput);
            $currentCommit = trim($currentCommitOutput[0] ?? 'unknown');
            
            // Hacer git fetch
            $this->info('📥 Obteniendo cambios desde el repositorio remoto...');
            exec('git fetch origin 2>&1', $fetchOutput, $fetchReturn);
            
            if ($fetchReturn !== 0) {
                $this->error('❌ Error al hacer fetch del repositorio.');
                $this->error(implode("\n", $fetchOutput));
                return 1;
            }
            
            $this->info('✓ Fetch completado');
            
            // Verificar si hay cambios
            exec('git rev-parse HEAD 2>&1', $localCommitOutput);
            exec('git rev-parse origin/master 2>&1', $remoteCommitOutput);
            
            $localCommit = trim($localCommitOutput[0] ?? '');
            $remoteCommit = trim($remoteCommitOutput[0] ?? '');
            
            // Si no hay master, intentar con main
            if (empty($remoteCommit)) {
                exec('git rev-parse origin/main 2>&1', $remoteCommitMainOutput);
                $remoteCommit = trim($remoteCommitMainOutput[0] ?? '');
                $branch = 'main';
            } else {
                $branch = 'master';
            }
            
            if ($localCommit === $remoteCommit) {
                $this->info('✅ El sistema ya está actualizado. No hay cambios nuevos.');
                return 0;
            }
            
            // Hacer git pull
            $this->info("🔄 Actualizando desde origin/{$branch}...");
            exec("git pull origin {$branch} 2>&1", $pullOutput, $pullReturn);
            
            if ($pullReturn !== 0) {
                $this->error('❌ Error al hacer pull.');
                $this->error(implode("\n", $pullOutput));
                return 1;
            }
            
            $pullOutputText = implode("\n", $pullOutput);
            $this->info('✓ Pull completado');
            
            // Obtener commit nuevo
            exec('git rev-parse HEAD 2>&1', $newCommitOutput);
            $newCommit = trim($newCommitOutput[0] ?? 'unknown');
            
            // Obtener log de cambios
            $this->info('📝 Obteniendo información de cambios...');
            exec("git log {$currentCommit}..{$newCommit} --oneline 2>&1", $logOutput);
            $changes = implode("\n", array_slice($logOutput, 0, 10)); // Últimos 10 commits
            
            // Actualizar dependencias de Composer si hay cambios en composer.json
            $this->info('📦 Verificando dependencias...');
            if (file_exists(base_path('composer.json'))) {
                exec('git diff --name-only HEAD HEAD~1 2>&1', $changedFilesOutput);
                $changedFiles = implode("\n", $changedFilesOutput);
                
                if (strpos($changedFiles, 'composer.json') !== false || 
                    strpos($changedFiles, 'composer.lock') !== false) {
                    $this->info('📦 Actualizando dependencias de Composer...');
                    exec('composer install --no-interaction --prefer-dist --optimize-autoloader 2>&1', $composerOutput, $composerReturn);
                    if ($composerReturn === 0) {
                        $this->info('✓ Dependencias de Composer actualizadas');
                    } else {
                        $this->warn('⚠️  Hubo un problema al actualizar dependencias de Composer');
                    }
                }
            }
            
            // Limpiar caché de Laravel
            $this->info('🧹 Limpiando caché de Laravel...');
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            $this->info('✓ Caché limpiada');
            
            // Optimizar (opcional)
            $this->info('⚡ Optimizando aplicación...');
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            $this->info('✓ Aplicación optimizada');
            
            // Preparar resultado
            $result = [
                'success' => true,
                'message' => 'Sistema actualizado exitosamente',
                'current_commit' => $currentCommit,
                'new_commit' => $newCommit,
                'branch' => $branch,
                'pull_output' => $pullOutputText,
                'changes' => $changes,
                'summary' => [
                    'Commits aplicados' => count($logOutput),
                    'Rama' => $branch,
                    'Commit anterior' => substr($currentCommit, 0, 7),
                    'Commit nuevo' => substr($newCommit, 0, 7),
                ]
            ];
            
            $this->info('✅ Actualización completada exitosamente');
            $this->line('');
            $this->info('📊 Resumen:');
            foreach ($result['summary'] as $key => $value) {
                $this->line("   {$key}: {$value}");
            }
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ Error durante la actualización: ' . $e->getMessage());
            return 1;
        }
    }
}

