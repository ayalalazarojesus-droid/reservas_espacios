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

    <section class="panel dashboard-table">
        <div class="panel-header">
            <h2>Reservas recientes</h2>
            <a class="button-secondary" href="{{ route('admin.reservas') }}">Ver todas</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Espacio</th>
                        <th>Fecha</th>
                        <th>Horario</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservasRecientes as $reserva)
                        <tr>
                            <td>{{ $reserva->user->name }}</td>
                            <td>{{ $reserva->espacio->nombre }}</td>
                            <td>{{ $reserva->fecha->format('d/m/Y') }}</td>
                            <td>{{ substr($reserva->hora_inicio, 0, 5) }} - {{ substr($reserva->hora_fin, 0, 5) }}</td>
                            <td><span class="badge {{ strtolower($reserva->estado) }}">{{ $reserva->estado }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">No hay reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="actions-grid dashboard-actions">
        <article class="action-card">
            <h2>Espacios</h2>
            <p>Consulta los espacios registrados y su disponibilidad actual.</p>
            <a class="button" href="{{ route('admin.espacios') }}">Ver espacios</a>
        </article>

        <article class="action-card">
            <h2>Nuevo espacio</h2>
            <p>Registra un espacio con capacidad, tarifa y horario disponible.</p>
            <a class="button" href="{{ route('admin.espacios.crear') }}">Registrar espacio</a>
        </article>

        <article class="action-card">
            <h2>Reservas</h2>
            <p>Revisa las solicitudes y actualiza su estado.</p>
            <a class="button" href="{{ route('admin.reservas') }}">Ver reservas</a>
        </article>
    </section>
@endsection
