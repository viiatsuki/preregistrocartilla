@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">
                <i class="fas fa-tachometer-alt me-2"></i>
                Dashboard Administrativo
            </h2>
            <p class="text-muted">Panel de control del servidor - Gestión de pre-registros</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Estadísticas de Pre-registros -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Pre-registros</h6>
                            <h3 class="mb-0 text-primary">{{ $totalPreregistros }}</h3>
                        </div>
                        <i class="fas fa-file-alt fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pendientes</h6>
                            <h3 class="mb-0 text-warning">{{ $preregistrosPendientes }}</h3>
                        </div>
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Aprobados</h6>
                            <h3 class="mb-0 text-success">{{ $preregistrosAprobados }}</h3>
                        </div>
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">En Revisión</h6>
                            <h3 class="mb-0 text-info">{{ $preregistrosEnRevision }}</h3>
                        </div>
                        <i class="fas fa-search fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas de Citas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Citas</h6>
                            <h3 class="mb-0 text-primary">{{ $totalCitas }}</h3>
                        </div>
                        <i class="fas fa-calendar fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Programadas</h6>
                            <h3 class="mb-0 text-info">{{ $citasProgramadas }}</h3>
                        </div>
                        <i class="fas fa-calendar-check fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Confirmadas</h6>
                            <h3 class="mb-0 text-success">{{ $citasConfirmadas }}</h3>
                        </div>
                        <i class="fas fa-check-double fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-secondary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Realizadas</h6>
                            <h3 class="mb-0 text-secondary">{{ $citasRealizadas }}</h3>
                        </div>
                        <i class="fas fa-calendar-times fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pre-registros Recientes -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Pre-registros Recientes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Nombre</th>
                                    <th>CURP</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($preregistrosRecientes as $preregistro)
                                <tr>
                                    <td>#{{ str_pad($preregistro->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $preregistro->nombre_completo }}</td>
                                    <td>{{ $preregistro->curp }}</td>
                                    <td>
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
                                    </td>
                                    <td>{{ $preregistro->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.preregistros.show', $preregistro) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No hay pre-registros recientes</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-center">
                        <a href="{{ route('admin.preregistros') }}" class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>
                            Ver Todos los Pre-registros
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Citas Próximas -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Citas Próximas (7 días)
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($citasProximas as $cita)
                    <div class="mb-3 pb-3 border-bottom">
                        <h6 class="mb-1">{{ $cita->preregistro->nombre_completo }}</h6>
                        <p class="mb-1 text-muted small">
                            <i class="fas fa-calendar me-1"></i>
                            {{ $cita->fecha_cita->format('d/m/Y') }}
                            <i class="fas fa-clock ms-2 me-1"></i>
                            {{ \Carbon\Carbon::parse($cita->hora_cita)->format('H:i') }}
                        </p>
                        <span class="badge bg-{{ $cita->estatus == 'programada' ? 'info' : 'success' }}">
                            {{ ucfirst($cita->estatus) }}
                        </span>
                    </div>
                    @empty
                    <p class="text-muted text-center">No hay citas próximas</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

