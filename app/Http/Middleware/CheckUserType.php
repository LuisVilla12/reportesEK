<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    public function handle(Request $request, Closure $next, string ...$tiposPermitidos): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Usuario no autenticado.');
        }

        if ((int) $user->tipo === 9) {
            return $next($request);
        }

        $permitidos = array_map('intval', $tiposPermitidos);

        if (! in_array((int) $user->tipo, $permitidos, true)) {
            abort(403, 'No tienes permiso para acceder a este módulo.');
        }

        return $next($request);
    }
}
