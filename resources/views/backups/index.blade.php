@extends('layouts.app')

@section('title', 'Copias de Seguridad')
@section('page-title', 'Gestión de Backups')
@section('page-description', 'Administra las copias de seguridad semanales del sistema')

@section('content')
<!-- Información sobre Backups -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Información:</strong> Los backups se realizan automáticamente cada <strong>domingo a las 2:00 AM</strong>.
            Se mantienen los últimos <strong>4 backups</strong> automáticamente.
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-0">Copias de Seguridad Disponibles</h5>
                <small class="text-muted">Gestiona y descarga tus backups</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('backups.restore') }}" class="btn btn-success">
                    <i class="fas fa-upload me-1"></i> Cargar y Restaurar Backup
                </a>
                <form action="{{ route('backups.create') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary" onclick="return confirm('¿Crear un backup manual ahora?')">
                        <i class="fas fa-database me-1"></i> Crear Backup Manual
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Backups -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nombre del Archivo</th>
                                <th>Fecha de Creación</th>
                                <th>Tamaño</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($backups as $backup)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-database text-primary me-2"></i>
                                            <span class="fw-semibold">{{ $backup['name'] }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div>{{ $backup['date']->format('d/m/Y') }}</div>
                                            <small class="text-muted">{{ $backup['date']->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $backup['size'] }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('backups.download', $backup['name']) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Descargar">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <form action="{{ route('backups.restoreFromList', $backup['name']) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('⚠️ ADVERTENCIA: Esta acción reemplazará TODOS los datos actuales con los del backup.\n\nSe creará un backup de seguridad antes de restaurar.\n\n¿Estás seguro de continuar?')">
                                                @csrf
                                                @method('POST')
                                                <button type="submit" class="btn btn-outline-success" title="Restaurar este backup">
                                                    <i class="fas fa-redo"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('backups.destroy', $backup['name']) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este backup? Esta acción no se puede deshacer.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="fas fa-database fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No hay backups disponibles</h5>
                                        <p class="text-muted">Los backups automáticos se crearán cada domingo a las 2:00 AM</p>
                                        <form action="{{ route('backups.create') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-database me-1"></i> Crear Primer Backup
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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
                    <i class="fas fa-question-circle me-2"></i> Información sobre Backups
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">¿Cuándo se realizan los backups?</h6>
                        <p class="text-muted">
                            Los backups automáticos se realizan cada <strong>domingo a las 2:00 AM</strong>.
                            También puedes crear backups manuales en cualquier momento.
                        </p>
                        
                        <h6 class="fw-bold mt-3">¿Dónde se guardan?</h6>
                        <p class="text-muted">
                            Los backups se guardan en: <code>storage/app/backups/</code>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">¿Cuántos backups se mantienen?</h6>
                        <p class="text-muted">
                            El sistema mantiene automáticamente los últimos <strong>4 backups</strong>.
                            Los backups más antiguos se eliminan automáticamente.
                        </p>
                        
                        <h6 class="fw-bold mt-3">¿Cómo restaurar un backup?</h6>
                        <p class="text-muted">
                            Descarga el archivo .sql y úsalo con MySQL/MariaDB para restaurar la base de datos.
                            Ejemplo: <code>mysql -u usuario -p base_de_datos < backup.sql</code>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmar antes de crear backup manual
    document.querySelectorAll('form[action*="backups.create"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('¿Estás seguro de crear un backup manual? Esto puede tardar unos minutos.')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection

