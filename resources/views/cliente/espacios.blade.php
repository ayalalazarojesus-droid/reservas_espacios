@extends('layouts.hito')

@section('titulo', 'Espacios Disponibles')
@section('encabezado', 'Espacios')

@section('contenido')
    <section class="page-heading">
        <h1>Espacios disponibles</h1>
        <p>Consulta los espacios registrados y usa los filtros para encontrar una opción adecuada.</p>
    </section>

    <section class="filter-panel">
        <form method="GET" action="{{ route('cliente.espacios') }}" class="filter-grid">
            <div class="form-group">
                <label for="tipo">Tipo</label>
                <select id="tipo" name="tipo">
                    <option value="">Todos</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" @selected(request('tipo') === $tipo)>{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="ubicacion">Ubicación</label>
                <input id="ubicacion" name="ubicacion" type="text" value="{{ request('ubicacion') }}" placeholder="Ej. Edificio A">
            </div>

            <div class="form-group">
                <label for="capacidad">Capacidad mínima</label>
                <input id="capacidad" name="capacidad" type="number" min="1" value="{{ request('capacidad') }}" placeholder="Ej. 6">
            </div>

            <div class="filter-actions">
                <a class="button-secondary" href="{{ route('cliente.espacios') }}">Limpiar</a>
                <button class="button" type="submit">Filtrar</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Listado de espacios</h2>
                <span class="panel-subtitle">{{ $espacios->count() }} resultado(s)</span>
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
                        <th>Horario</th>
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
                            <td>{{ substr($espacio->hora_apertura, 0, 5) }} - {{ substr($espacio->hora_cierre, 0, 5) }}</td>
                            <td><span class="badge {{ strtolower($espacio->estado) }}">{{ $espacio->estado }}</span></td>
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
                            <td colspan="8" class="empty-cell">No se encontraron espacios con esos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
