@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">
                <i class="fas fa-list me-2"></i>
                Gestión de Pre-registros
            </h2>
            <p class="text-muted">Administra todos los pre-registros del sistema</p>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.preregistros') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Buscar</label>
                    <input type="text" name="buscar" class="form-control" value="{{ request('buscar') }}" placeholder="CURP, Nombre, Email...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estado</label>
                    <select name="estatus" class="form-select">
                        <option value="">Todos</option>
                        <option value="pendiente" {{ request('estatus') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_revision" {{ request('estatus') == 'en_revision' ? 'selected' : '' }}>En Revisión</option>
                        <option value="aprobado" {{ request('estatus') == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="rechazado" {{ request('estatus') == 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i>Buscar
                    </button>
                    <a href="{{ route('admin.preregistros') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-2"></i>Limpiar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Pre-registros -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Nombre Completo</th>
                            <th>CURP</th>
                            <th>Email</th>
                            <th>Estado</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($preregistros as $preregistro)
                        <tr>
                            <td>#{{ str_pad($preregistro->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $preregistro->nombre_completo }}</td>
                            <td>{{ $preregistro->curp }}</td>
                            <td>{{ $preregistro->email }}</td>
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
                            <td>{{ $preregistro->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.preregistros.show', $preregistro) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No se encontraron pre-registros
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            @if($preregistros->hasPages())
            <div class="mt-4">
                {{ $preregistros->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

