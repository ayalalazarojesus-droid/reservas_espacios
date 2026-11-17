@extends('layouts.hito')

@section('titulo', 'Panel de Administrador')
@section('encabezado', 'Panel de Administrador')

@section('contenido')
    <section class="page-heading">
        <h1>Panel de Administrador</h1>
        <p>Consulta el estado general del sistema y accede a las funciones principales.</p>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">{{ $resumen['espacios'] }}</span>
            <span class="stat-label">Espacios registrados</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $resumen['reservas'] }}</span>
            <span class="stat-label">Reservas registradas</span>
        </div>
        <div class="stat-card accent">
            <span class="stat-number">{{ $resumen['confirmadas'] }}</span>
            <span class="stat-label">Confirmadas</span>
        </div>
        <div class="stat-card warning">
            <span class="stat-number">{{ $resumen['pendientes'] }}</span>
            <span class="stat-label">Pendientes</span>
        </div>
    </section>

    <section class="actions-grid">
        <article class="action-card">
            <h2>Espacios</h2>
            <p>Consulta los espacios registrados y su disponibilidad actual.</p>
            <a class="button" href="{{ route('admin.espacios') }}">Ver espacios</a>
        </article>

        <article class="action-card">
            <h2>Nuevo espacio</h2>
            <p>Completa el formulario para validar los datos de un nuevo espacio.</p>
            <a class="button" href="{{ route('admin.espacios.crear') }}">Registrar espacio</a>
        </article>

        <article class="action-card">
            <h2>Reservas</h2>
            <p>Revisa las solicitudes de reserva registradas por los clientes.</p>
            <a class="button" href="{{ route('admin.reservas') }}">Ver reservas</a>
        </article>
    </section>
@endsection
