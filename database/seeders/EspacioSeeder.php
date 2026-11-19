<?php

namespace Database\Seeders;

use App\Models\Espacio;
use Illuminate\Database\Seeder;

class EspacioSeeder extends Seeder
{
    public function run(): void
    {
        $espacios = [
            ['nombre' => 'Sala de Estudio 1', 'tipo' => 'Sala de estudio', 'capacidad' => 6, 'ubicacion' => 'Edificio A, Piso 2', 'tarifa' => 18.00, 'estado' => 'Disponible'],
            ['nombre' => 'Laboratorio de Cómputo', 'tipo' => 'Laboratorio', 'capacidad' => 24, 'ubicacion' => 'Edificio B, Piso 1', 'tarifa' => 35.00, 'estado' => 'Disponible'],
            ['nombre' => 'Sala de Reuniones', 'tipo' => 'Sala de reuniones', 'capacidad' => 10, 'ubicacion' => 'Edificio A, Piso 3', 'tarifa' => 25.00, 'estado' => 'Reservado'],
            ['nombre' => 'Espacio de Coworking', 'tipo' => 'Coworking', 'capacidad' => 16, 'ubicacion' => 'Edificio C, Piso 2', 'tarifa' => 20.00, 'estado' => 'Disponible'],
            ['nombre' => 'Aula Multimedia', 'tipo' => 'Aula', 'capacidad' => 30, 'ubicacion' => 'Edificio B, Piso 3', 'tarifa' => 28.00, 'estado' => 'Mantenimiento'],
        ];

        foreach ($espacios as $espacio) {
            Espacio::updateOrCreate(
                ['nombre' => $espacio['nombre']],
                $espacio
            );
        }
    }
}
