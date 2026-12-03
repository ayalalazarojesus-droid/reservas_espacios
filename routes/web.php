<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/dashboard', function () {
    if (auth()->user()->tipo === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('cliente.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'tipo:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/espacios', [AdminController::class, 'espacios'])->name('espacios');
        Route::get('/espacios/crear', [AdminController::class, 'crearEspacio'])->name('espacios.crear');
        Route::get('/espacios/{espacio}/editar', [AdminController::class, 'editarEspacio'])->name('espacios.editar');
        Route::put('/espacios/{espacio}', [AdminController::class, 'actualizarEspacio'])->name('espacios.actualizar');
        Route::delete('/espacios/{espacio}', [AdminController::class, 'eliminarEspacio'])->name('espacios.eliminar');
        Route::post('/espacios/crear', [AdminController::class, 'guardarEspacio'])->name('espacios.guardar');
        Route::get('/espacios/{espacio}/disponibilidad', [AdminController::class, 'editarDisponibilidad'])->name('espacios.disponibilidad');
        Route::put('/espacios/{espacio}/disponibilidad', [AdminController::class, 'actualizarDisponibilidad'])->name('espacios.disponibilidad.actualizar');
        Route::get('/reservas', [AdminController::class, 'reservas'])->name('reservas');
        Route::patch('/reservas/{reserva}/estado', [AdminController::class, 'actualizarReserva'])->name('reservas.estado');
    });

Route::middleware(['auth', 'tipo:cliente'])
    ->prefix('cliente')
    ->name('cliente.')
    ->group(function () {
        Route::get('/dashboard', [ClienteController::class, 'dashboard'])->name('dashboard');
        Route::get('/espacios', [ClienteController::class, 'espacios'])->name('espacios');
        Route::patch('/reservas/{reserva}/cancelar', [ClienteController::class, 'cancelar'])->name('reservas.cancelar');
        Route::post('/reservas/{reserva}/pago', [ClienteController::class, 'pagar'])->name('reservas.pagar');
        Route::get('/reservar', [ClienteController::class, 'reservar'])->name('reservar');
        Route::post('/reservar', [ClienteController::class, 'guardarReserva'])->name('reservar.guardar');
        Route::get('/reservas', [ClienteController::class, 'reservas'])->name('reservas');
    });

require __DIR__.'/settings.php';
