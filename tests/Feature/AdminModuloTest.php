<?php

use App\Models\Espacio;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Carbon;

function crearEspacioParaAdmin(array $datos = []): Espacio
{
    return Espacio::create(array_merge([
        'nombre' => 'Sala Administrativa',
        'tipo' => 'Sala de reuniones',
        'capacidad' => 10,
        'ubicacion' => 'Edificio A, Piso 1',
        'tarifa' => 25,
        'estado' => 'Disponible',
        'hora_apertura' => '08:00',
        'hora_cierre' => '20:00',
    ], $datos));
}

test('administrador puede consultar espacios guardados en la base de datos', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $espacio = crearEspacioParaAdmin();

    $this->actingAs($admin)
        ->get(route('admin.espacios'))
        ->assertOk()
        ->assertSee($espacio->nombre)
        ->assertSee('08:00 - 20:00');
});

test('administrador puede registrar un espacio real', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $this->actingAs($admin)
        ->post(route('admin.espacios.guardar'), [
            'nombre' => 'Sala Nueva',
            'tipo' => 'Sala de estudio',
            'capacidad' => 8,
            'ubicacion' => 'Edificio D, Piso 1',
            'tarifa' => 22.50,
            'estado' => 'Disponible',
            'hora_apertura' => '09:00',
            'hora_cierre' => '18:00',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.espacios'));

    $this->assertDatabaseHas('espacios', [
        'nombre' => 'Sala Nueva',
        'tipo' => 'Sala de estudio',
        'capacidad' => 8,
        'ubicacion' => 'Edificio D, Piso 1',
        'estado' => 'Disponible',
    ]);
});

test('formulario de espacio valida campos obligatorios', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $this->actingAs($admin)
        ->post(route('admin.espacios.guardar'), [])
        ->assertSessionHasErrors([
            'nombre',
            'tipo',
            'capacidad',
            'ubicacion',
            'tarifa',
            'estado',
            'hora_apertura',
            'hora_cierre',
        ]);
});

test('administrador puede actualizar disponibilidad y horario', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $espacio = crearEspacioParaAdmin();

    $this->actingAs($admin)
        ->put(route('admin.espacios.disponibilidad.actualizar', $espacio), [
            'estado' => 'Mantenimiento',
            'hora_apertura' => '10:00',
            'hora_cierre' => '17:00',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.espacios'));

    $this->assertDatabaseHas('espacios', [
        'id' => $espacio->id,
        'estado' => 'Mantenimiento',
    ]);

    $espacio->refresh();

    expect(substr((string) $espacio->hora_apertura, 0, 5))->toBe('10:00');
    expect(substr((string) $espacio->hora_cierre, 0, 5))->toBe('17:00');
});

test('administrador puede cambiar el estado de una reserva', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create(['tipo' => 'cliente']);
    $espacio = crearEspacioParaAdmin();

    $reserva = Reserva::create([
        'user_id' => $cliente->id,
        'espacio_id' => $espacio->id,
        'fecha' => Carbon::today()->addDay()->toDateString(),
        'hora_inicio' => '10:00',
        'hora_fin' => '12:00',
        'personas' => 4,
        'estado' => 'Pendiente',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.reservas.estado', $reserva), [
            'estado' => 'Confirmada',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.reservas'));

    expect($reserva->fresh()->estado)->toBe('Confirmada');
});

test('cliente puede filtrar espacios por tipo ubicacion y capacidad', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    crearEspacioParaAdmin([
        'nombre' => 'Coworking Central',
        'tipo' => 'Coworking',
        'capacidad' => 12,
        'ubicacion' => 'Edificio C, Piso 2',
    ]);

    crearEspacioParaAdmin([
        'nombre' => 'Sala Pequeña',
        'tipo' => 'Sala de estudio',
        'capacidad' => 4,
        'ubicacion' => 'Edificio A, Piso 1',
    ]);

    $this->actingAs($cliente)
        ->get(route('cliente.espacios', [
            'tipo' => 'Coworking',
            'ubicacion' => 'Edificio C',
            'capacidad' => 10,
        ]))
        ->assertOk()
        ->assertSee('Coworking Central')
        ->assertDontSee('Sala Pequeña');
});

test('cliente no puede reservar fuera del horario del espacio', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);
    $espacio = crearEspacioParaAdmin([
        'hora_apertura' => '09:00',
        'hora_cierre' => '18:00',
    ]);

    $this->actingAs($cliente)
        ->post(route('cliente.reservar.guardar'), [
            'espacio' => $espacio->id,
            'fecha' => Carbon::today()->addDay()->toDateString(),
            'hora_inicio' => '08:00',
            'hora_fin' => '10:00',
            'personas' => 2,
        ])
        ->assertSessionHasErrors('hora_inicio');

    expect(Reserva::count())->toBe(0);
});
