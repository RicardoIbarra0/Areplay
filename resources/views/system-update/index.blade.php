@extends('layouts.app')

@section('title', 'Actualizar Sistema')
@section('page-title', 'Actualización del Sistema')
@section('page-description', 'Actualiza el sistema desde GitHub')

@section('content')
<!-- Información del Repositorio -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i> Información del Repositorio
                </h6>
            </div>
            <div class="card-body">
                @if(isset($repoInfo['error']) && $repoInfo['error'])
                    <div class="alert alert-danger mb-0">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Error:</strong> {{ $repoInfo['error'] }}
                    </div>
                @elseif($repoInfo['is_git_repo'] ?? false)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Rama actual:</strong>
                            <span class="badge bg-primary">{{ $repoInfo['current_branch'] ?? 'No disponible' }}</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Commit actual:</strong>
                            @if(!empty($repoInfo['current_commit']) && $repoInfo['current_commit'] !== 'No disponible')
                                <code>{{ substr($repoInfo['current_commit'], 0, 7) }}</code>
                            @else
                                <span class="text-muted">No disponible</span>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Repositorio remoto:</strong>
                            <div class="text-muted small">{{ $repoInfo['remote_url'] ?? 'No disponible' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Versión de Git:</strong>
                            <div class="text-muted small">{{ $repoInfo['git_version'] ?? 'No disponible' }}</div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Este no es un repositorio git. No se puede actualizar automáticamente.
                        <br>
                        <small class="mt-2 d-block">Asegúrate de que el proyecto sea un repositorio clonado desde GitHub.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Botón de Actualización -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-sync-alt me-2"></i> Actualizar Sistema desde GitHub
                </h5>
            </div>
            <div class="card-body">
                @if($repoInfo['is_git_repo'] ?? false)
                    <div class="text-center mb-4">
                        <div id="updateStatus" class="mb-3" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-spinner fa-spin me-2"></i>
                                <span id="updateStatusText">Verificando actualizaciones...</span>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <form action="{{ route('system-update.update') }}" method="POST" id="updateForm" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-lg px-4 py-3" id="updateButton">
                                    <i class="fas fa-sync-alt me-2"></i> 
                                    <strong>Actualizar Sistema</strong>
                                    <br>
                                    <small class="d-block mt-1" style="font-size: 0.75rem; opacity: 0.9;">Ejecutar git pull automáticamente</small>
                                </button>
                            </form>
                            
                            <button type="button" class="btn btn-outline-info btn-lg px-4 py-3" id="checkButton">
                                <i class="fas fa-search me-2"></i> 
                                <strong>Verificar Actualizaciones</strong>
                                <br>
                                <small class="d-block mt-1" style="font-size: 0.75rem; opacity: 0.9;">Comprobar si hay cambios</small>
                            </button>
                        </div>
                        
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Este proceso ejecutará <code>git pull</code> para traer los últimos cambios de GitHub.
                            </small>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning text-center mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>No se puede actualizar:</strong> Este no es un repositorio git o git no está configurado correctamente.
                        <br>
                        <small class="mt-2 d-block">Asegúrate de que el proyecto sea un repositorio clonado desde GitHub.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Información de Cambios Pendientes -->
@if($repoInfo['is_git_repo'] ?? false)
<div class="row mb-4" id="updatesInfo" style="display: none;">
    <div class="col-12">
        <div class="card border-0 shadow-sm border-info">
            <div class="card-header bg-info bg-opacity-10 border-0">
                <h6 class="mb-0 text-info">
                    <i class="fas fa-info-circle me-2"></i> Actualizaciones Disponibles
                </h6>
            </div>
            <div class="card-body">
                <div id="updatesContent">
                    <!-- Se llena dinámicamente -->
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Output de la Última Actualización -->
@if(session('update_output'))
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-terminal me-2"></i> Resultado de la Última Actualización
                </h6>
            </div>
            <div class="card-body">
                <pre class="bg-dark text-light p-3 rounded" style="max-height: 400px; overflow-y: auto; font-size: 0.875rem;"><code>{{ session('update_output') }}</code></pre>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const updateForm = document.getElementById('updateForm');
    const checkButton = document.getElementById('checkButton');
    const updateStatus = document.getElementById('updateStatus');
    const updatesInfo = document.getElementById('updatesInfo');
    const updatesContent = document.getElementById('updatesContent');
    
    // Verificar actualizaciones
    if (checkButton) {
        checkButton.addEventListener('click', function() {
            updateStatus.style.display = 'block';
            document.getElementById('updateStatusText').textContent = 'Verificando actualizaciones...';
            
            fetch('{{ route("system-update.check") }}')
                .then(response => response.json())
                .then(data => {
                    updateStatus.style.display = 'none';
                    
                    if (data.has_updates) {
                        updatesInfo.style.display = 'block';
                        updatesContent.innerHTML = `
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Hay actualizaciones disponibles</strong>
                            </div>
                            <div class="mt-3">
                                <p><strong>Commits pendientes:</strong> ${data.pending_commits}</p>
                                <p><strong>Commit local:</strong> <code>${data.local_commit}</code></p>
                                <p><strong>Commit remoto:</strong> <code>${data.remote_commit}</code></p>
                                <p><strong>Rama:</strong> ${data.branch}</p>
                            </div>
                            <div class="mt-3">
                                <button type="submit" form="updateForm" class="btn btn-primary">
                                    <i class="fas fa-sync-alt me-1"></i> Actualizar Ahora
                                </button>
                            </div>
                        `;
                    } else {
                        updatesInfo.style.display = 'block';
                        updatesContent.innerHTML = `
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>El sistema ya está actualizado</strong>
                                <p class="mb-0 mt-2">No hay cambios nuevos disponibles.</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    updateStatus.style.display = 'none';
                    updatesInfo.style.display = 'block';
                    updatesContent.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            Error al verificar actualizaciones: ${error.message}
                        </div>
                    `;
                });
        });
    }
    
    // Confirmar antes de actualizar
    if (updateForm) {
        updateForm.addEventListener('submit', function(e) {
            if (!confirm('¿Estás seguro de actualizar el sistema? Este proceso puede tardar unos minutos y requiere que el servidor esté actualizado con los últimos cambios de GitHub.')) {
                e.preventDefault();
                return false;
            }
            
            // Mostrar loading
            const updateButton = document.getElementById('updateButton');
            updateButton.disabled = true;
            updateButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Actualizando...';
            updateStatus.style.display = 'block';
            document.getElementById('updateStatusText').textContent = 'Actualizando sistema, por favor espera...';
        });
    }
});
</script>
@endsection

