@extends('layouts.hito')

@section('titulo', 'Espacios Disponibles')
@section('encabezado', 'Espacios')

@section('contenido')
    <section class="page-heading">
        <h1>Espacios disponibles</h1>
        <p>Consulta la información básica de los espacios antes de realizar una reserva.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <h2>Listado de espacios</h2>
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
                    @foreach($espacios as $espacio)
                        <tr>
                            <td>{{ $espacio['nombre'] }}</td>
                            <td>{{ $espacio['tipo'] }}</td>
                            <td>{{ $espacio['capacidad'] }}</td>
                            <td>{{ $espacio['ubicacion'] }}</td>
                            <td>{{ $espacio['tarifa'] }}</td>
                            <td>
                                <span class="badge {{ $espacio['estado'] === 'Disponible' ? 'available' : 'reserved' }}">
                                    {{ $espacio['estado'] }}
                                </span>
                            </td>
                            <td>
                                @if($espacio['estado'] === 'Disponible')
                                    <a class="button" href="{{ route('cliente.reservar', ['espacio' => $espacio['id']]) }}">Reservar</a>
                                @else
                                    <span class="stat-label">No disponible</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
