<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Reservas de Espacios')</title>
    <link rel="stylesheet" href="{{ asset('css/hito.css') }}">
</head>
<body>
    <button class="menu-button" id="menuButton" type="button" aria-label="Abrir menú">
        <span class="menu-symbol">☰</span>
        <span>Menú</span>
    </button>

    <div class="menu-overlay" id="menuOverlay"></div>

    <aside class="side-menu" id="sideMenu">
        <div class="side-menu-header">
            <div>
                <strong>Reservas de Espacios</strong>
                <small>{{ auth()->user()->tipo === 'admin' ? 'Administrador' : 'Cliente' }}</small>
            </div>
            <button type="button" class="close-menu" id="closeMenu" aria-label="Cerrar menú">×</button>
        </div>

        <nav class="side-menu-nav">
            @if(auth()->user()->tipo === 'admin')
                <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Inicio</a>
                <a class="{{ request()->routeIs('admin.espacios') ? 'active' : '' }}" href="{{ route('admin.espacios') }}">Espacios</a>
                <a class="{{ request()->routeIs('admin.espacios.crear') ? 'active' : '' }}" href="{{ route('admin.espacios.crear') }}">Nuevo espacio</a>
                <a class="{{ request()->routeIs('admin.reservas') ? 'active' : '' }}" href="{{ route('admin.reservas') }}">Reservas</a>
            @else
                <a class="{{ request()->routeIs('cliente.dashboard') ? 'active' : '' }}" href="{{ route('cliente.dashboard') }}">Inicio</a>
                <a class="{{ request()->routeIs('cliente.espacios') ? 'active' : '' }}" href="{{ route('cliente.espacios') }}">Espacios</a>
                <a class="{{ request()->routeIs('cliente.reservar') ? 'active' : '' }}" href="{{ route('cliente.reservar') }}">Reservar</a>
                <a class="{{ request()->routeIs('cliente.reservas') ? 'active' : '' }}" href="{{ route('cliente.reservas') }}">Mis reservas</a>
            @endif
        </nav>

        <div class="side-menu-user">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ auth()->user()->email }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <header class="topbar">
        <div class="topbar-text">
            <strong>@yield('encabezado', 'Panel')</strong>
            <span>Sistema de Reservas de Espacios de Trabajo</span>
        </div>
        <div class="user-label">{{ auth()->user()->name }}</div>
    </header>

    <main class="page-container">
        @if(session('mensaje'))
            <div class="alert success">{{ session('mensaje') }}</div>
        @endif

        @if($errors->any())
            <div class="alert error">
                Revisa los campos marcados antes de continuar.
            </div>
        @endif

        @yield('contenido')
    </main>

    <script>
        const menuButton = document.getElementById('menuButton');
        const sideMenu = document.getElementById('sideMenu');
        const closeMenu = document.getElementById('closeMenu');
        const menuOverlay = document.getElementById('menuOverlay');

        function abrirMenu() {
            sideMenu.classList.add('open');
            menuOverlay.classList.add('open');
        }

        function cerrarMenu() {
            sideMenu.classList.remove('open');
            menuOverlay.classList.remove('open');
        }

        menuButton.addEventListener('click', abrirMenu);
        closeMenu.addEventListener('click', cerrarMenu);
        menuOverlay.addEventListener('click', cerrarMenu);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                cerrarMenu();
            }
        });
    </script>
</body>
</html>
