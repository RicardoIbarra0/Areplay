<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class SystemUpdateController extends Controller
{
    public function index()
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para acceder a esta sección.');
        }
        
        // Obtener información del repositorio
        $repoInfo = $this->getRepoInfo();
        
        return view('system-update.index', compact('repoInfo'));
    }
    
    public function update(Request $request)
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para actualizar el sistema.');
        }
        
        try {
            $projectPath = base_path();
            
            // Verificar que estamos en un repositorio git usando múltiples métodos
            $isGitRepo = false;
            
            // Método 1: Verificar carpeta .git
            $gitDir = $projectPath . DIRECTORY_SEPARATOR . '.git';
            if (is_dir($gitDir) || file_exists($gitDir)) {
                $isGitRepo = true;
            }
            
            // Método 2: Verificar con git rev-parse
            if (!$isGitRepo) {
                $oldCwd = getcwd();
                chdir($projectPath);
                exec('git rev-parse --git-dir 2>&1', $gitDirOutput, $gitDirReturn);
                chdir($oldCwd);
                
                if ($gitDirReturn === 0) {
                    $isGitRepo = true;
                }
            }
            
            // Método 3: Verificar con git status
            if (!$isGitRepo) {
                $oldCwd = getcwd();
                chdir($projectPath);
                exec('git status 2>&1', $statusOutput, $statusReturn);
                chdir($oldCwd);
                
                if ($statusReturn === 0) {
                    $isGitRepo = true;
                }
            }
            
            if (!$isGitRepo) {
                return redirect()->route('system-update.index')
                    ->with('error', 'Este no es un repositorio git. No se puede actualizar automáticamente. Asegúrate de que el proyecto sea un repositorio clonado desde GitHub.');
            }
            
            // Cambiar al directorio del proyecto
            $oldCwd = getcwd();
            chdir($projectPath);
            
            // Verificar que git está disponible
            exec('git --version 2>&1', $versionOutput, $versionReturn);
            if ($versionReturn !== 0) {
                chdir($oldCwd);
                return redirect()->route('system-update.index')
                    ->with('error', 'Git no está instalado o no está en el PATH.');
            }
            
            $output = [];
            $output[] = "🔄 Iniciando actualización del sistema...";
            $output[] = "📁 Directorio: " . $projectPath;
            $output[] = "";
            
            // Obtener la rama actual
            exec('git branch --show-current 2>&1', $branchOutput, $branchReturn);
            $currentBranch = trim($branchOutput[0] ?? 'master');
            if (empty($currentBranch)) {
                // Método alternativo
                exec('git rev-parse --abbrev-ref HEAD 2>&1', $branchAltOutput);
                $currentBranch = trim($branchAltOutput[0] ?? 'master');
            }
            if (empty($currentBranch)) {
                $currentBranch = 'master';
            }
            
            $output[] = "🌿 Rama actual: {$currentBranch}";
            $output[] = "";
            
            // Obtener commit actual antes de actualizar
            exec('git rev-parse HEAD 2>&1', $currentCommitOutput);
            $currentCommit = trim($currentCommitOutput[0] ?? 'unknown');
            $output[] = "📌 Commit actual: " . substr($currentCommit, 0, 7);
            $output[] = "";
            
            // Hacer git fetch
            $output[] = "📥 Obteniendo cambios desde el repositorio remoto...";
            exec('git fetch origin 2>&1', $fetchOutput, $fetchReturn);
            $output = array_merge($output, $fetchOutput);
            
            if ($fetchReturn !== 0) {
                chdir($oldCwd);
                return redirect()->route('system-update.index')
                    ->with('error', 'Error al hacer fetch del repositorio: ' . implode("\n", $fetchOutput))
                    ->with('update_output', implode("\n", $output));
            }
            
            $output[] = "✓ Fetch completado";
            $output[] = "";
            
            // Verificar si hay cambios
            exec('git rev-parse origin/' . $currentBranch . ' 2>&1', $remoteCommitOutput);
            $remoteCommit = trim($remoteCommitOutput[0] ?? '');
            
            if (empty($remoteCommit)) {
                // Intentar con master/main
                exec('git rev-parse origin/master 2>&1', $remoteMasterOutput);
                $remoteCommit = trim($remoteMasterOutput[0] ?? '');
                if (!empty($remoteCommit)) {
                    $currentBranch = 'master';
                } else {
                    exec('git rev-parse origin/main 2>&1', $remoteMainOutput);
                    $remoteCommit = trim($remoteMainOutput[0] ?? '');
                    if (!empty($remoteCommit)) {
                        $currentBranch = 'main';
                    }
                }
            }
            
            if ($currentCommit === $remoteCommit && !empty($remoteCommit)) {
                $output[] = "✅ El sistema ya está actualizado. No hay cambios nuevos.";
                chdir($oldCwd);
                return redirect()->route('system-update.index')
                    ->with('success', 'El sistema ya está actualizado. No hay cambios nuevos.')
                    ->with('update_output', implode("\n", $output));
            }
            
            // Hacer git pull
            $output[] = "🔄 Actualizando desde origin/{$currentBranch}...";
            exec("git pull origin {$currentBranch} 2>&1", $pullOutput, $pullReturn);
            $output = array_merge($output, $pullOutput);
            
            if ($pullReturn !== 0) {
                $errorMsg = implode("\n", $pullOutput);
                chdir($oldCwd);
                
                // Log del error
                Log::error('Error al hacer git pull', [
                    'output' => $errorMsg,
                    'user' => auth()->user()->name
                ]);
                
                return redirect()->route('system-update.index')
                    ->with('error', 'Error al hacer git pull: ' . $errorMsg)
                    ->with('update_output', implode("\n", $output));
            }
            
            $output[] = "";
            $output[] = "✓ Pull completado exitosamente";
            $output[] = "";
            
            // Obtener commit nuevo
            exec('git rev-parse HEAD 2>&1', $newCommitOutput);
            $newCommit = trim($newCommitOutput[0] ?? 'unknown');
            $output[] = "📌 Nuevo commit: " . substr($newCommit, 0, 7);
            $output[] = "";
            
            // Obtener log de cambios
            if ($currentCommit !== 'unknown' && $newCommit !== 'unknown') {
                exec("git log {$currentCommit}..{$newCommit} --oneline 2>&1", $logOutput);
                if (!empty($logOutput)) {
                    $output[] = "📝 Cambios aplicados:";
                    $output = array_merge($output, array_slice($logOutput, 0, 10)); // Últimos 10 commits
                }
            }
            
            $output[] = "";
            $output[] = "✅ Actualización completada exitosamente";
            
            // Limpiar caché de Laravel
            $output[] = "";
            $output[] = "🧹 Limpiando caché de Laravel...";
            try {
                Artisan::call('config:clear');
                Artisan::call('cache:clear');
                Artisan::call('view:clear');
                $output[] = "✓ Caché limpiado";
            } catch (\Exception $e) {
                $output[] = "⚠️ Error al limpiar caché: " . $e->getMessage();
            }
            
            // Restaurar directorio
            chdir($oldCwd);
            
            // Log de la actualización
            Log::info('Sistema actualizado por: ' . auth()->user()->name, [
                'branch' => $currentBranch,
                'old_commit' => substr($currentCommit, 0, 7),
                'new_commit' => substr($newCommit, 0, 7)
            ]);
            
            $outputText = implode("\n", $output);
            
            return redirect()->route('system-update.index')
                ->with('success', 'Sistema actualizado exitosamente')
                ->with('update_output', $outputText);
            
        } catch (\Exception $e) {
            if (isset($oldCwd)) {
                chdir($oldCwd);
            }
            
            Log::error('Error al actualizar sistema: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('system-update.index')
                ->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }
    
    public function check()
    {
        if (!auth()->user()->canAccessSensitiveData()) {
            return response()->json(['error' => 'Sin permisos'], 403);
        }
        
        try {
            $projectPath = base_path();
            chdir($projectPath);
            
            // Obtener información del repositorio
            exec('git fetch origin 2>&1', $fetchOutput);
            
            exec('git rev-parse HEAD 2>&1', $localCommitOutput);
            $localCommit = trim($localCommitOutput[0] ?? '');
            
            exec('git rev-parse origin/master 2>&1', $remoteCommitMasterOutput);
            exec('git rev-parse origin/main 2>&1', $remoteCommitMainOutput);
            
            $remoteCommit = trim($remoteCommitMasterOutput[0] ?? '');
            $branch = 'master';
            
            if (empty($remoteCommit)) {
                $remoteCommit = trim($remoteCommitMainOutput[0] ?? '');
                $branch = 'main';
            }
            
            $hasUpdates = $localCommit !== $remoteCommit && !empty($remoteCommit);
            
            if ($hasUpdates) {
                exec("git log {$localCommit}..{$remoteCommit} --oneline 2>&1", $logOutput);
                $pendingCommits = count($logOutput);
            } else {
                $pendingCommits = 0;
            }
            
            return response()->json([
                'has_updates' => $hasUpdates,
                'local_commit' => substr($localCommit, 0, 7),
                'remote_commit' => substr($remoteCommit, 0, 7),
                'branch' => $branch,
                'pending_commits' => $pendingCommits,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    private function getRepoInfo()
    {
        $projectPath = base_path();
        $gitDir = $projectPath . DIRECTORY_SEPARATOR . '.git';
        
        // Verificar de múltiples formas si es un repositorio git
        $isGitRepo = false;
        
        // Método 1: Verificar si existe la carpeta .git
        if (is_dir($gitDir)) {
            $isGitRepo = true;
        }
        
        // Método 2: Verificar ejecutando git rev-parse
        if (!$isGitRepo) {
            $oldCwd = getcwd();
            chdir($projectPath);
            exec('git rev-parse --git-dir 2>&1', $gitDirOutput, $gitDirReturn);
            chdir($oldCwd);
            
            if ($gitDirReturn === 0 && !empty($gitDirOutput[0])) {
                $isGitRepo = true;
            }
        }
        
        // Método 3: Verificar si git status funciona
        if (!$isGitRepo) {
            $oldCwd = getcwd();
            chdir($projectPath);
            exec('git status 2>&1', $statusOutput, $statusReturn);
            chdir($oldCwd);
            
            if ($statusReturn === 0) {
                $isGitRepo = true;
            }
        }
        
        $info = [
            'is_git_repo' => $isGitRepo,
            'current_branch' => 'No disponible',
            'current_commit' => 'No disponible',
            'remote_url' => 'No disponible',
            'git_version' => 'No disponible',
            'error' => null,
        ];
        
        if (!$info['is_git_repo']) {
            $info['error'] = 'Este directorio no es un repositorio git';
            return $info;
        }
        
        $projectPath = base_path();
        $oldCwd = getcwd();
        
        try {
            // Cambiar al directorio del proyecto
            if (!chdir($projectPath)) {
                $info['error'] = 'No se pudo cambiar al directorio del proyecto';
                return $info;
            }
            
            // Verificar que git está disponible
            exec('git --version 2>&1', $versionOutput, $versionReturn);
            if ($versionReturn !== 0) {
                $info['error'] = 'Git no está instalado o no está en el PATH';
                chdir($oldCwd);
                return $info;
            }
            $info['git_version'] = trim(implode(' ', $versionOutput));
            
            // Branch actual
            exec('git branch --show-current 2>&1', $branchOutput, $branchReturn);
            if ($branchReturn === 0 && !empty($branchOutput[0])) {
                $info['current_branch'] = trim($branchOutput[0]);
            } else {
                // Método alternativo para versiones antiguas de git
                exec('git rev-parse --abbrev-ref HEAD 2>&1', $branchAltOutput);
                if (!empty($branchAltOutput[0])) {
                    $info['current_branch'] = trim($branchAltOutput[0]);
                }
            }
            
            // Commit actual
            exec('git rev-parse HEAD 2>&1', $commitOutput, $commitReturn);
            if ($commitReturn === 0 && !empty($commitOutput[0])) {
                $info['current_commit'] = trim($commitOutput[0]);
            }
            
            // Remote URL
            exec('git config --get remote.origin.url 2>&1', $remoteOutput, $remoteReturn);
            if ($remoteReturn === 0 && !empty($remoteOutput[0])) {
                $info['remote_url'] = trim($remoteOutput[0]);
            } else {
                // Intentar listar todos los remotes
                exec('git remote -v 2>&1', $allRemotesOutput);
                if (!empty($allRemotesOutput[0])) {
                    $info['remote_url'] = trim($allRemotesOutput[0]);
                }
            }
            
        } catch (\Exception $e) {
            $info['error'] = 'Error al obtener información: ' . $e->getMessage();
        } finally {
            // Restaurar directorio anterior
            if ($oldCwd) {
                chdir($oldCwd);
            }
        }
        
        return $info;
    }
}

