<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioPruebaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@test.com']);
        $admin->name = 'Administrador';
        $admin->password = Hash::make('12345678');
        $admin->tipo = 'admin';
        $admin->save();

        $cliente = User::firstOrNew(['email' => 'cliente@test.com']);
        $cliente->name = 'Cliente';
        $cliente->password = Hash::make('12345678');
        $cliente->tipo = 'cliente';
        $cliente->save();
    }
}
