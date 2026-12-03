<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        // Esto sirve para mostrar el resumen general del administrador.
        $resumen = [
            'espacios' => Espacio::count(),
            'reservas' => Reserva::count(),
            'confirmadas' => Reserva::where('estado', 'Confirmada')->count(),
            'pendientes' => Reserva::where('estado', 'Pendiente')->count(),
        ];

        $reservasRecientes = Reserva::with(['user', 'espacio'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('resumen', 'reservasRecientes'));
    }

    public function espacios(): View
    {
        // Esto sirve para mostrar los espacios guardados en la base de datos.
        $espacios = Espacio::orderBy('nombre')->get();

        return view('admin.espacios', compact('espacios'));
    }

    public function crearEspacio(): View
    {
        // Esto sirve para mostrar el formulario de un nuevo espacio.
        $tipos = [
            'Sala de estudio',
            'Sala de reuniones',
            'Laboratorio',
            'Coworking',
            'Aula',
        ];

        return view('admin.crear-espacio', compact('tipos'));
    }

    public function guardarEspacio(Request $request): RedirectResponse
    {
        // Esto sirve para guardar un nuevo espacio.
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'tipo' => ['required', 'string', 'max:60'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:200'],
            'ubicacion' => ['required', 'string', 'max:100'],
            'tarifa' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:Disponible,Reservado,Mantenimiento'],
            'hora_apertura' => ['required', 'date_format:H:i'],
            'hora_cierre' => ['required', 'date_format:H:i', 'after:hora_apertura'],
        ]);

        Espacio::create($datos);

        return redirect()
            ->route('admin.espacios')
            ->with('mensaje', 'El espacio fue registrado correctamente.');
    }

    public function editarDisponibilidad(Espacio $espacio): View
    {
        // Esto sirve para mostrar la disponibilidad de un espacio.
        return view('admin.disponibilidad', compact('espacio'));
    }

    public function actualizarDisponibilidad(Request $request, Espacio $espacio): RedirectResponse
    {
        // Esto sirve para actualizar el horario y el estado del espacio.
        $datos = $request->validate([
            'estado' => ['required', 'in:Disponible,Reservado,Mantenimiento'],
            'hora_apertura' => ['required', 'date_format:H:i'],
            'hora_cierre' => ['required', 'date_format:H:i', 'after:hora_apertura'],
        ]);

        $espacio->update($datos);

        return redirect()
            ->route('admin.espacios')
            ->with('mensaje', 'La disponibilidad del espacio fue actualizada.');
    }

    public function reservas(): View
    {
        // Esto sirve para mostrar las reservas registradas por los clientes.
        $reservas = Reserva::with(['user', 'espacio'])
            ->orderByDesc('fecha')
            ->orderByDesc('hora_inicio')
            ->get();

        return view('admin.reservas', compact('reservas'));
    }

    public function actualizarReserva(Request $request, Reserva $reserva): RedirectResponse
    {
        // Esto sirve para cambiar el estado de una reserva.
        $datos = $request->validate([
            'estado' => ['required', 'in:Pendiente,Confirmada,Rechazada'],
        ]);

        $reserva->update($datos);

        return redirect()
            ->route('admin.reservas')
            ->with('mensaje', 'El estado de la reserva fue actualizado.');
    }
}
