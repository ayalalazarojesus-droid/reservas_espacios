<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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

        $reservasRecientes = Reserva::with(['user', 'espacio', 'pago'])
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
        return view('admin.crear-espacio', ['tipos' => Espacio::TIPOS, 'espacio' => new Espacio]);
    }

    public function editarEspacio(Espacio $espacio): View
    {
        return view('admin.crear-espacio', ['tipos' => Espacio::TIPOS, 'espacio' => $espacio]);
    }

    /** @return array<string, mixed> */
    private function datosEspacio(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'tipo' => ['required', Rule::in(Espacio::TIPOS)],
            'capacidad' => ['required', 'integer', 'min:1', 'max:200'],
            'ubicacion' => ['required', 'string', 'max:100'],
            'tarifa' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
            ...$this->reglasDisponibilidad(),
        ]);
    }

    /** @return array<string, list<string>> */
    private function reglasDisponibilidad(): array
    {
        return [
            'estado' => ['required', 'in:Disponible,Reservado,Mantenimiento'],
            'hora_apertura' => ['required', 'date_format:H:i'],
            'hora_cierre' => ['required', 'date_format:H:i', 'after:hora_apertura'],
        ];
    }

    public function guardarEspacio(Request $request): RedirectResponse
    {
        Espacio::create($this->datosEspacio($request));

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
        return $this->guardarCambios($espacio, $request->validate($this->reglasDisponibilidad()));
    }

    public function actualizarEspacio(Request $request, Espacio $espacio): RedirectResponse
    {
        return $this->guardarCambios($espacio, $this->datosEspacio($request));
    }

    /** @param array<string, mixed> $datos */
    private function guardarCambios(Espacio $espacio, array $datos): RedirectResponse
    {
        DB::transaction(function () use ($espacio, $datos) {
            $actual = Espacio::findOrFail($espacio->id);
            $actual->fill($datos);
            $activas = $actual->reservas()->whereIn('estado', Reserva::ACTIVAS)
                ->whereRaw('datetime(date(fecha) || \' \' || hora_fin) > ?', [now()->toDateTimeString()]);
            if ($actual->estado === 'Disponible') {
                $activas->where(function ($consulta) use ($actual) {
                    $consulta->where('personas', '>', $actual->capacidad)
                        ->orWhereRaw('time(hora_inicio) < time(?)', [$actual->hora_apertura])
                        ->orWhereRaw('time(hora_fin) > time(?)', [$actual->hora_cierre]);
                });
            }
            if ($activas->exists()) {
                throw ValidationException::withMessages(['estado' => 'El cambio afectaría una reserva activa. Revisa las reservas antes de continuar.']);
            }
            $actual->save();
        });

        return to_route('admin.espacios')->with('mensaje', 'El espacio fue actualizado.');
    }

    public function eliminarEspacio(Espacio $espacio): RedirectResponse
    {
        DB::transaction(function () use ($espacio) {
            if ($espacio->reservas()->whereIn('estado', Reserva::ACTIVAS)
                ->whereRaw("datetime(date(fecha) || ' ' || hora_fin) > ?", [now()->toDateTimeString()])->exists()) {
                throw ValidationException::withMessages(['estado' => 'Resuelve las reservas activas antes de dar de baja el espacio.']);
            }
            $espacio->delete();
        });

        return to_route('admin.espacios')->with('mensaje', 'Espacio dado de baja. Su historial se conserva.');
    }

    public function reservas(): View
    {
        // Esto sirve para mostrar las reservas registradas por los clientes.
        $reservas = Reserva::with(['user', 'espacio', 'pago'])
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

        DB::transaction(function () use ($reserva, $datos) {
            $reserva->refresh();
            if ($reserva->estado === 'Cancelada' || ! $reserva->esFutura() || $reserva->pago()->exists()) {
                throw ValidationException::withMessages(['estado' => 'Esta reserva ya no admite cambios administrativos.']);
            }
            if (in_array($datos['estado'], Reserva::ACTIVAS, true)) {
                $reserva->validarHorario($reserva->espacio);
            }
            $reserva->update($datos);
        });

        return redirect()
            ->route('admin.reservas')
            ->with('mensaje', 'El estado de la reserva fue actualizado.');
    }
}
