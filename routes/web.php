<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClienteController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::view('dashboard', 'dashboard')->name('dashboard');
    });

require __DIR__.'/settings.php';

Route::middleware(['auth', 'tipo:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/espacios', [AdminController::class, 'espacios'])->name('espacios');
        Route::get('/espacios/crear', [AdminController::class, 'crearEspacio'])->name('espacios.crear');
        Route::get('/reservas', [AdminController::class, 'reservas'])->name('reservas');
    });

Route::middleware(['auth', 'tipo:cliente'])
    ->prefix('cliente')
    ->name('cliente.')
    ->group(function () {
        Route::get('/dashboard', [ClienteController::class, 'dashboard'])->name('dashboard');
        Route::get('/espacios', [ClienteController::class, 'espacios'])->name('espacios');
        Route::get('/reservar', [ClienteController::class, 'reservar'])->name('reservar');
        Route::get('/reservas', [ClienteController::class, 'reservas'])->name('reservas');
    });