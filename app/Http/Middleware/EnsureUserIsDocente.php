<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permite el paso solo a docentes (bloquea el acceso de administradores a
 * los módulos de un docente específico: horario, asistencia, información, exportaciones).
 */
class EnsureUserIsDocente
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->esAdmin()) {
            abort(403, 'Los administradores no acceden a módulos de un docente específico.');
        }

        return $next($request);
    }
}