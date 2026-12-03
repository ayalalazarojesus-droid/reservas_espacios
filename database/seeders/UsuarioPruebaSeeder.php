<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioPruebaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Administrador', 'cliente' => 'Cliente'] as $tipo => $nombre) {
            $usuario = User::firstOrNew(['email' => $tipo.'@test.com']);
            if ($usuario->exists) {
                continue;
            }
            $usuario->name = $nombre;
            $usuario->password = Hash::make('12345678');
            $usuario->tipo = $tipo;
            $usuario->save();
        }
    }
}
