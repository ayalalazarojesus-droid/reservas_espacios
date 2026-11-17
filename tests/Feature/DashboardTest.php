<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('login'));
});

test('authenticated clients are redirected to the client dashboard', function () {
    $user = User::factory()->create([
        'tipo' => 'cliente',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('dashboard'));

    $response->assertRedirect(route('cliente.dashboard'));
});

test('authenticated administrators are redirected to the admin dashboard', function () {
    $user = User::factory()->create([
        'tipo' => 'admin',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('dashboard'));

    $response->assertRedirect(route('admin.dashboard'));
});
