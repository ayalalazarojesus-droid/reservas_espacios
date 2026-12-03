<?php

use App\Models\Espacio;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2027-01-10 10:00', 'America/Lima'));
    $this->cliente = User::factory()->create(['tipo' => 'cliente']);
    $this->admin = User::factory()->create(['tipo' => 'admin']);
    $this->sala = crearEspacioParaAdmin(['tarifa' => '19.99']);
    $this->datos = ['espacio' => $this->sala->id, 'fecha' => '2027-01-11', 'hora_inicio' => '10:00', 'hora_fin' => '11:30', 'personas' => 3];
    $this->actingAs($this->cliente)->post(route('cliente.reservar.guardar'), $this->datos)->assertSessionHasNoErrors();
    $this->reserva = Reserva::sole();
});

test('un intervalo activo impide cruces', function ($inicio, $fin, $estado) {
    $this->reserva->update(['estado' => $estado]);
    $this->post(route('cliente.reservar.guardar'), array_merge($this->datos, ['hora_inicio' => $inicio, 'hora_fin' => $fin]))
        ->assertSessionHasErrors('hora_inicio');
    expect(Reserva::count())->toBe(1);
})->with([
    ['10:00', '11:30', 'Pendiente'], ['09:30', '10:30', 'Confirmada'],
    ['11:00', '12:00', 'Pendiente'], ['09:00', '12:00', 'Confirmada'], ['10:15', '11:00', 'Pendiente'],
]);

test('se permiten intervalos contiguos, otro día y otro espacio', function () {
    foreach ([['hora_inicio' => '11:30', 'hora_fin' => '12:00'], ['fecha' => '2027-01-12'], ['espacio' => crearEspacioParaAdmin()->id]] as $cambio) {
        $this->post(route('cliente.reservar.guardar'), array_merge($this->datos, $cambio))->assertSessionHasNoErrors();
    }
    expect(Reserva::count())->toBe(4);
});

test('la consulta muestra ocupación sin datos del titular', function () {
    $this->actingAs(User::factory()->create(['tipo' => 'cliente']));
    $this->get(route('cliente.reservar', ['espacio' => $this->sala, 'fecha' => $this->datos['fecha']]))
        ->assertOk()->assertSee('10:00–11:30')->assertDontSee($this->cliente->email);
});

test('administrador no puede reactivar un horario ocupado', function ($estado) {
    $this->reserva->update(['estado' => 'Rechazada']);
    $this->post(route('cliente.reservar.guardar'), $this->datos)->assertSessionHasNoErrors();
    $this->actingAs($this->admin)->patch(route('admin.reservas.estado', $this->reserva), ['estado' => $estado])->assertSessionHasErrors('hora_inicio');
    expect($this->reserva->fresh()->estado)->toBe('Rechazada');
})->with(['Pendiente', 'Confirmada']);

test('cancelación propia libera horario y conserva el historial', function ($estado) {
    $this->reserva->update(['estado' => $estado]);
    $this->patch(route('cliente.reservas.cancelar', $this->reserva))->assertSessionHasNoErrors();
    expect($this->reserva->fresh()->estado)->toBe('Cancelada');
    $this->patch(route('cliente.reservas.cancelar', $this->reserva))->assertSessionHasErrors('estado');
    $this->post(route('cliente.reservar.guardar'), $this->datos)->assertSessionHasNoErrors();
    $this->actingAs($this->admin)->patch(route('admin.reservas.estado', $this->reserva), ['estado' => 'Pendiente'])->assertSessionHasErrors('estado');
})->with(['Pendiente', 'Confirmada']);

test('nadie paga o cancela una reserva ajena', function () {
    $this->actingAs(User::factory()->create(['tipo' => 'cliente']));
    $this->patch(route('cliente.reservas.cancelar', $this->reserva))->assertForbidden();
    $this->post(route('cliente.reservas.pagar', $this->reserva))->assertForbidden();
    $this->delete(route('admin.espacios.eliminar', $this->sala))->assertForbidden();
    expect($this->reserva->fresh()->estado)->toBe('Pendiente');
});

test('se rechazan pagos y cancelaciones de reservas vencidas o rechazadas', function ($estado, $fecha) {
    $this->reserva->update(['estado' => $estado, 'fecha' => $fecha]);
    $this->patch(route('cliente.reservas.cancelar', $this->reserva))->assertSessionHasErrors('estado');
    $this->post(route('cliente.reservas.pagar', $this->reserva))->assertSessionHasErrors();
    $this->assertDatabaseCount('pagos', 0);
})->with([['Rechazada', '2027-01-11'], ['Pendiente', '2027-01-10']]);

test('la hora de Lima impide registrar un horario que ya comenzó', function () {
    expect(config('app.timezone'))->toBe('America/Lima');
    $this->post(route('cliente.reservar.guardar'), array_merge($this->datos, ['fecha' => '2027-01-10', 'hora_inicio' => '09:59']))->assertSessionHasErrors('hora_inicio');
});

test('el pago simulado confirma una sola vez y conserva el importe al cancelar', function () {
    $this->sala->update(['tarifa' => 100]);
    $this->post(route('cliente.reservas.pagar', $this->reserva), ['importe_centimos' => 1])->assertSessionHasNoErrors();
    $this->assertDatabaseHas('pagos', ['importe_centimos' => 2999, 'estado' => 'Procesado']);
    expect($this->reserva->fresh()->estado)->toBe('Confirmada');
    $this->post(route('cliente.reservas.pagar', $this->reserva))->assertSessionHasErrors('pago');
    $this->assertDatabaseCount('pagos', 1);
    $this->get(route('cliente.reservas'))->assertOk()->assertSee('29.99');
    $this->patch(route('cliente.reservas.cancelar', $this->reserva))->assertSessionHasNoErrors();
    $this->assertDatabaseHas('pagos', ['importe_centimos' => 2999, 'estado' => 'Anulado']);
});

test('edición y baja conservan historial y protegen reservas activas', function () {
    $this->actingAs($this->admin);
    $this->get(route('admin.espacios.editar', $this->sala))->assertOk()->assertSee($this->sala->nombre);
    $datos = $this->sala->only(['nombre', 'tipo', 'ubicacion', 'capacidad', 'tarifa', 'estado', 'hora_apertura', 'hora_cierre']);
    $this->put(route('admin.espacios.actualizar', $this->sala), array_merge($datos, ['capacidad' => 2]))->assertSessionHasErrors('estado');
    $this->put(route('admin.espacios.actualizar', $this->sala), array_merge($datos, ['nombre' => 'Sala B', 'tarifa' => 21]))->assertSessionHasNoErrors();
    $this->delete(route('admin.espacios.eliminar', $this->sala))->assertSessionHasErrors('estado');
    $this->reserva->update(['fecha' => '2027-01-09']);
    $this->delete(route('admin.espacios.eliminar', $this->sala))->assertSessionHasNoErrors();
    $this->assertSoftDeleted($this->sala);
    expect(Espacio::count())->toBe(0);
    $this->actingAs($this->cliente)->get(route('cliente.reservas'))->assertOk()->assertSee('Sala B');
    $this->post(route('cliente.reservar.guardar'), $this->datos)->assertSessionHasErrors('espacio');
});

test('la cuenta con historial no se elimina', function () {
    Livewire::test('pages::settings.delete-user-modal')->set('password', 'password')->call('deleteUser')->assertHasErrors('password');
    expect($this->cliente->fresh())->not->toBeNull();
});

test('la edición rechaza importes inválidos en el servidor', function ($importe) {
    $datos = $this->sala->only(['nombre', 'tipo', 'ubicacion', 'capacidad', 'estado', 'hora_apertura', 'hora_cierre']);
    $this->actingAs($this->admin)->put(route('admin.espacios.actualizar', $this->sala), [...$datos, 'tarifa' => $importe])->assertSessionHasErrors('tarifa');
    expect($this->sala->fresh()->tarifa)->toBe('19.99');
})->with(['-1', '1000000', '0.333']);

test('la reserva pagada no admite cambios administrativos', function () {
    $this->post(route('cliente.reservas.pagar', $this->reserva))->assertSessionHasNoErrors();
    $this->actingAs($this->admin)->patch(route('admin.reservas.estado', $this->reserva), ['estado' => 'Rechazada'])->assertSessionHasErrors('estado');
    expect($this->reserva->fresh()->estado)->toBe('Confirmada');
});

test('repetir los seeders conserva cambios del usuario y la agenda de demostración', function () {
    $this->seed();
    $usuario = User::where('email', 'cliente@test.com')->sole();
    $usuario->update(['password' => 'una-clave-distinta']);
    $hash = $usuario->password;
    $espacio = Espacio::where('nombre', 'Sala de Estudio 1')->sole();
    $espacio->update(['capacidad' => 15]);
    $reservas = Reserva::count();
    $this->travel(1)->days();
    $this->seed();
    expect($usuario->fresh()->password)->toBe($hash)
        ->and($espacio->fresh()->capacidad)->toBe(15)
        ->and(Reserva::count())->toBe($reservas);
    $this->assertDatabaseCount('pagos', 1);
});
