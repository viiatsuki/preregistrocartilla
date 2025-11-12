@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">
                <i class="fas fa-file-alt me-2"></i>
                Detalles del Pre-registro #{{ str_pad($preregistro->id, 6, '0', STR_PAD_LEFT) }}
            </h2>
            <p class="text-muted">Información completa del pre-registro</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Información del Pre-registro -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        Información Personal
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Nombre:</strong>
                            <p class="mb-0">{{ $preregistro->nombre }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Apellido Paterno:</strong>
                            <p class="mb-0">{{ $preregistro->apellido_paterno }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Apellido Materno:</strong>
                            <p class="mb-0">{{ $preregistro->apellido_materno }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>CURP:</strong>
                            <p class="mb-0">{{ $preregistro->curp }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Fecha de Nacimiento:</strong>
                            <p class="mb-0">{{ $preregistro->fecha_nacimiento->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Sexo:</strong>
                            <p class="mb-0">{{ $preregistro->sexo == 'M' ? 'Masculino' : 'Femenino' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Estado Civil:</strong>
                            <p class="mb-0">{{ $preregistro->estado_civil }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Ocupación:</strong>
                            <p class="mb-0">{{ $preregistro->ocupacion }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Grado de Estudios:</strong>
                            <p class="mb-0">{{ $preregistro->grado_estudios }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Sabe Leer y Escribir:</strong>
                            <p class="mb-0">{{ $preregistro->sabe_leer_escribir }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Información de Contacto
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Teléfono:</strong>
                            <p class="mb-0">{{ $preregistro->telefono }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Email:</strong>
                            <p class="mb-0">{{ $preregistro->email }}</p>
                        </div>
                        <div class="col-12 mb-3">
                            <strong>Dirección:</strong>
                            <p class="mb-0">{{ $preregistro->direccion }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Colonia:</strong>
                            <p class="mb-0">{{ $preregistro->colonia }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Municipio:</strong>
                            <p class="mb-0">{{ $preregistro->municipio }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Estado:</strong>
                            <p class="mb-0">{{ $preregistro->estado }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Código Postal:</strong>
                            <p class="mb-0">{{ $preregistro->codigo_postal }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documentos -->
            @if($preregistro->documentos->count() > 0)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-folder-open me-2"></i>
                        Documentos Adjuntos ({{ $preregistro->documentos->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Fecha</th>
                                    <th>Tamaño</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($preregistro->documentos as $documento)
                                <tr>
                                    <td>{{ ucfirst(str_replace('_', ' ', $documento->tipo_documento)) }}</td>
                                    <td>{{ optional($documento->fecha_subida ?: $documento->created_at)->format('d/m/Y') }}</td>
                                    <td>{{ $documento->tamano_formateado }}</td>
                                    <td>
                                        <span class="badge bg-{{ $documento->estatus == 'aprobado' ? 'success' : ($documento->estatus == 'rechazado' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($documento->estatus) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ Storage::url($documento->ruta_archivo) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Panel de Acciones -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-{{ $preregistro->estatus == 'aprobado' ? 'success' : ($preregistro->estatus == 'rechazado' ? 'danger' : 'warning') }} text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Estado Actual
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Estado:</strong>
                        @switch($preregistro->estatus)
                            @case('pendiente')
                                <span class="badge bg-warning text-dark">Pendiente</span>
                                @break
                            @case('en_revision')
                                <span class="badge bg-info">En Revisión</span>
                                @break
                            @case('aprobado')
                                <span class="badge bg-success">Aprobado</span>
                                @break
                            @case('rechazado')
                                <span class="badge bg-danger">Rechazado</span>
                                @break
                        @endswitch
                    </p>
                    <p class="mb-2">
                        <strong>Fecha de Registro:</strong><br>
                        {{ $preregistro->created_at->format('d/m/Y H:i') }}
                    </p>
                    @if($preregistro->observaciones)
                    <p class="mb-0">
                        <strong>Observaciones:</strong><br>
                        <small class="text-muted">{{ $preregistro->observaciones }}</small>
                    </p>
                    @endif
                </div>
            </div>

            @if($preregistro->estatus != 'aprobado' && $preregistro->estatus != 'rechazado')
            <!-- Formulario de Aprobación -->
            <div class="card shadow-sm mb-4 border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-check-circle me-2"></i>
                        Aprobar Pre-registro
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.preregistros.aprobar', $preregistro) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Observaciones (opcional)</label>
                            <textarea name="observaciones" class="form-control" rows="3" placeholder="Observaciones sobre la aprobación..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check me-2"></i>
                            Aprobar Pre-registro
                        </button>
                    </form>
                </div>
            </div>

            <!-- Formulario de Rechazo -->
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-times-circle me-2"></i>
                        Rechazar Pre-registro
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.preregistros.rechazar', $preregistro) }}">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Motivo del Rechazo <span class="text-danger">*</span></label>
                            <textarea name="observaciones" class="form-control" rows="3" required placeholder="Especifica el motivo del rechazo..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Estás seguro de rechazar este pre-registro?')">
                            <i class="fas fa-times me-2"></i>
                            Rechazar Pre-registro
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <div class="mt-3">
                <a href="{{ route('admin.preregistros') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-arrow-left me-2"></i>
                    Volver a la Lista
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

