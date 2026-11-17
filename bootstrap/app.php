<?php
use Illuminate\Http\Request;
use App\Http\Middleware\TipoUsuario;
use App\Http\Middleware\SetTeamUrlDefaults;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'tipo' => TipoUsuario::class,
    ]);

    $middleware->redirectUsersTo(function (Request $request) {
        return $request->user()?->tipo === 'admin'
            ? route('admin.dashboard')
            : route('cliente.dashboard');
    });
})
   ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
