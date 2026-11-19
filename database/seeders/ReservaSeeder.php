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

        Reserva::updateOrCreate(
            [
                'user_id' => $cliente->id,
                'espacio_id' => $sala->id,
                'fecha' => Carbon::today()->addDays(2)->toDateString(),
                'hora_inicio' => '09:00',
            ],
            [
                'hora_fin' => '11:00',
                'personas' => 4,
                'observacion' => 'Trabajo grupal',
                'estado' => 'Confirmada',
            ]
        );

        Reserva::updateOrCreate(
            [
                'user_id' => $cliente->id,
                'espacio_id' => $coworking->id,
                'fecha' => Carbon::today()->addDays(4)->toDateString(),
                'hora_inicio' => '14:00',
            ],
            [
                'hora_fin' => '16:00',
                'personas' => 3,
                'observacion' => null,
                'estado' => 'Pendiente',
            ]
        );
    }
}
