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
        $userId = auth()->id();

        $resumen = [
            'espacios' => Espacio::where('estado', 'Disponible')->count(),
            'reservas' => Reserva::where('user_id', $userId)->count(),
            'confirmadas' => Reserva::where('user_id', $userId)
                ->where('estado', 'Confirmada')
                ->count(),
            'pendientes' => Reserva::where('user_id', $userId)
                ->where('estado', 'Pendiente')
                ->count(),
        ];

        $reservasRecientes = Reserva::with('espacio')
            ->where('user_id', $userId)
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->take(4)
            ->get();

        return view('cliente.dashboard', compact('resumen', 'reservasRecientes'));
    }

    public function espacios(): View
    {
        $espacios = Espacio::orderBy('nombre')->get();

        return view('cliente.espacios', compact('espacios'));
    }

    public function reservar(Request $request): View
    {
        $espacios = Espacio::where('estado', 'Disponible')
            ->orderBy('nombre')
            ->get();

        $espacioSeleccionado = $request->query('espacio');

        return view('cliente.reservar', compact('espacios', 'espacioSeleccionado'));
    }

    public function guardarReserva(Request $request): RedirectResponse
    {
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
        $reservas = Reserva::with('espacio')
            ->where('user_id', auth()->id())
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->get();

        return view('cliente.reservas', compact('reservas'));
    }
}
