<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas de Espacios de Trabajo</title>
    <link rel="stylesheet" href="{{ asset('css/hito.css') }}">
</head>
<body>
    <header class="welcome-header">
        <h2>Reservas de Espacios</h2>

        <nav class="welcome-nav">
            @auth
                <a href="{{ route('dashboard') }}">Ir a mi panel</a>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}">Registrarse</a>
                @endif
            @endauth
        </nav>
    </header>

    <main class="welcome-main">
        <h1>Sistema de Reservas de Espacios de Trabajo</h1>
        <p>Consulta espacios disponibles, registra solicitudes de reserva y administra la información desde una interfaz sencilla.</p>

        <section class="welcome-grid">
            <article class="welcome-card">
                <h3>Consultar espacios</h3>
                <p>Revisa los espacios disponibles, su capacidad, ubicación y tarifa.</p>
            </article>
            <article class="welcome-card">
                <h3>Realizar reservas</h3>
                <p>Los clientes pueden completar un formulario de solicitud de reserva.</p>
            </article>
            <article class="welcome-card">
                <h3>Administrar</h3>
                <p>El administrador cuenta con vistas propias para espacios y reservas.</p>
            </article>
        </section>

        <div class="welcome-message">
            @auth
                Bienvenido, {{ auth()->user()->name }}. Accede a tu panel para continuar.
            @else
                Inicia sesión o crea una cuenta para acceder al sistema.
            @endauth
        </div>
    </main>
</body>
</html>
