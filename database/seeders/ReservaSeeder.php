<?php

namespace Database\Seeders;

use App\Models\Espacio;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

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

        $confirmada = Reserva::firstOrCreate(
            [
                'user_id' => $cliente->id,
                'espacio_id' => $sala->id,
                'fecha' => Carbon::today()->addDays(2)->toDateTimeString(),
                'hora_inicio' => '09:00',
            ],
            [
                'tarifa_hora' => $sala->tarifa,
                'hora_fin' => '11:00',
                'personas' => 4,
                'observacion' => 'Trabajo grupal',
                'estado' => 'Confirmada',
            ]
        );

        if ($confirmada->estado === 'Confirmada') {
            $confirmada->pago()->firstOrCreate([], ['importe_centimos' => $confirmada->importeCentimos(), 'estado' => 'Procesado']);
        }

        Reserva::firstOrCreate(
            [
                'user_id' => $cliente->id,
                'espacio_id' => $coworking->id,
                'fecha' => Carbon::today()->addDays(4)->toDateTimeString(),
                'hora_inicio' => '14:00',
            ],
            [
                'tarifa_hora' => $coworking->tarifa,
                'hora_fin' => '16:00',
                'personas' => 3,
                'observacion' => null,
                'estado' => 'Pendiente',
            ]
        );
    }
}
