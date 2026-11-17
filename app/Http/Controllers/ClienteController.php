<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function dashboard(): View
    {
        $resumen = [
            'reservas' => 2,
            'confirmadas' => 1,
            'pendientes' => 1,
        ];

        return view('cliente.dashboard', compact('resumen'));
    }

    public function espacios(): View
    {
        $espacios = [
            [
                'id' => 1,
                'nombre' => 'Sala de Reuniones A',
                'tipo' => 'Sala de reuniones',
                'capacidad' => 10,
                'ubicacion' => 'Piso 1',
                'tarifa' => 'S/ 25.00',
                'estado' => 'Disponible',
            ],
            [
                'id' => 2,
                'nombre' => 'Laboratorio 1',
                'tipo' => 'Laboratorio',
                'capacidad' => 20,
                'ubicacion' => 'Piso 2',
                'tarifa' => 'S/ 35.00',
                'estado' => 'Reservado',
            ],
            [
                'id' => 3,
                'nombre' => 'Sala de Cómputo',
                'tipo' => 'Cómputo',
                'capacidad' => 15,
                'ubicacion' => 'Piso 2',
                'tarifa' => 'S/ 30.00',
                'estado' => 'Disponible',
            ],
            [
                'id' => 5,
                'nombre' => 'Coworking',
                'tipo' => 'Trabajo colaborativo',
                'capacidad' => 12,
                'ubicacion' => 'Piso 1',
                'tarifa' => 'S/ 20.00',
                'estado' => 'Disponible',
            ],
        ];

        return view('cliente.espacios', compact('espacios'));
    }

    public function reservar(Request $request): View
    {
        $espacios = [
            ['id' => 1, 'nombre' => 'Sala de Reuniones A'],
            ['id' => 3, 'nombre' => 'Sala de Cómputo'],
            ['id' => 5, 'nombre' => 'Coworking'],
        ];

        $espacioSeleccionado = $request->query('espacio');

        return view(
            'cliente.reservar',
            compact('espacios', 'espacioSeleccionado')
        );
    }

    public function guardarReserva(Request $request): RedirectResponse
    {
        $request->validate([
            'espacio' => ['required', 'in:1,3,5'],
            'fecha' => ['required', 'date'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'personas' => ['required', 'integer', 'min:1', 'max:30'],
            'observacion' => ['nullable', 'string', 'max:250'],
        ]);

        return redirect()
            ->route('cliente.reservar')
            ->with('mensaje', 'La solicitud de reserva fue validada correctamente.');
    }

    public function reservas(): View
    {
        $reservas = [
            [
                'id' => 1,
                'espacio' => 'Sala de Cómputo',
                'fecha' => '15/11/2026',
                'horario' => '09:00 - 11:00',
                'estado' => 'Confirmada',
            ],
            [
                'id' => 2,
                'espacio' => 'Coworking',
                'fecha' => '18/11/2026',
                'horario' => '14:00 - 16:00',
                'estado' => 'Pendiente',
            ],
        ];

        return view('cliente.reservas', compact('reservas'));
    }
}
