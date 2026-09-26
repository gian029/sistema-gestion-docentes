<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permite el paso solo a usuarios con rol ADMIN.
 *
 * En vez de mostrar un 403 crudo, los usuarios autenticados sin permiso se
 * redirigen a su panel de control (mismo criterio que EnsureUserIsDocente).
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->esAdmin()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Acceso restringido a administradores.'], 403);
            }

            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
