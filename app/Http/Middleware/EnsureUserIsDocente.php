<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permite el paso solo a docentes (rol 'D').
 * Bloquea el acceso de administradores y alumnos a los módulos de un docente
 * específico: horario, asistencia, información, exportaciones.
 *
 * En vez de mostrar un 403 crudo (p. ej. al pulsar "atrás" con otra cuenta),
 * los usuarios autenticados sin permiso se redirigen a su panel de control.
 */
class EnsureUserIsDocente
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->esDocente()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Acceso restringido a docentes.'], 403);
            }

            $destino = $user && $user->esAdmin() ? 'admin.docentes' : 'dashboard';

            return redirect()->route($destino);
        }

        return $next($request);
    }
}
