@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Mensaje de Éxito -->
            <div class="text-center mb-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                </div>
                <h1 class="display-4 fw-bold text-success mb-3">¡Listo!</h1>
                <p class="lead text-muted">Tu pre-registro ha sido creado exitosamente</p>
            </div>

            <!-- Información del Preregistro -->
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-success text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-clipboard-check me-2"></i>
                        Pre-Registro Completado
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-user me-2 text-primary"></i>Nombre Completo:</strong>
                            <p class="mb-0">{{ $preregistro->nombre_completo }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-id-card me-2 text-primary"></i>CURP:</strong>
                            <p class="mb-0">{{ $preregistro->curp }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-phone me-2 text-primary"></i>Teléfono:</strong>
                            <p class="mb-0">{{ $preregistro->telefono }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong><i class="fas fa-envelope me-2 text-primary"></i>Email:</strong>
                            <p class="mb-0">{{ $preregistro->email }}</p>
                        </div>
                        <div class="col-12">
                            <strong><i class="fas fa-map-marker-alt me-2 text-primary"></i>Dirección:</strong>
                            <p class="mb-0">{{ $preregistro->direccion_completa }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información de la Cita -->
            <div class="card shadow-lg border-primary mb-4" style="border-width: 3px;">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-check me-2"></i>
                        Tu Cita Programada
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <h5 class="text-primary mb-2">
                                        <i class="fas fa-calendar me-2"></i>
                                        Fecha y Hora
                                    </h5>
                                    <p class="mb-0 fs-4 fw-bold">
                                        {{ $cita->fecha_cita->format('d/m/Y') }}
                                    </p>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-clock me-2"></i>
                                        {{ \Carbon\Carbon::parse($cita->hora_cita)->format('h:i A') }}
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h5 class="text-primary mb-2">
                                        <i class="fas fa-map-marker-alt me-2"></i>
                                        Lugar
                                    </h5>
                                    <p class="mb-0 fw-bold">{{ $cita->lugar_cita }}</p>
                                    <p class="mb-0 text-muted">
                                        {{ $cita->municipio_cita }}, {{ $cita->estado_cita }}
                                    </p>
                                </div>
                            </div>
                            
                            @if($cita->instrucciones)
                            <div class="alert alert-info mb-0">
                                <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Instrucciones:</h6>
                                <p class="mb-0">{{ $cita->instrucciones }}</p>
                            </div>
                            @endif
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-4 bg-light rounded">
                                <h6 class="text-muted mb-3">Estado</h6>
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="fas fa-check-circle me-2"></i>
                                    {{ ucfirst($cita->estatus) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contador Regresivo -->
            <div class="card shadow-lg border-warning mb-4" style="border-width: 3px;">
                <div class="card-header bg-warning text-dark py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-hourglass-half me-2"></i>
                        Tiempo Restante para tu Cita
                    </h4>
                </div>
                <div class="card-body p-5 text-center">
                    <div id="countdown" class="row">
                        <div class="col-6 col-md-3 mb-3">
                            <div class="countdown-item bg-primary text-white rounded p-4">
                                <div class="countdown-number" id="days">00</div>
                                <div class="countdown-label">Días</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <div class="countdown-item bg-info text-white rounded p-4">
                                <div class="countdown-number" id="hours">00</div>
                                <div class="countdown-label">Horas</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <div class="countdown-item bg-success text-white rounded p-4">
                                <div class="countdown-number" id="minutes">00</div>
                                <div class="countdown-label">Minutos</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-3">
                            <div class="countdown-item bg-warning text-dark rounded p-4">
                                <div class="countdown-number" id="seconds">00</div>
                                <div class="countdown-label">Segundos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documentos Requeridos -->
            @if($cita->documentos_requeridos)
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-info text-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>
                        Documentos Requeridos
                    </h5>
                </div>
                <div class="card-body p-4">
                    <p class="mb-0">{{ $cita->documentos_requeridos }}</p>
                </div>
            </div>
            @endif

            <!-- Botones de Acción -->
            <div class="text-center mb-4">
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-home me-2"></i>
                    Ir al Panel de Control
                </a>
                <a href="{{ route('preregistro.show', $preregistro) }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-eye me-2"></i>
                    Ver Detalles del Pre-Registro
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .countdown-item {
        transition: transform 0.3s ease;
    }
    
    .countdown-item:hover {
        transform: scale(1.05);
    }
    
    .countdown-number {
        font-size: 2.5rem;
        font-weight: bold;
        line-height: 1.2;
    }
    
    .countdown-label {
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 0.5rem;
    }
    
    @media (max-width: 768px) {
        .countdown-number {
            font-size: 2rem;
        }
    }
</style>

<script>
    // Configurar la fecha de la cita
    const citaFechaString = '{{ $cita->fecha_cita->format('Y-m-d') }}T{{ \Carbon\Carbon::parse($cita->hora_cita)->format('H:i:s') }}';
    const citaFecha = new Date(citaFechaString).getTime();
    
    // Actualizar el contador cada segundo
    const countdownInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = citaFecha - now;
        
        // Calcular días, horas, minutos y segundos
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        // Mostrar los valores
        document.getElementById('days').textContent = String(days).padStart(2, '0');
        document.getElementById('hours').textContent = String(hours).padStart(2, '0');
        document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
        document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        
        // Si la cuenta regresiva termina
        if (distance < 0) {
            clearInterval(countdownInterval);
            document.getElementById('days').textContent = '00';
            document.getElementById('hours').textContent = '00';
            document.getElementById('minutes').textContent = '00';
            document.getElementById('seconds').textContent = '00';
            
            // Mostrar mensaje
            const countdownDiv = document.getElementById('countdown');
            countdownDiv.innerHTML = '<div class="col-12"><div class="alert alert-success"><h4><i class="fas fa-check-circle me-2"></i>¡Es el día de tu cita! ¡Buena suerte!</h4></div></div>';
        }
    }, 1000);
</script>
@endsection

