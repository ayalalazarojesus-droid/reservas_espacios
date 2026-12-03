<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $reservasRecientes = Reserva::with('espacio')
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

        $espacioSeleccionado = $request->query('espacio');

        return view('cliente.reservar', compact('espacios', 'espacioSeleccionado'));
    }

    public function guardarReserva(Request $request): RedirectResponse
    {
        // Esto sirve para guardar la reserva del cliente.
        $datos = $request->validate([
            'espacio' => ['required', 'integer', 'exists:espacios,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'personas' => ['required', 'integer', 'min:1'],
            'observacion' => ['nullable', 'string', 'max:250'],
        ]);

        $espacio = Espacio::query()
            ->whereKey((int) $datos['espacio'])
            ->firstOrFail();

        if ($espacio->estado !== 'Disponible') {
            throw ValidationException::withMessages([
                'espacio' => 'El espacio seleccionado no se encuentra disponible.',
            ]);
        }

        if ($datos['personas'] > $espacio->capacidad) {
            throw ValidationException::withMessages([
                'personas' => "La capacidad máxima de este espacio es de {$espacio->capacidad} personas.",
            ]);
        }

        $horaApertura = substr((string) $espacio->hora_apertura, 0, 5);
        $horaCierre = substr((string) $espacio->hora_cierre, 0, 5);

        if ($datos['hora_inicio'] < $horaApertura || $datos['hora_fin'] > $horaCierre) {
            throw ValidationException::withMessages([
                'hora_inicio' => "El horario disponible para este espacio es de {$horaApertura} a {$horaCierre}.",
            ]);
        }

        Reserva::create([
            'user_id' => auth()->id(),
            'espacio_id' => $espacio->id,
            'fecha' => $datos['fecha'],
            'hora_inicio' => $datos['hora_inicio'],
            'hora_fin' => $datos['hora_fin'],
            'personas' => $datos['personas'],
            'observacion' => $datos['observacion'] ?? null,
            'estado' => 'Pendiente',
        ]);

        return redirect()
            ->route('cliente.reservas')
            ->with('mensaje', 'La reserva fue registrada correctamente.');
    }

    public function reservas(): View
    {
        // Esto sirve para mostrar las reservas del cliente.
        $reservas = Reserva::with('espacio')
            ->where('user_id', auth()->id())
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->get();

        return view('cliente.reservas', compact('reservas'));
    }
}
