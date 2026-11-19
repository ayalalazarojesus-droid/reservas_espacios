@extends('layouts.hito')

@section('titulo', 'Registrar Reserva')
@section('encabezado', 'Reservar')

@section('contenido')
    <section class="page-heading">
        <h1>Registrar reserva</h1>
        <p>Completa el formulario. La información se validará y se guardará en la base de datos.</p>
    </section>

    <section class="form-panel">
        <form method="POST" action="{{ route('cliente.reservar.guardar') }}">
            @csrf

            <div class="form-grid">
                <div class="form-group full">
                    <label for="espacio">Espacio</label>
                    <select id="espacio" name="espacio">
                        <option value="">Seleccione un espacio</option>
                        @foreach($espacios as $espacio)
                            <option value="{{ $espacio->id }}" @selected((string) old('espacio', $espacioSeleccionado) === (string) $espacio->id)>
                                {{ $espacio->nombre }} - capacidad {{ $espacio->capacidad }}
                            </option>
                        @endforeach
                    </select>
                    @error('espacio')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha</label>
                    <input id="fecha" name="fecha" type="date" min="{{ now()->toDateString() }}" value="{{ old('fecha') }}">
                    @error('fecha')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="personas">Número de personas</label>
                    <input id="personas" name="personas" type="number" min="1" value="{{ old('personas') }}" placeholder="Ej. 4">
                    @error('personas')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="hora_inicio">Hora de inicio</label>
                    <input id="hora_inicio" name="hora_inicio" type="time" value="{{ old('hora_inicio') }}">
                    @error('hora_inicio')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="hora_fin">Hora de fin</label>
                    <input id="hora_fin" name="hora_fin" type="time" value="{{ old('hora_fin') }}">
                    @error('hora_fin')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group full">
                    <label for="observacion">Observación</label>
                    <textarea id="observacion" name="observacion" placeholder="Información adicional de la reserva (opcional)">{{ old('observacion') }}</textarea>
                    @error('observacion')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="button-secondary" href="{{ route('cliente.espacios') }}">Cancelar</a>
                <button class="button" type="submit">Guardar reserva</button>
            </div>
        </form>
    </section>
@endsection
