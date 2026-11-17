<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $resumen = [
            'espacios' => 5,
            'reservas' => 8,
            'confirmadas' => 5,
            'pendientes' => 3,
        ];

        return view('admin.dashboard', compact('resumen'));
    }

    public function espacios(): View
    {
        $espacios = [
            ['id' => 1, 'nombre' => 'Sala de Reuniones A', 'tipo' => 'Sala de reuniones', 'capacidad' => 10, 'estado' => 'Disponible'],
            ['id' => 2, 'nombre' => 'Laboratorio 1', 'tipo' => 'Laboratorio', 'capacidad' => 20, 'estado' => 'Reservado'],
            ['id' => 3, 'nombre' => 'Sala de Cómputo', 'tipo' => 'Cómputo', 'capacidad' => 15, 'estado' => 'Disponible'],
            ['id' => 4, 'nombre' => 'Aula Multimedia', 'tipo' => 'Aula', 'capacidad' => 30, 'estado' => 'Mantenimiento'],
            ['id' => 5, 'nombre' => 'Coworking', 'tipo' => 'Trabajo colaborativo', 'capacidad' => 12, 'estado' => 'Disponible'],
        ];

        return view('admin.espacios', compact('espacios'));
    }

    public function crearEspacio(): View
    {
        $tipos = [
            'Sala de reuniones',
            'Laboratorio',
            'Cómputo',
            'Aula',
            'Trabajo colaborativo',
        ];

        return view('admin.crear-espacio', compact('tipos'));
    }

    public function guardarEspacio(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'tipo' => ['required', 'string'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:200'],
            'ubicacion' => ['required', 'string', 'max:100'],
            'tarifa' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:Disponible,Reservado,Mantenimiento'],
            'descripcion' => ['nullable', 'string', 'max:300'],
        ]);

        return redirect()
            ->route('admin.espacios.crear')
            ->with('mensaje', 'Los datos del espacio fueron validados correctamente.');
    }

    public function reservas(): View
    {
        $reservas = [
            [
                'id' => 1,
                'cliente' => 'Carlos Mendoza',
                'espacio' => 'Sala de Reuniones A',
                'fecha' => '14/11/2026',
                'horario' => '09:00 - 11:00',
                'estado' => 'Confirmada',
            ],
            [
                'id' => 2,
                'cliente' => 'Ana Torres',
                'espacio' => 'Coworking',
                'fecha' => '14/11/2026',
                'horario' => '14:00 - 16:00',
                'estado' => 'Pendiente',
            ],
            [
                'id' => 3,
                'cliente' => 'Luis Rojas',
                'espacio' => 'Sala de Cómputo',
                'fecha' => '15/11/2026',
                'horario' => '10:00 - 12:00',
                'estado' => 'Confirmada',
            ],
            [
                'id' => 4,
                'cliente' => 'María Vega',
                'espacio' => 'Laboratorio 1',
                'fecha' => '16/11/2026',
                'horario' => '08:00 - 10:00',
                'estado' => 'Pendiente',
            ],
        ];

        return view('admin.reservas', compact('reservas'));
    }
}
