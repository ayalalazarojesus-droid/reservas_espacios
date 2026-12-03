<?php

use Symfony\Component\Process\Process;

test('dos clientes simultáneos solo ocupan una vez el mismo horario en SQLite', function () {
    $archivo = tempnam(sys_get_temp_dir(), 'lp3-');
    $conexion = new PDO('sqlite:'.$archivo);
    $conexion->exec(file_get_contents(database_path('script.sql')));
    $conexion->exec("INSERT INTO espacios (nombre, tipo, capacidad, ubicacion, tarifa) VALUES ('Sala', 'Aula', 4, 'Piso 1', 10)");
    $conexion->exec("INSERT INTO users (name, email, password) VALUES ('Uno', 'uno@example.test', 'sin-acceso'), ('Dos', 'dos@example.test', 'sin-acceso')");
    $solicitud = <<<'PHP'
        require 'vendor/autoload.php';
        $app = require 'bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        auth()->onceUsingId((int) $argv[1]);
        $request = Illuminate\Http\Request::create('/cliente/reservar', 'POST', [
            'espacio' => 1, 'fecha' => now()->addDay()->toDateString(),
            'hora_inicio' => '10:00', 'hora_fin' => '11:00', 'personas' => 1,
        ]);
        echo "listo\n";
        try {
            app(App\Http\Controllers\ClienteController::class)->guardarReserva($request);
            echo 'registrada';
        } catch (Illuminate\Validation\ValidationException $e) {
            echo $e->errors()['hora_inicio'][0] ?? 'otro error';
        }
        PHP;

    $procesos = [];
    try {
        // Ambos procesos llegan al registro mientras esta conexión retiene la escritura.
        $conexion->exec('BEGIN IMMEDIATE');
        foreach ([1, 2] as $usuario) {
            $proceso = new Process([PHP_BINARY, '-r', $solicitud, (string) $usuario], base_path(), [
                'APP_ENV' => 'testing', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => $archivo,
                'DB_URL' => false, 'SESSION_DRIVER' => 'array', 'CACHE_STORE' => 'array',
            ]);
            $proceso->start();
            $procesos[] = $proceso;
        }
        foreach ($procesos as $proceso) {
            expect($proceso->waitUntil(fn ($tipo, $salida) => str_contains($salida, 'listo')))->toBeTrue();
        }
        $conexion->exec('COMMIT');
        $resultados = [];
        foreach ($procesos as $proceso) {
            expect($proceso->wait())->toBe(0, $proceso->getErrorOutput());
            $resultados[] = trim(str_replace('listo', '', $proceso->getOutput()));
        }
        expect($resultados)->toContain('registrada', 'El espacio ya tiene una reserva en ese horario.');
        expect((int) $conexion->query('SELECT count(*) FROM reservas')->fetchColumn())->toBe(1);
    } finally {
        foreach ($procesos as $proceso) {
            $proceso->stop();
        }
        $conexion = null;
        unlink($archivo);
    }
});
