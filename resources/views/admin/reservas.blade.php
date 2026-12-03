@extends('layouts.hito')

@section('titulo', 'Reservas - Administrador')
@section('encabezado', 'Reservas')

@section('contenido')
    <section class="page-heading">
        <h1>Reservas del sistema</h1>
        <p>Consulta las reservas registradas por los clientes y actualiza su estado.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Listado de reservas</h2>
                <span class="panel-subtitle">{{ $reservas->count() }} reserva(s) registrada(s)</span>
            </div>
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
                        <th>Personas</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservas as $reserva)
                        <tr>
                            <td>R-{{ str_pad((string) $reserva->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $reserva->user->name }}</td>
                            <td>{{ $reserva->espacio->nombre }}</td>
                            <td>{{ $reserva->fecha->format('d/m/Y') }}</td>
                            <td>{{ substr($reserva->hora_inicio, 0, 5) }} - {{ substr($reserva->hora_fin, 0, 5) }}</td>
                            <td>{{ $reserva->personas }}</td>
                            <td><span class="badge {{ strtolower($reserva->estado) }}">{{ $reserva->estado }}</span></td>
                            <td>
                                @if($reserva->pago)
                                    Pago simulado {{ strtolower($reserva->pago->estado) }} · S/ {{ number_format($reserva->pago->importe_centimos / 100, 2) }}
                                @elseif($reserva->esFutura() && $reserva->estado !== 'Cancelada')
                                <form class="inline-form" method="POST" action="{{ route('admin.reservas.estado', $reserva) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="estado" aria-label="Estado de la reserva">
                                        <option value="Pendiente" @selected($reserva->estado === 'Pendiente')>Pendiente</option>
                                        <option value="Confirmada" @selected($reserva->estado === 'Confirmada')>Confirmada</option>
                                        <option value="Rechazada" @selected($reserva->estado === 'Rechazada')>Rechazada</option>
                                    </select>
                                    <button class="button-small" type="submit">Guardar</button>
                                </form>
                                @else
                                    Sin acciones disponibles
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-cell">No hay reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
