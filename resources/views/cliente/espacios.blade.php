@extends('layouts.hito')

@section('titulo', 'Espacios Disponibles')
@section('encabezado', 'Espacios')

@section('contenido')
    <section class="page-heading">
        <h1>Espacios disponibles</h1>
        <p>Consulta los espacios registrados en el sistema y selecciona uno para realizar una reserva.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Listado de espacios</h2>
                <span class="panel-subtitle">Datos obtenidos desde la base de datos</span>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Espacio</th>
                        <th>Tipo</th>
                        <th>Capacidad</th>
                        <th>Ubicación</th>
                        <th>Tarifa</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($espacios as $espacio)
                        <tr>
                            <td>{{ $espacio->nombre }}</td>
                            <td>{{ $espacio->tipo }}</td>
                            <td>{{ $espacio->capacidad }} personas</td>
                            <td>{{ $espacio->ubicacion }}</td>
                            <td>S/ {{ number_format((float) $espacio->tarifa, 2) }}</td>
                            <td>
                                <span class="badge {{ strtolower($espacio->estado) }}">{{ $espacio->estado }}</span>
                            </td>
                            <td>
                                @if($espacio->estado === 'Disponible')
                                    <a class="button" href="{{ route('cliente.reservar', ['espacio' => $espacio->id]) }}">Reservar</a>
                                @else
                                    <span class="stat-label">No disponible</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">No hay espacios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
