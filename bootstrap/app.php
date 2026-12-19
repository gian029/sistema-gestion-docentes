<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsDocente;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // El túnel de Cloudflare (cloudflared) llega desde loopback y reenvía
        // X-Forwarded-Host/Proto; solo se confía en ese proxy local para que
        // las URLs y las cookies se generen con el dominio público del túnel.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'docente' => EnsureUserIsDocente::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            // En AJAX/API: responder con 419 y mensaje claro para que el JS
            // pueda refrescar la página y reintentar con un token nuevo.
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tu sesión expiró. Recarga la página e inténtalo de nuevo.'], 419);
            }

            // En peticiones de formulario (cuando la página se restauró desde
            // la caché del navegador al pulsar "atrás"), en lugar de mostrar el
            // error "419 Page Expired" se devuelve al usuario a la misma página
            // con un token CSRF fresco, manteniendo su sesión iniciada.
            if (Auth::check()) {
                return redirect()
                    ->back()
                    ->exceptInput('password', 'password_confirmation', '_token')
                    ->with('status', 'Tu sesión fue renovada. Vuelve a intentarlo.');
            }

            return redirect()->guest(route('login'))
                ->with('status', 'Tu sesión expiró. Inicia sesión nuevamente.');
        });
    })->create();
