@extends('layouts.hito')

@section('titulo', 'Reservas - Administrador')
@section('encabezado', 'Reservas')

@section('contenido')
    <section class="page-heading">
        <h1>Reservas del sistema</h1>
        <p>Consulta las solicitudes registradas para los distintos espacios.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <h2>Listado de reservas</h2>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Espacio</th>
                        <th>Fecha</th>
                        <th>Horario</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservas as $reserva)
                        <tr>
                            <td>{{ $reserva['id'] }}</td>
                            <td>{{ $reserva['cliente'] }}</td>
                            <td>{{ $reserva['espacio'] }}</td>
                            <td>{{ $reserva['fecha'] }}</td>
                            <td>{{ $reserva['horario'] }}</td>
                            <td>
                                <span class="badge {{ $reserva['estado'] === 'Confirmada' ? 'confirmed' : 'pending' }}">
                                    {{ $reserva['estado'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
