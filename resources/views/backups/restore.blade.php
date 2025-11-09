@extends('layouts.app')

@section('title', 'Restaurar Backup')
@section('page-title', 'Cargar y Restaurar Backup')
@section('page-description', 'Restaura una copia de seguridad desde un archivo SQL')

@section('content')
<!-- Advertencia Importante -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>⚠️ ADVERTENCIA IMPORTANTE:</strong>
            <ul class="mb-0 mt-2">
                <li>Esta operación <strong>reemplazará TODOS los datos actuales</strong> con los del backup.</li>
                <li>Se creará un <strong>backup de seguridad automático</strong> antes de restaurar.</li>
                <li>Asegúrate de tener un backup reciente antes de continuar.</li>
                <li>Esta acción <strong>NO se puede deshacer</strong> fácilmente.</li>
            </ul>
        </div>
    </div>
</div>

<!-- Formulario de Carga -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-upload me-2"></i> Cargar Archivo de Backup
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('backups.restore.submit') }}" method="POST" enctype="multipart/form-data" id="restoreForm">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="backup_file" class="form-label fw-bold">
                            <i class="fas fa-file-upload me-2"></i> Seleccionar Archivo de Backup (.sql)
                        </label>
                        <input type="file" 
                               class="form-control @error('backup_file') is-invalid @enderror" 
                               id="backup_file" 
                               name="backup_file" 
                               accept=".sql,.txt"
                               required>
                        @error('backup_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Archivos permitidos: .sql, .txt (Tamaño máximo: 100MB)
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Proceso de restauración:</strong>
                        <ol class="mb-0 mt-2">
                            <li>Se creará un backup de seguridad automático del estado actual</li>
                            <li>Se cargará y restaurará el archivo seleccionado</li>
                            <li>Se limpiará el caché del sistema</li>
                            <li>El sistema quedará actualizado con los datos del backup</li>
                        </ol>
                    </div>
                    
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('backups.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success btn-lg" id="restoreButton">
                            <i class="fas fa-redo me-2"></i> Restaurar Backup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Información Adicional -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i> Recomendaciones
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Verifica que el archivo de backup sea válido y completo</li>
                    <li>El backup debe ser compatible con la estructura actual de la base de datos</li>
                    <li>Durante la restauración, el sistema puede estar temporalmente no disponible</li>
                    <li>Después de restaurar, verifica que todo funcione correctamente</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const restoreForm = document.getElementById('restoreForm');
    const restoreButton = document.getElementById('restoreButton');
    const fileInput = document.getElementById('backup_file');
    
    // Mostrar nombre del archivo seleccionado
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const fileName = this.files[0]?.name;
            if (fileName) {
                const fileSize = this.files[0].size;
                const fileSizeMB = (fileSize / (1024 * 1024)).toFixed(2);
                console.log('Archivo seleccionado:', fileName, '(' + fileSizeMB + ' MB)');
            }
        });
    }
    
    // Confirmar antes de restaurar
    if (restoreForm) {
        restoreForm.addEventListener('submit', function(e) {
            const confirmMessage = '⚠️ ADVERTENCIA FINAL:\n\n' +
                'Esta acción reemplazará TODOS los datos actuales con los del backup.\n\n' +
                'Se creará un backup de seguridad antes de restaurar.\n\n' +
                '¿Estás completamente seguro de continuar?';
            
            if (!confirm(confirmMessage)) {
                e.preventDefault();
                return false;
            }
            
            // Mostrar loading
            restoreButton.disabled = true;
            restoreButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Restaurando...';
            
            // Agregar mensaje visual
            const loadingAlert = document.createElement('div');
            loadingAlert.className = 'alert alert-info mt-3';
            loadingAlert.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> <strong>Restaurando backup, por favor espera...</strong><br>Este proceso puede tardar varios minutos. No cierres esta página.';
            restoreForm.appendChild(loadingAlert);
        });
    }
});
</script>
@endsection

