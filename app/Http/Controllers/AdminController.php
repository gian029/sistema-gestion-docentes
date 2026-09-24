<?php

namespace App\Http\Controllers;

use App\Models\Acceso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panel de administración de docentes (cuentas de acceso).
 */
class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $estado = $request->query('estado', 'todos');

        $docentes = Acceso::where('rol', 'D')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('codAcceso', 'like', "%{$search}%");
                });
            })
            ->when($estado === 'activos', fn ($query) => $query->where('activo', true))
            ->when($estado === 'desactivados', fn ($query) => $query->where('activo', false))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totales = Acceso::where('rol', 'D')
            ->get()
            ->groupBy(fn ($d) => $d->activo ? 'activos' : 'desactivados');

        $admins = Acceso::where('rol', 'A')->orderBy('name')->get();

        return view('admin.docentes', compact('docentes', 'admins', 'totales', 'search', 'estado'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codAcceso' => ['required', 'string', 'max:9', 'unique:acceso,codAcceso'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:acceso,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Acceso::create([
            'codAcceso' => strtoupper($validated['codAcceso']),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'clave' => $validated['password'],
            'rol' => 'D',
            'perfil' => 'D',
            'activo' => true,
        ]);

        return redirect()->route('admin.docentes')->with('status', 'Cuenta de docente creada correctamente.');
    }

    public function toggle(Acceso $docente): RedirectResponse
    {
        abort_unless($docente->rol === 'D', 403, 'Solo se pueden activar o desactivar cuentas de docentes.');

        $docente->update(['activo' => $docente->activo ? false : true]);

        $estado = $docente->activo ? 'activada' : 'desactivada';

        return redirect()->route('admin.docentes')->with('status', "Cuenta {$estado} correctamente.");
    }

    public function reset(Request $request, Acceso $docente): RedirectResponse
    {
        abort_unless($docente->rol === 'D', 403, 'Solo se restablece la contraseña de docentes.');

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $docente->update(['clave' => $validated['password']]);

        return redirect()->route('admin.docentes')->with('status', "Contraseña de {$docente->name} restablecida correctamente.");
    }
}
