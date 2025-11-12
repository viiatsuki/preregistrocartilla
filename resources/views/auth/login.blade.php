<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - Sistema de Preregistro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #003DA5 0%, #1E4A8C 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            width: 100%;
            max-width: 500px;
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo h1 {
            color: #003DA5;
            font-size: 2rem;
            font-weight: 700;
        }

        .logo p {
            color: #666;
            margin-top: 0.5rem;
        }

        .tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e1e5e9;
        }

        .tab {
            flex: 1;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            background: none;
            border: none;
            font-size: 1rem;
            font-weight: 500;
            color: #666;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .tab.active {
            color: #003DA5;
            border-bottom-color: #003DA5;
        }

        .tab:hover {
            color: #003DA5;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #003DA5;
            box-shadow: 0 0 0 3px rgba(0, 61, 165, 0.1);
        }

        .form-group input.error {
            border-color: #dc3545;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .remember-me input {
            margin-right: 0.5rem;
        }

        .btn-login {
            width: 100%;
            background: #003DA5;
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: #002A7A;
            transform: translateY(-2px);
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e1e5e9;
        }

        .register-link a {
            color: #003DA5;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #003DA5;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
        }

        .info-box p {
            margin: 0;
            color: #003DA5;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>Cartilla Militar</h1>
            <p>Iniciar Sesión</p>
        </div>

        <div class="tabs">
            <button type="button" class="tab active" onclick="switchTab('cliente')">
                <i class="fas fa-user"></i> Cliente
            </button>
            <button type="button" class="tab" onclick="switchTab('admin')">
                <i class="fas fa-shield-alt"></i> Administrador
            </button>
        </div>

        <!-- Formulario Cliente -->
        <form method="POST" action="{{ route('login') }}" id="form-cliente" class="tab-content active">
            @csrf
            <input type="hidden" name="tipo_usuario" value="cliente">

            <div class="info-box">
                <p><i class="fas fa-info-circle"></i> Ingresa tu CURP y número de teléfono registrado</p>
            </div>

            <div class="form-group">
                <label for="curp">CURP</label>
                <input id="curp" type="text" class="@error('curp') error @enderror" name="curp" value="{{ old('curp') }}" required autocomplete="curp" autofocus placeholder="Ingresa tu CURP (18 caracteres)" maxlength="18">
                @error('curp')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="telefono">Número de Teléfono</label>
                <input id="telefono" type="tel" class="@error('telefono') error @enderror" name="telefono" value="{{ old('telefono') }}" required autocomplete="tel" placeholder="Ingresa tu número de teléfono">
                @error('telefono')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember-me">
                <input type="checkbox" name="remember" id="remember-cliente" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember-cliente">Recordarme</label>
            </div>

            <button type="submit" class="btn-login">
                Iniciar Sesión
            </button>
        </form>

        <!-- Formulario Administrador -->
        <form method="POST" action="{{ route('login') }}" id="form-admin" class="tab-content">
            @csrf
            <input type="hidden" name="tipo_usuario" value="admin">

            <div class="info-box">
                <p><i class="fas fa-shield-alt"></i> Acceso restringido para personal autorizado</p>
            </div>

            <div class="form-group">
                <label for="numero_empleado">Número de Empleado</label>
                <input id="numero_empleado" type="text" class="@error('numero_empleado') error @enderror" name="numero_empleado" value="{{ old('numero_empleado') }}" required autocomplete="username" placeholder="Ingresa tu número de empleado">
                @error('numero_empleado')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-admin">Contraseña</label>
                <input id="password-admin" type="password" class="@error('password') error @enderror" name="password" required autocomplete="current-password" placeholder="Ingresa tu contraseña">
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember-me">
                <input type="checkbox" name="remember" id="remember-admin" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember-admin">Recordarme</label>
            </div>

            <button type="submit" class="btn-login">
                Iniciar Sesión
            </button>
        </form>

        @if (Route::has('register'))
            <div class="register-link">
                <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
            </div>
        @endif
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        function switchTab(tipo) {
            // Ocultar todos los tabs y contenidos
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Mostrar el tab seleccionado
            if (tipo === 'cliente') {
                document.querySelectorAll('.tab')[0].classList.add('active');
                document.getElementById('form-cliente').classList.add('active');
                document.getElementById('curp').focus();
            } else {
                document.querySelectorAll('.tab')[1].classList.add('active');
                document.getElementById('form-admin').classList.add('active');
                document.getElementById('numero_empleado').focus();
            }
        }

        // Auto-uppercase para CURP
        document.addEventListener('DOMContentLoaded', function() {
            const curpInput = document.getElementById('curp');
            if (curpInput) {
                curpInput.addEventListener('input', function() {
                    this.value = this.value.toUpperCase();
                });
            }
        });
    </script>
</body>
</html>
