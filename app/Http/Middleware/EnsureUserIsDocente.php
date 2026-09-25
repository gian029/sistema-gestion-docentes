<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permite el paso solo a docentes (rol 'D').
 * Bloquea el acceso de administradores y alumnos a los módulos de un docente
 * específico: horario, asistencia, información, exportaciones.
 */
class EnsureUserIsDocente
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && $user->esDocente(), 403, 'Acceso restringido a docentes.');

        return $next($request);
    }
}
