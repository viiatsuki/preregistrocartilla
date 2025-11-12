@extends('layouts.app')

@section('title', 'Pre-registro - Cartilla Militar')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white py-4">
                    <div class="text-center">
                        <h3 class="mb-2">
                            <i class="fas fa-id-card me-2"></i>
                            Pre-registro de Cartilla Militar
                        </h3>
                        <p class="mb-0 small opacity-75">Complete los siguientes pasos para su pre-registro</p>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <!-- Mensajes de Error -->
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Error:</strong> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Progress Steps -->
                    <div class="progress-steps mb-5">
                        <div class="step-line"></div>
                        <div class="steps-container">
                            <div class="step active" data-step="1">
                                <div class="step-number">1</div>
                                <div class="step-label">Datos Personales</div>
                            </div>
                            <div class="step" data-step="2">
                                <div class="step-number">2</div>
                                <div class="step-label">Educación</div>
                            </div>
                            <div class="step" data-step="3">
                                <div class="step-number">3</div>
                                <div class="step-label">Domicilio</div>
                            </div>
                            <div class="step" data-step="4">
                                <div class="step-number">4</div>
                                <div class="step-label">Familia</div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('preregistro.store') }}" id="preregistro-form">
                        @csrf
                        
                        <!-- Step 1: Datos Personales -->
                        <div class="form-step active" id="step-1">
                            <h4 class="text-primary mb-4 pb-3 border-bottom">
                                <i class="fas fa-user-circle me-2"></i>
                                Paso 1: Datos Personales
                            </h4>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">CURP <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('curp') is-invalid @enderror" 
                                           name="curp" 
                                           value="{{ old('curp') }}" 
                                           maxlength="18" 
                                           placeholder="18 caracteres"
                                           required>
                                    @error('curp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           class="form-control @error('fecha_nacimiento') is-invalid @enderror" 
                                           name="fecha_nacimiento" 
                                           value="{{ old('fecha_nacimiento') }}" 
                                           required>
                                    @error('fecha_nacimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Nombre(s) <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nombre') is-invalid @enderror" 
                                           name="nombre" 
                                           value="{{ old('nombre') }}" 
                                           required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Apellido Paterno <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('apellido_paterno') is-invalid @enderror" 
                                           name="apellido_paterno" 
                                           value="{{ old('apellido_paterno') }}" 
                                           required>
                                    @error('apellido_paterno')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Apellido Materno <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('apellido_materno') is-invalid @enderror" 
                                           name="apellido_materno" 
                                           value="{{ old('apellido_materno') }}" 
                                           required>
                                    @error('apellido_materno')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Sexo <span class="text-danger">*</span></label>
                                    <select class="form-select @error('sexo') is-invalid @enderror" 
                                            name="sexo" 
                                            required>
                                        <option value="">Seleccionar...</option>
                                        <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino</option>
                                        <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Femenino</option>
                                    </select>
                                    @error('sexo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">Estado Civil <span class="text-danger">*</span></label>
                                    <select class="form-select @error('estado_civil') is-invalid @enderror" 
                                            name="estado_civil" 
                                            required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Soltero" {{ old('estado_civil') == 'Soltero' ? 'selected' : '' }}>Soltero(a)</option>
                                        <option value="Casado" {{ old('estado_civil') == 'Casado' ? 'selected' : '' }}>Casado(a)</option>
                                        <option value="Divorciado" {{ old('estado_civil') == 'Divorciado' ? 'selected' : '' }}>Divorciado(a)</option>
                                        <option value="Viudo" {{ old('estado_civil') == 'Viudo' ? 'selected' : '' }}>Viudo(a)</option>
                                        <option value="Unión Libre" {{ old('estado_civil') == 'Unión Libre' ? 'selected' : '' }}>Unión Libre</option>
                                    </select>
                                    @error('estado_civil')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Lugar de Nacimiento <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('lugar_nacimiento') is-invalid @enderror" 
                                           name="lugar_nacimiento" 
                                           value="{{ old('lugar_nacimiento') }}" 
                                           placeholder="Ciudad o Localidad"
                                           required>
                                    @error('lugar_nacimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Educación y Ocupación -->
                        <div class="form-step" id="step-2">
                            <h4 class="text-primary mb-4 pb-3 border-bottom">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Paso 2: Educación y Ocupación
                            </h4>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Ocupación Actual <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('ocupacion') is-invalid @enderror" 
                                           name="ocupacion" 
                                           value="{{ old('ocupacion') }}" 
                                           placeholder="Ej: Estudiante, Empleado, etc."
                                           required>
                                    @error('ocupacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">¿Sabe leer y escribir? <span class="text-danger">*</span></label>
                                    <select class="form-select @error('sabe_leer_escribir') is-invalid @enderror" 
                                            name="sabe_leer_escribir" 
                                            required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Si" {{ old('sabe_leer_escribir', 'Si') == 'Si' ? 'selected' : '' }}>Sí</option>
                                        <option value="No" {{ old('sabe_leer_escribir') == 'No' ? 'selected' : '' }}>No</option>
                                    </select>
                                    @error('sabe_leer_escribir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Grado Máximo de Estudios <span class="text-danger">*</span></label>
                                    <select class="form-select @error('grado_estudios') is-invalid @enderror" 
                                            name="grado_estudios" 
                                            required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Sin estudios" {{ old('grado_estudios') == 'Sin estudios' ? 'selected' : '' }}>Sin estudios</option>
                                        <option value="Primaria incompleta" {{ old('grado_estudios') == 'Primaria incompleta' ? 'selected' : '' }}>Primaria incompleta</option>
                                        <option value="Primaria completa" {{ old('grado_estudios') == 'Primaria completa' ? 'selected' : '' }}>Primaria completa</option>
                                        <option value="Secundaria incompleta" {{ old('grado_estudios') == 'Secundaria incompleta' ? 'selected' : '' }}>Secundaria incompleta</option>
                                        <option value="Secundaria completa" {{ old('grado_estudios') == 'Secundaria completa' ? 'selected' : '' }}>Secundaria completa</option>
                                        <option value="Bachillerato incompleto" {{ old('grado_estudios') == 'Bachillerato incompleto' ? 'selected' : '' }}>Bachillerato incompleto</option>
                                        <option value="Bachillerato completo" {{ old('grado_estudios') == 'Bachillerato completo' ? 'selected' : '' }}>Bachillerato completo</option>
                                        <option value="Técnico Superior Universitario" {{ old('grado_estudios') == 'Técnico Superior Universitario' ? 'selected' : '' }}>Técnico Superior Universitario</option>
                                        <option value="Licenciatura incompleta" {{ old('grado_estudios') == 'Licenciatura incompleta' ? 'selected' : '' }}>Licenciatura incompleta</option>
                                        <option value="Licenciatura completa" {{ old('grado_estudios') == 'Licenciatura completa' ? 'selected' : '' }}>Licenciatura completa</option>
                                        <option value="Posgrado" {{ old('grado_estudios') == 'Posgrado' ? 'selected' : '' }}>Posgrado</option>
                                    </select>
                                    @error('grado_estudios')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Domicilio -->
                        <div class="form-step" id="step-3">
                            <h4 class="text-primary mb-4 pb-3 border-bottom">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                Paso 3: Datos de Contacto y Domicilio
                            </h4>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Teléfono <span class="text-danger">*</span></label>
                                    <input type="tel" 
                                           class="form-control @error('telefono') is-invalid @enderror" 
                                           name="telefono" 
                                           value="{{ old('telefono') }}" 
                                           placeholder="10 dígitos"
                                           required>
                                    @error('telefono')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Correo Electrónico <span class="text-danger">*</span></label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           placeholder="correo@ejemplo.com"
                                           required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Dirección <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('direccion') is-invalid @enderror" 
                                           name="direccion" 
                                           value="{{ old('direccion') }}" 
                                           placeholder="Calle, número, referencias"
                                           required>
                                    @error('direccion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Colonia <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('colonia') is-invalid @enderror" 
                                           name="colonia" 
                                           value="{{ old('colonia') }}" 
                                           required>
                                    @error('colonia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Municipio <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('municipio') is-invalid @enderror" 
                                           name="municipio" 
                                           value="{{ old('municipio') }}" 
                                           required>
                                    @error('municipio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('estado') is-invalid @enderror" 
                                           name="estado" 
                                           value="{{ old('estado') }}" 
                                           required>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Código Postal <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('codigo_postal') is-invalid @enderror" 
                                           name="codigo_postal" 
                                           value="{{ old('codigo_postal') }}" 
                                           maxlength="5" 
                                           placeholder="5 dígitos"
                                           required>
                                    @error('codigo_postal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Estado de Nacimiento <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('estado_nacimiento') is-invalid @enderror" 
                                           name="estado_nacimiento" 
                                           value="{{ old('estado_nacimiento') }}" 
                                           required>
                                    @error('estado_nacimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Municipio de Nacimiento</label>
                                    <input type="text" 
                                           class="form-control @error('municipio_nacimiento') is-invalid @enderror" 
                                           name="municipio_nacimiento" 
                                           value="{{ old('municipio_nacimiento') }}" 
                                           placeholder="Opcional">
                                    @error('municipio_nacimiento')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <input type="hidden" name="nacionalidad" value="Mexicana">
                        </div>

                        <!-- Step 4: Datos de los Padres -->
                        <div class="form-step" id="step-4">
                            <h4 class="text-primary mb-4 pb-3 border-bottom">
                                <i class="fas fa-users me-2"></i>
                                Paso 4: Datos de los Padres
                            </h4>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Información requerida:</strong> Los datos de sus padres son obligatorios para completar el trámite de cartilla militar.
                            </div>
                            
                            <h5 class="mb-3 text-primary">
                                <i class="fas fa-male me-2"></i>
                                Datos del Padre
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Nombre(s) <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nombre_padre') is-invalid @enderror" 
                                           name="nombre_padre" 
                                           value="{{ old('nombre_padre') }}"
                                           required>
                                    @error('nombre_padre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Apellido Paterno <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('apellido_paterno_padre') is-invalid @enderror" 
                                           name="apellido_paterno_padre" 
                                           value="{{ old('apellido_paterno_padre') }}"
                                           required>
                                    @error('apellido_paterno_padre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Apellido Materno <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('apellido_materno_padre') is-invalid @enderror" 
                                           name="apellido_materno_padre" 
                                           value="{{ old('apellido_materno_padre') }}"
                                           required>
                                    @error('apellido_materno_padre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <h5 class="mb-3 mt-4 text-primary">
                                <i class="fas fa-female me-2"></i>
                                Datos de la Madre
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Nombre(s) <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('nombre_madre') is-invalid @enderror" 
                                           name="nombre_madre" 
                                           value="{{ old('nombre_madre') }}"
                                           required>
                                    @error('nombre_madre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Apellido Paterno <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('apellido_paterno_madre') is-invalid @enderror" 
                                           name="apellido_paterno_madre" 
                                           value="{{ old('apellido_paterno_madre') }}"
                                           required>
                                    @error('apellido_paterno_madre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Apellido Materno <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('apellido_materno_madre') is-invalid @enderror" 
                                           name="apellido_materno_madre" 
                                           value="{{ old('apellido_materno_madre') }}"
                                           required>
                                    @error('apellido_materno_madre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="d-flex justify-content-between mt-5 pt-4 border-top">
                            <button type="button" class="btn btn-outline-secondary btn-lg" id="prev-btn" style="display: none;">
                                <i class="fas fa-arrow-left me-2"></i>
                                Anterior
                            </button>
                            <button type="button" class="btn btn-primary btn-lg ms-auto" id="next-btn">
                                Siguiente
                                <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                            <button type="submit" class="btn btn-success btn-lg ms-auto" id="submit-btn" style="display: none;">
                                <i class="fas fa-check-circle me-2"></i>
                                Enviar Pre-registro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Progress Steps Styles */
    .progress-steps {
        position: relative;
        padding: 0;
    }
    
    .step-line {
        position: absolute;
        top: 25px;
        left: 12.5%;
        right: 12.5%;
        height: 4px;
        background: #e9ecef;
        z-index: 1;
    }
    
    .steps-container {
        display: flex;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }
    
    .step {
        flex: 1;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .step-number {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: white;
        border: 4px solid #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-weight: bold;
        font-size: 1.2rem;
        color: #6c757d;
        transition: all 0.3s ease;
    }
    
    .step-label {
        font-size: 0.9rem;
        color: #6c757d;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .step.active .step-number {
        background: linear-gradient(135deg, #0066CC 0%, #0088FF 100%);
        border-color: #0066CC;
        color: white;
        box-shadow: 0 4px 10px rgba(0, 102, 204, 0.3);
    }
    
    .step.active .step-label {
        color: #0066CC;
        font-weight: 600;
    }
    
    .step.completed .step-number {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }
    
    .step.completed .step-number::before {
        content: '✓';
        font-size: 1.5rem;
    }
    
    .step.completed .step-label {
        color: #28a745;
    }
    
    /* Form Steps */
    .form-step {
        display: none;
        animation: fadeInUp 0.5s ease;
    }
    
    .form-step.active {
        display: block;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Form Styling */
    .form-label {
        color: #495057;
        margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #0066CC;
        box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.25);
    }
    
    /* Button Styling */
    .btn-lg {
        padding: 0.75rem 2rem;
        font-size: 1.1rem;
        border-radius: 8px;
        font-weight: 600;
    }
    
    .btn-outline-secondary {
        border: 2px solid #6c757d;
        color: #6c757d;
    }
    
    .btn-outline-secondary:hover {
        background: #6c757d;
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .step-label {
            font-size: 0.75rem;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        
        .btn-lg {
            padding: 0.6rem 1.5rem;
            font-size: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    let currentStep = 1;
    const totalSteps = 4;
    
    function updateStepIndicator() {
        for (let i = 1; i <= totalSteps; i++) {
            const step = document.querySelector(`.step[data-step="${i}"]`);
            step.classList.remove('active', 'completed');
            
            if (i < currentStep) {
                step.classList.add('completed');
            } else if (i === currentStep) {
                step.classList.add('active');
            }
        }
    }
    
    function showStep(step) {
        // Hide all steps
        document.querySelectorAll('.form-step').forEach(el => {
            el.classList.remove('active');
        });
        
        // Show current step
        document.getElementById(`step-${step}`).classList.add('active');
        
        // Update navigation buttons
        document.getElementById('prev-btn').style.display = step > 1 ? 'inline-block' : 'none';
        document.getElementById('next-btn').style.display = step < totalSteps ? 'inline-block' : 'none';
        document.getElementById('submit-btn').style.display = step === totalSteps ? 'inline-block' : 'none';
        
        updateStepIndicator();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function validateCurrentStep() {
        const currentStepEl = document.getElementById(`step-${currentStep}`);
        const requiredFields = currentStepEl.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            const firstInvalid = currentStepEl.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
        }
        
        return isValid;
    }
    
    document.getElementById('next-btn').addEventListener('click', function() {
        if (validateCurrentStep()) {
            currentStep++;
            showStep(currentStep);
        }
    });
    
    document.getElementById('prev-btn').addEventListener('click', function() {
        currentStep--;
        showStep(currentStep);
    });
    
    // Click en los pasos
    document.querySelectorAll('.step').forEach((step, index) => {
        step.addEventListener('click', function() {
            const stepNumber = parseInt(this.dataset.step);
            if (stepNumber < currentStep || stepNumber === currentStep) {
                currentStep = stepNumber;
                showStep(currentStep);
            }
        });
    });
    
    // Validaciones en tiempo real
    const curpInput = document.querySelector('[name="curp"]');
    if (curpInput) {
        curpInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }
    
    const codigoPostalInput = document.querySelector('[name="codigo_postal"]');
    if (codigoPostalInput) {
        codigoPostalInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 5);
        });
    }
    
    const telefonoInput = document.querySelector('[name="telefono"]');
    if (telefonoInput) {
        telefonoInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });
    }
    
    // Validación del formulario
    document.getElementById('preregistro-form').addEventListener('submit', function(e) {
        if (!validateCurrentStep()) {
            e.preventDefault();
            e.stopPropagation();
        }
    });
    
    // Inicializar
    showStep(1);
</script>
@endpush
