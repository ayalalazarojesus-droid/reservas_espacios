@extends('layouts.hito')

@section('titulo', 'Mis Reservas')
@section('encabezado', 'Mis reservas')

@section('contenido')
    <section class="page-heading">
        <h1>Mis reservas</h1>
        <p>Consulta las reservas guardadas en tu cuenta y revisa su estado.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Historial de reservas</h2>
                <span class="panel-subtitle">{{ $reservas->count() }} reserva(s) registrada(s)</span>
            </div>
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
                        <th>Personas</th>
                        <th>Estado</th>
                        <th>Pago y acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservas as $reserva)
                        <tr>
                            <td>R-{{ str_pad((string) $reserva->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $reserva->espacio->nombre }}</td>
                            <td>{{ $reserva->fecha->format('d/m/Y') }}</td>
                            <td>{{ substr($reserva->hora_inicio, 0, 5) }} - {{ substr($reserva->hora_fin, 0, 5) }}</td>
                            <td>{{ $reserva->personas }}</td>
                            <td>
                                <span class="badge {{ strtolower($reserva->estado) }}">{{ $reserva->estado }}</span>
                            </td>
                            <td>
                                @if($reserva->pago)
                                    Pago simulado {{ strtolower($reserva->pago->estado) }} · S/ {{ number_format($reserva->pago->importe_centimos / 100, 2) }}
                                @elseif($reserva->estado === 'Pendiente' && $reserva->esFutura())
                                    <form method="POST" action="{{ route('cliente.reservas.pagar', $reserva) }}">
                                        @csrf
                                        <button class="button-small" type="submit">Simular pago de S/ {{ number_format($reserva->importeCentimos() / 100, 2) }}</button>
                                    </form>
                                @endif
                                @if($reserva->esCancelable())
                                    <form method="POST" action="{{ route('cliente.reservas.cancelar', $reserva) }}" onsubmit="return confirm('¿Cancelar esta reserva?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="button-secondary" type="submit">Cancelar reserva</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">Todavía no tienes reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
