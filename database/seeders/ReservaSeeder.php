<?php

namespace Database\Seeders;

use App\Models\Espacio;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = User::where('email', 'cliente@test.com')->first();
        $sala = Espacio::where('nombre', 'Sala de Estudio 1')->first();
        $coworking = Espacio::where('nombre', 'Espacio de Coworking')->first();

        if (! $cliente || ! $sala || ! $coworking) {
            return;
        }

        DB::transaction(function () use ($cliente, $sala, $coworking) {
            // Las muestras se cargan una sola vez y respetan la agenda existente.
            if ($cliente->reservas()->exists()) {
                return;
            }
            foreach ([
                [$sala, 2, '09:00', '11:00', 4, 'Confirmada'],
                [$coworking, 4, '14:00', '16:00', 3, 'Pendiente'],
            ] as [$espacio, $dias, $inicio, $fin, $personas, $estado]) {
                $reserva = new Reserva([
                    'user_id' => $cliente->id,
                    'espacio_id' => $espacio->id,
                    'fecha' => Carbon::today()->addDays($dias),
                    'hora_inicio' => $inicio,
                    'hora_fin' => $fin,
                    'tarifa_hora' => $espacio->tarifa,
                    'personas' => $personas,
                    'estado' => $estado,
                ]);
                try {
                    $reserva->validarHorario($espacio);
                } catch (ValidationException) {
                    continue;
                }
                $reserva->save();
                if ($estado === 'Confirmada') {
                    $reserva->pago()->create(['importe_centimos' => $reserva->importeCentimos(), 'estado' => 'Procesado']);
                }
            }
        });
    }
}
