<?php

use App\Models\Espacio;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Carbon;

test('cliente puede consultar espacios guardados en la base de datos', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $espacio = Espacio::create([
        'nombre' => 'Sala de Prueba',
        'tipo' => 'Sala de estudio',
        'capacidad' => 8,
        'ubicacion' => 'Piso 1',
        'tarifa' => 15,
        'estado' => 'Disponible',
    ]);

    $this->actingAs($cliente)
        ->get(route('cliente.espacios'))
        ->assertOk()
        ->assertSee($espacio->nombre);
});

test('cliente puede registrar una reserva real', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $espacio = Espacio::create([
        'nombre' => 'Coworking de Prueba',
        'tipo' => 'Coworking',
        'capacidad' => 10,
        'ubicacion' => 'Piso 2',
        'tarifa' => 20,
        'estado' => 'Disponible',
    ]);

    $fecha = Carbon::today()->addDay()->toDateString();

    $this->actingAs($cliente)
        ->post(route('cliente.reservar.guardar'), [
            'espacio' => $espacio->id,
            'fecha' => $fecha,
            'hora_inicio' => '10:00',
            'hora_fin' => '12:00',
            'personas' => 4,
            'observacion' => 'Reunión de estudio',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('cliente.reservas'));

    $reserva = Reserva::query()
        ->where('user_id', $cliente->id)
        ->where('espacio_id', $espacio->id)
        ->first();

    expect($reserva)->not->toBeNull();
    expect($reserva->fecha->toDateString())->toBe($fecha);
    expect($reserva->personas)->toBe(4);
    expect($reserva->estado)->toBe('Pendiente');
});

test('formulario de reserva valida campos obligatorios', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $this->actingAs($cliente)
        ->post(route('cliente.reservar.guardar'), [])
        ->assertSessionHasErrors([
            'espacio',
            'fecha',
            'hora_inicio',
            'hora_fin',
            'personas',
        ]);
});

test('cliente no puede reservar para mas personas que la capacidad', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $espacio = Espacio::create([
        'nombre' => 'Sala Pequeña',
        'tipo' => 'Sala de estudio',
        'capacidad' => 4,
        'ubicacion' => 'Piso 1',
        'tarifa' => 10,
        'estado' => 'Disponible',
    ]);

    $this->actingAs($cliente)
        ->post(route('cliente.reservar.guardar'), [
            'espacio' => $espacio->id,
            'fecha' => Carbon::today()->addDay()->toDateString(),
            'hora_inicio' => '09:00',
            'hora_fin' => '10:00',
            'personas' => 6,
        ])
        ->assertSessionHasErrors('personas');

    expect(Reserva::count())->toBe(0);
});

test('cliente solo visualiza sus propias reservas', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);
    $otroCliente = User::factory()->create(['tipo' => 'cliente']);

    $espacio = Espacio::create([
        'nombre' => 'Sala Compartida',
        'tipo' => 'Sala',
        'capacidad' => 10,
        'ubicacion' => 'Piso 1',
        'tarifa' => 15,
        'estado' => 'Disponible',
    ]);

    Reserva::create([
        'user_id' => $otroCliente->id,
        'espacio_id' => $espacio->id,
        'fecha' => Carbon::today()->addDays(2)->toDateString(),
        'hora_inicio' => '08:00',
        'hora_fin' => '09:00',
        'personas' => 2,
        'estado' => 'Pendiente',
    ]);

    $this->actingAs($cliente)
        ->get(route('cliente.reservas'))
        ->assertOk()
        ->assertDontSee('R-0001');
});
