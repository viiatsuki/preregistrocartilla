<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrarse - Sistema de Preregistro</title>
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
            padding: 2rem 0;
        }

        .register-container {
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

        .curp-info {
            background: #E6F0FF;
            border: 1px solid #003DA5;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            color: #003DA5;
        }

        .curp-info strong {
            display: block;
            margin-bottom: 0.5rem;
        }

        .btn-register {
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

        .btn-register:hover {
            background: #002A7A;
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e1e5e9;
        }

        .login-link a {
            color: #003DA5;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .password-requirements {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #666;
        }

        .password-requirements ul {
            margin: 0.5rem 0 0 1rem;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">
            <h1>Cartilla Militar</h1>
            <p>Crear Cuenta</p>
                        </div>

        <div class="curp-info">
            <strong>Información importante:</strong>
            Tu CURP (Clave Única de Registro de Población) es tu identificador único en el sistema. 
            Asegúrate de ingresarlo correctamente ya que será necesario para todos los trámites.
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nombre Completo</label>
                <input id="name" type="text" class="@error('name') error @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Ingresa tu nombre completo">
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                                @enderror
                        </div>

            <div class="form-group">
                <label for="curp">CURP</label>
                <input id="curp" type="text" class="@error('curp') error @enderror" name="curp" value="{{ old('curp') }}" required autocomplete="curp" placeholder="Ej: ABCD123456HDFXXX01" maxlength="18" style="text-transform: uppercase;">
                @error('curp')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="telefono">Número Telefónico</label>
                <input id="telefono" type="tel" class="@error('telefono') error @enderror" name="telefono" value="{{ old('telefono') }}" required autocomplete="tel" placeholder="Ej: 5551234567">
                @error('telefono')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="curp-info" style="background: #fff3cd; border-color: #ffc107; color: #856404;">
                <strong>Inicio de sesión:</strong>
                Para iniciar sesión solo necesitarás tu CURP y número de teléfono. No necesitas crear una contraseña.
            </div>

            <button type="submit" class="btn-register">
                Crear Cuenta
            </button>
        </form>

        <div class="login-link">
            <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión aquí</a></p>
        </div>
    </div>

    <script>
        // Convertir CURP a mayúsculas automáticamente
        document.getElementById('curp').addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });

        // Validación básica de CURP
        document.getElementById('curp').addEventListener('blur', function(e) {
            const curp = e.target.value;
            if (curp.length > 0 && curp.length !== 18) {
                e.target.style.borderColor = '#dc3545';
            } else {
                e.target.style.borderColor = '#e1e5e9';
            }
        });

        // Validación básica de teléfono
        document.getElementById('telefono').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
</body>
</html>