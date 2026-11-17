@extends('layouts.hito')

@section('titulo', 'Mis Reservas')
@section('encabezado', 'Mis reservas')

@section('contenido')
    <section class="page-heading">
        <h1>Mis reservas</h1>
        <p>Consulta el estado de tus solicitudes de reserva.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <h2>Historial de reservas</h2>
            <a class="button" href="{{ route('cliente.reservar') }}">Nueva reserva</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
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
