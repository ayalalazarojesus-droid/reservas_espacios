<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TipoUsuario
{
    public function handle(Request $request, Closure $next, string $tipo): Response
    {
        if ($request->user()->tipo !== $tipo) {
            abort(403);
        }

        return $next($request);
    }
}
