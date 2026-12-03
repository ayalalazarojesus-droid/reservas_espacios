@extends('layouts.hito')

@section('titulo', 'Registrar Espacio')
@section('encabezado', 'Nuevo espacio')

@section('contenido')
    <section class="page-heading">
        <h1>Registrar nuevo espacio</h1>
        <p>Completa los datos para guardar el espacio en la base de datos.</p>
    </section>

    <section class="form-panel">
        <form method="POST" action="{{ route('admin.espacios.guardar') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="nombre">Nombre del espacio</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" placeholder="Ej. Sala de Reuniones B">
                    @error('nombre')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="tipo">Tipo</label>
                    <select id="tipo" name="tipo">
                        <option value="">Seleccione un tipo</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo }}" @selected(old('tipo') === $tipo)>{{ $tipo }}</option>
                        @endforeach
                    </select>
                    @error('tipo')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="capacidad">Capacidad</label>
                    <input id="capacidad" name="capacidad" type="number" min="1" value="{{ old('capacidad') }}" placeholder="Ej. 15">
                    @error('capacidad')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="ubicacion">Ubicación</label>
                    <input id="ubicacion" name="ubicacion" type="text" value="{{ old('ubicacion') }}" placeholder="Ej. Edificio A, Piso 2">
                    @error('ubicacion')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="tarifa">Tarifa por hora</label>
                    <input id="tarifa" name="tarifa" type="number" min="0" step="0.01" value="{{ old('tarifa') }}" placeholder="Ej. 25.00">
                    @error('tarifa')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado">
                        <option value="">Seleccione un estado</option>
                        <option value="Disponible" @selected(old('estado', 'Disponible') === 'Disponible')>Disponible</option>
                        <option value="Reservado" @selected(old('estado') === 'Reservado')>Reservado</option>
                        <option value="Mantenimiento" @selected(old('estado') === 'Mantenimiento')>Mantenimiento</option>
                    </select>
                    @error('estado')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="hora_apertura">Hora de apertura</label>
                    <input id="hora_apertura" name="hora_apertura" type="time" value="{{ old('hora_apertura', '08:00') }}">
                    @error('hora_apertura')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="hora_cierre">Hora de cierre</label>
                    <input id="hora_cierre" name="hora_cierre" type="time" value="{{ old('hora_cierre', '20:00') }}">
                    @error('hora_cierre')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="button-secondary" href="{{ route('admin.espacios') }}">Cancelar</a>
                <button class="button" type="submit">Guardar espacio</button>
            </div>
        </form>
    </section>
@endsection
