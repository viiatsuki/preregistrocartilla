@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-tachometer-alt me-2"></i>
                Panel de Control
            </h2>
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Cita Programada (Destacada) -->
    @if(isset($cita) && $cita)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-primary" style="border-width: 3px;">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-check me-2"></i>
                        Tu Cita Programada
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h5 class="text-primary mb-2">
                                        <i class="fas fa-calendar me-2"></i>
                                        Fecha y Hora
                                    </h5>
                                    <p class="mb-0 fs-4 fw-bold">
                                        {{ $cita->fecha_cita->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                                    </p>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-clock me-2"></i>
                                        {{ $cita->hora_cita->format('H:i') }} hrs
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h5 class="text-primary mb-2">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        Lugar
                                    </h5>
                                    <p class="mb-1 fw-bold">{{ $cita->lugar_cita }}</p>
                                    <p class="text-muted mb-0">
                                        {{ $cita->municipio_cita }}, {{ $cita->estado_cita }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="badge bg-{{ $cita->estatus == 'programada' ? 'info' : ($cita->estatus == 'confirmada' ? 'success' : 'secondary') }} px-3 py-2">
                                    <i class="fas fa-{{ $cita->estatus == 'programada' ? 'clock' : ($cita->estatus == 'confirmada' ? 'check-circle' : 'info-circle') }} me-2"></i>
                                    {{ ucfirst($cita->estatus) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-light rounded p-4">
                                <i class="fas fa-calendar-day text-primary" style="font-size: 4rem;"></i>
                                <p class="mt-3 mb-0 text-muted">
                                    Faltan <strong class="text-primary fs-3">{{ now()->diffInDays($cita->fecha_cita) }}</strong> días
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    @if($cita->instrucciones)
                    <hr class="my-4">
                    <div class="alert alert-info mb-0">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>
                            Instrucciones Importantes
                        </h6>
                        <p class="mb-0">{{ $cita->instrucciones }}</p>
                    </div>
                    @endif
                    
                    @if($cita->documentos_requeridos)
                    <hr class="my-4">
                    <div class="alert alert-warning mb-0">
                        <h6 class="alert-heading">
                            <i class="fas fa-file-alt me-2"></i>
                            Documentos Requeridos
                        </h6>
                        <p class="mb-0">{{ $cita->documentos_requeridos }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <div class="row">
        <!-- Información del Usuario -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>
                        Tu Información
                    </h5>
                </div>
                <div class="card-body">
                    <p><strong>Nombre:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>CURP:</strong> {{ Auth::user()->curp }}</p>
                    <p><strong>Teléfono:</strong> {{ Auth::user()->telefono }}</p>
                    <hr>
                    <p class="mb-0"><small class="text-muted">Miembro desde {{ Auth::user()->created_at->format('d/m/Y') }}</small></p>
                </div>
            </div>
        </div>
        
        <!-- Estado del Pre-registro -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>
                        Estado de tu Pre-registro
                    </h5>
                </div>
                <div class="card-body">
                    @if(isset($preregistro) && $preregistro)
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Folio:</strong> #{{ str_pad($preregistro->id, 6, '0', STR_PAD_LEFT) }}</p>
                                <p><strong>Fecha de registro:</strong> {{ $preregistro->created_at->format('d/m/Y H:i') }}</p>
                                <p><strong>Nombre completo:</strong> {{ $preregistro->nombre_completo }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Estado:</strong> 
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
                                <p><strong>Documentos subidos:</strong> {{ $preregistro->documentos->count() }}</p>
                            </div>
                        </div>
                        
                        @if($preregistro->observaciones)
                            <div class="alert alert-info mt-3">
                                <strong>Observaciones:</strong><br>
                                {{ $preregistro->observaciones }}
                            </div>
                        @endif
                        
                        <div class="mt-3">
                            <a href="{{ route('preregistro.show', $preregistro) }}" class="btn btn-primary">
                                <i class="fas fa-eye me-2"></i>
                                Ver Detalles Completos
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aún no has completado tu pre-registro.</p>
                            <a href="{{ route('preregistro.create') }}" class="btn btn-success">
                                <i class="fas fa-plus me-2"></i>
                                Iniciar Pre-registro
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    @if(isset($preregistro) && $preregistro)
    <div class="row">
        <!-- Documentos -->
        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-folder-open me-2"></i>
                        Documentos Adjuntos
                    </h5>
                </div>
                <div class="card-body">
                    @if($preregistro->documentos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tipo de Documento</th>
                                        <th>Fecha de Subida</th>
                                        <th>Tamaño</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($preregistro->documentos as $documento)
                                        <tr>
                                            <td>
                                                <i class="fas fa-file-pdf me-2"></i>
                                                {{ ucfirst(str_replace('_', ' ', $documento->tipo_documento)) }}
                                            </td>
                                            <td>{{ optional($documento->fecha_subida ?: $documento->created_at)->format('d/m/Y H:i') }}</td>
                                            <td>{{ $documento->tamano_formateado }}</td>
                                            <td>
                                                @switch($documento->estatus)
                                                    @case('pendiente')
                                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                                        @break
                                                    @case('aprobado')
                                                        <span class="badge bg-success">Aprobado</span>
                                                        @break
                                                    @case('rechazado')
                                                        <span class="badge bg-danger">Rechazado</span>
                                                        @break
                                                @endswitch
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
                    @else
                        <p class="text-muted text-center mb-0">No hay documentos adjuntos.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
