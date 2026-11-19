@extends('layouts.hito')

@section('titulo', 'Panel del Cliente')
@section('encabezado', 'Panel del Cliente')

@section('contenido')
    <section class="page-heading">
        <h1>Panel del Cliente</h1>
        <p>Bienvenido, {{ auth()->user()->name }}. Consulta espacios disponibles y revisa tus reservas.</p>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">{{ $resumen['espacios'] }}</span>
            <span class="stat-label">Espacios disponibles</span>
        </div>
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

    <section class="panel dashboard-table">
        <div class="panel-header">
            <h2>Reservas recientes</h2>
            <a class="button-secondary" href="{{ route('cliente.reservas') }}">Ver todas</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Espacio</th>
                        <th>Fecha</th>
                        <th>Horario</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasRecientes as $reserva)
                        <tr>
                            <td>{{ $reserva->espacio->nombre }}</td>
                            <td>{{ $reserva->fecha->format('d/m/Y') }}</td>
                            <td>{{ substr($reserva->hora_inicio, 0, 5) }} - {{ substr($reserva->hora_fin, 0, 5) }}</td>
                            <td>
                                <span class="badge {{ strtolower($reserva->estado) }}">{{ $reserva->estado }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-cell">Todavía no tienes reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="actions-grid dashboard-actions">
        <article class="action-card">
            <h2>Consultar espacios</h2>
            <p>Revisa capacidad, ubicación, tarifa y disponibilidad actual.</p>
            <a class="button" href="{{ route('cliente.espacios') }}">Ver espacios</a>
        </article>
        <article class="action-card">
            <h2>Nueva reserva</h2>
            <p>Selecciona un espacio disponible y registra una nueva reserva.</p>
            <a class="button" href="{{ route('cliente.reservar') }}">Reservar</a>
        </article>
        <article class="action-card">
            <h2>Mis reservas</h2>
            <p>Consulta las reservas guardadas en tu cuenta y su estado.</p>
            <a class="button" href="{{ route('cliente.reservas') }}">Ver historial</a>
        </article>
    </section>
@endsection
