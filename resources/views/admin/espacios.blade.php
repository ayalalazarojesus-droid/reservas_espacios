@extends('layouts.hito')

@section('titulo', 'Espacios - Administrador')
@section('encabezado', 'Espacios')

@section('contenido')
    <section class="page-heading">
        <h1>Espacios registrados</h1>
        <p>Listado de ejemplo enviado desde el controlador sin consultas a base de datos.</p>
    </section>

    <section class="panel">
        <div class="panel-header">
            <h2>Listado de espacios</h2>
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
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($espacios as $espacio)
                        <tr>
                            <td>{{ $espacio['id'] }}</td>
                            <td>{{ $espacio['nombre'] }}</td>
                            <td>{{ $espacio['tipo'] }}</td>
                            <td>{{ $espacio['capacidad'] }} personas</td>
                            <td>
                                @php
                                    $claseEstado = match($espacio['estado']) {
                                        'Disponible' => 'available',
                                        'Reservado' => 'reserved',
                                        default => 'maintenance',
                                    };
                                @endphp
                                <span class="badge {{ $claseEstado }}">{{ $espacio['estado'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
