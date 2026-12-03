@extends('layouts.hito')

@section('titulo', 'Disponibilidad del Espacio')
@section('encabezado', 'Disponibilidad')

@section('contenido')
    <section class="page-heading">
        <h1>Disponibilidad de {{ $espacio->nombre }}</h1>
        <p>Actualiza el estado y el horario en el que este espacio puede ser reservado.</p>
    </section>

    <section class="form-panel">
        <form method="POST" action="{{ route('admin.espacios.disponibilidad.actualizar', $espacio) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group full">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado">
                        <option value="Disponible" @selected(old('estado', $espacio->estado) === 'Disponible')>Disponible</option>
                        <option value="Reservado" @selected(old('estado', $espacio->estado) === 'Reservado')>Reservado</option>
                        <option value="Mantenimiento" @selected(old('estado', $espacio->estado) === 'Mantenimiento')>Mantenimiento</option>
                    </select>
                    @error('estado')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="hora_apertura">Hora de apertura</label>
                    <input id="hora_apertura" name="hora_apertura" type="time" value="{{ old('hora_apertura', substr($espacio->hora_apertura, 0, 5)) }}">
                    @error('hora_apertura')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="hora_cierre">Hora de cierre</label>
                    <input id="hora_cierre" name="hora_cierre" type="time" value="{{ old('hora_cierre', substr($espacio->hora_cierre, 0, 5)) }}">
                    @error('hora_cierre')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="button-secondary" href="{{ route('admin.espacios') }}">Cancelar</a>
                <button class="button" type="submit">Guardar cambios</button>
            </div>
        </form>
    </section>
@endsection
