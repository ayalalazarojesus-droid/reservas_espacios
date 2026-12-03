@extends('layouts.hito')

@section('titulo', 'Espacios - Administrador')
@section('encabezado', 'Espacios')

@section('contenido')
    <section class="page-heading">
        <h1>Espacios registrados</h1>
        <p>Consulta los espacios guardados en la base de datos y administra su disponibilidad.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Listado de espacios</h2>
                <span class="panel-subtitle">{{ $espacios->count() }} espacio(s) registrado(s)</span>
            </div>
            <a class="button" href="{{ route('admin.espacios.crear') }}">Registrar espacio</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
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
                            <td>{{ $espacio->id }}</td>
                            <td>{{ $espacio->nombre }}</td>
                            <td>{{ $espacio->tipo }}</td>
                            <td>{{ $espacio->capacidad }} personas</td>
                            <td>{{ $espacio->ubicacion }}</td>
                            <td>S/ {{ number_format((float) $espacio->tarifa, 2) }}</td>
                            <td>{{ substr($espacio->hora_apertura, 0, 5) }} - {{ substr($espacio->hora_cierre, 0, 5) }}</td>
                            <td><span class="badge {{ strtolower($espacio->estado) }}">{{ $espacio->estado }}</span></td>
                            <td>
                                <a class="button-secondary" href="{{ route('admin.espacios.disponibilidad', $espacio) }}">Disponibilidad</a>
                                <a class="button-secondary" href="{{ route('admin.espacios.editar', $espacio) }}">Editar</a>
                                <form class="inline-form" method="POST" action="{{ route('admin.espacios.eliminar', $espacio) }}" onsubmit="return confirm('¿Dar de baja este espacio?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button-small" type="submit">Dar de baja</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-cell">No hay espacios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
