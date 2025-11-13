<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistema de Preregistro para Cartilla Militar">

    <title>Sistema de Preregistro - Cartilla Militar</title>

        <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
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
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #003DA5;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: #003DA5;
            color: white;
        }

        /* Hero Section */
        .hero {
            padding: 4rem 0;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-button {
            display: inline-block;
            background: white;
            color: #003DA5;
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
        }

        /* Features Section */
        .features {
            background: white;
            padding: 4rem 0;
        }

        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #003DA5;
            margin-bottom: 3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: #003DA5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 2rem;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            color: #003DA5;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Process Section */
        .process {
            background: #E6F0FF;
            padding: 4rem 0;
        }

        .process h2 {
            text-align: center;
            font-size: 2.5rem;
            color: #003DA5;
            margin-bottom: 3rem;
        }

        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .step {
            text-align: center;
            position: relative;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: #003DA5;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 auto 1rem;
        }

        .step h3 {
            color: #003DA5;
            margin-bottom: 0.5rem;
        }

        .step p {
            color: #666;
        }

        /* Footer */
        .footer {
            background: #002A7A;
            color: white;
            padding: 2rem 0;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .nav-links {
                gap: 1rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
            </style>
    </head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">Cartilla Militar</div>
                <ul class="nav-links">
            @if (Route::has('login'))
                    @auth
                            <li><a href="{{ route('cliente.dashboard') }}">Panel de Control</a></li>
                    @else
                            <li><a href="{{ route('login') }}">Iniciar Sesión</a></li>
                        @if (Route::has('register'))
                                <li><a href="{{ route('register') }}">Registrarse</a></li>
                        @endif
                    @endauth
                    @endif
                </ul>
                </nav>
        </div>
        </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Sistema de Preregistro</h1>
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">Cartilla Militar</h2>
            <p>Simplifica tu proceso de registro para la cartilla militar. Un sistema moderno, seguro y fácil de usar para todos los ciudadanos mexicanos.</p>
            <a href="{{ route('register') }}" class="cta-button">Comenzar Preregistro</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>¿Por qué elegir nuestro sistema?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Proceso Rápido</h3>
                    <p>Completa tu preregistro en minutos desde la comodidad de tu hogar, sin necesidad de hacer largas filas.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>100% Seguro</h3>
                    <p>Tus datos están protegidos con los más altos estándares de seguridad y encriptación.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>Fácil de Usar</h3>
                    <p>Interfaz intuitiva y moderna diseñada para ser accesible para todos los usuarios.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process">
        <div class="container">
            <h2>¿Cómo funciona?</h2>
            <div class="process-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Regístrate</h3>
                    <p>Ingresa tu CURP y número telefónico para crear tu cuenta</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Completa tu información</h3>
                    <p>Llena todos los datos requeridos para tu cartilla militar</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Sube tus documentos</h3>
                    <p>Adjunta los documentos necesarios en formato digital</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Recibe confirmación</h3>
                    <p>Obtén tu número de folio y sigue el proceso presencial</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Sistema de Preregistro - Cartilla Militar. Todos los derechos reservados.</p>
        </div>
    </footer>
    </body>
</html>