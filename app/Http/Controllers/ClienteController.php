<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function dashboard(): View
    {
        // Esto sirve para mostrar el resumen principal del cliente.
        $userId = auth()->id();

        $resumen = [
            'espacios' => Espacio::where('estado', 'Disponible')->count(),
            'reservas' => Reserva::where('user_id', $userId)->count(),
            'confirmadas' => Reserva::where('user_id', $userId)->where('estado', 'Confirmada')->count(),
            'pendientes' => Reserva::where('user_id', $userId)->where('estado', 'Pendiente')->count(),
        ];

        $reservasRecientes = Reserva::with(['espacio', 'pago'])
            ->where('user_id', $userId)
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->take(4)
            ->get();

        return view('cliente.dashboard', compact('resumen', 'reservasRecientes'));
    }

    public function espacios(Request $request): View
    {
        // Esto sirve para buscar y filtrar los espacios disponibles.
        $request->validate([
            'tipo' => ['nullable', 'string', 'max:60'],
            'ubicacion' => ['nullable', 'string', 'max:100'],
            'capacidad' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);
        $consulta = Espacio::query();

        if ($request->filled('tipo')) {
            $consulta->where('tipo', $request->string('tipo')->toString());
        }

        if ($request->filled('ubicacion')) {
            $consulta->where('ubicacion', 'like', '%'.$request->string('ubicacion')->toString().'%');
        }

        if ($request->filled('capacidad')) {
            $consulta->where('capacidad', '>=', (int) $request->input('capacidad'));
        }

        $espacios = $consulta->orderBy('nombre')->get();
        $tipos = Espacio::query()->select('tipo')->distinct()->orderBy('tipo')->pluck('tipo');

        return view('cliente.espacios', compact('espacios', 'tipos'));
    }

    public function reservar(Request $request): View
    {
        // Esto sirve para mostrar el formulario de una nueva reserva.
        $espacios = Espacio::where('estado', 'Disponible')
            ->orderBy('nombre')
            ->get();

        $request->validate([
            'espacio' => ['nullable', 'integer'],
            'fecha' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);
        $espacioSeleccionado = $request->integer('espacio');
        $fecha = $request->input('fecha', now()->toDateString());
        $ocupadas = Reserva::where('espacio_id', $espacioSeleccionado)
            ->whereDate('fecha', $fecha)->whereIn('estado', Reserva::ACTIVAS)
            ->orderBy('hora_inicio')->get(['hora_inicio', 'hora_fin']);

        return view('cliente.reservar', compact('espacios', 'espacioSeleccionado', 'fecha', 'ocupadas'));
    }

    public function guardarReserva(Request $request): RedirectResponse
    {
        // Esto sirve para guardar la reserva del cliente.
        $datos = $request->validate([
            'espacio' => ['required', 'integer', 'exists:espacios,id'],
            'fecha' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'personas' => ['required', 'integer', 'min:1'],
            'observacion' => ['nullable', 'string', 'max:250'],
        ]);

        DB::transaction(function () use ($datos) {
            $espacio = Espacio::withTrashed()->whereKey($datos['espacio'])->firstOrFail();
            $reserva = new Reserva([
                'fecha' => $datos['fecha'],
                'hora_inicio' => $datos['hora_inicio'],
                'hora_fin' => $datos['hora_fin'],
                'personas' => $datos['personas'],
                'observacion' => $datos['observacion'] ?? null,
                'espacio_id' => $espacio->id,
                'user_id' => auth()->id(),
                'estado' => 'Pendiente',
                'tarifa_hora' => $espacio->tarifa,
            ]);
            $reserva->validarHorario($espacio);
            $reserva->save();
        });

        return redirect()
            ->route('cliente.reservas')
            ->with('mensaje', 'La reserva fue registrada correctamente.');
    }

    public function cancelar(Reserva $reserva): RedirectResponse
    {
        abort_unless($reserva->user_id === auth()->id(), 403);
        DB::transaction(function () use ($reserva) {
            $reserva->refresh();
            if (! $reserva->esCancelable()) {
                throw ValidationException::withMessages(['estado' => 'Solo puedes cancelar reservas activas que aún no hayan comenzado.']);
            }
            $reserva->update(['estado' => 'Cancelada']);
            $reserva->pago()->update(['estado' => 'Anulado']);
        });

        return to_route('cliente.reservas')->with('mensaje', 'Reserva cancelada. El horario quedó libre.');
    }

    public function pagar(Reserva $reserva): RedirectResponse
    {
        abort_unless($reserva->user_id === auth()->id(), 403);
        DB::transaction(function () use ($reserva) {
            $reserva->refresh();
            if ($reserva->estado !== 'Pendiente' || $reserva->pago()->exists()) {
                throw ValidationException::withMessages(['pago' => 'Solo puedes pagar una reserva pendiente una vez.']);
            }
            $reserva->validarHorario($reserva->espacio);
            $reserva->pago()->create(['importe_centimos' => $reserva->importeCentimos(), 'estado' => 'Procesado']);
            $reserva->update(['estado' => 'Confirmada']);
        });

        return to_route('cliente.reservas')->with('mensaje', 'Pago simulado registrado y reserva confirmada.');
    }

    public function reservas(): View
    {
        // Esto sirve para mostrar las reservas del cliente.
        $reservas = Reserva::with(['espacio', 'pago'])
            ->where('user_id', auth()->id())
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->get();

        return view('cliente.reservas', compact('reservas'));
    }
}
