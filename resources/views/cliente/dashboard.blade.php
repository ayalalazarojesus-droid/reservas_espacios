@extends('layouts.hito')

@section('titulo', 'Panel de Cliente')
@section('encabezado', 'Panel de Cliente')

@section('contenido')
    <section class="page-heading">
        <h1>Panel de Cliente</h1>
        <p>Bienvenido, {{ auth()->user()->name }}. Consulta los espacios disponibles y organiza tus reservas.</p>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">{{ $resumen['reservas'] }}</span>
            <span class="stat-label">Mis reservas</span>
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
            <h2>Consultar espacios</h2>
            <p>Revisa capacidad, ubicación, tarifa y disponibilidad.</p>
            <a class="button" href="{{ route('cliente.espacios') }}">Ver espacios</a>
        </article>

        <article class="action-card">
            <h2>Nueva reserva</h2>
            <p>Completa el formulario para validar una solicitud de reserva.</p>
            <a class="button" href="{{ route('cliente.reservar') }}">Reservar</a>
        </article>

        <article class="action-card">
            <h2>Mis reservas</h2>
            <p>Consulta el estado de las solicitudes asociadas a tu cuenta.</p>
            <a class="button" href="{{ route('cliente.reservas') }}">Ver mis reservas</a>
        </article>
    </section>
@endsection
