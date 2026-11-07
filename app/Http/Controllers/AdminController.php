<?php

namespace App\Http\Controllers;

use App\Models\Acceso;
use App\Models\Docente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Panel de administración de docentes (cuentas de acceso).
 */
class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $totales = Acceso::where('rol', 'D')
            ->get()
            ->groupBy(fn ($d) => $d->activo ? 'activos' : 'desactivados');

        $admins = Acceso::where('rol', 'A')->orderBy('name')->get();

        return view('admin.docentes', array_merge(
            $this->filtrarDocentes($request),
            compact('admins', 'totales'),
        ));
    }

    /**
     * Fragmento de la tarjeta de docentes para el filtrado en vivo (fetch).
     *
     * Devuelve solo la lista, sin layout, para que el navegador la inserte
     * sin recargar la página ni perder el foco del buscador.
     */
    public function lista(Request $request): View
    {
        return view('admin._lista-docentes', $this->filtrarDocentes($request));
    }

    /**
     * Consulta compartida entre la página completa y el fragmento en vivo.
     *
     * @return array{docentes: LengthAwarePaginator, search: string, estado: string}
     */
    private function filtrarDocentes(Request $request): array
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

        return compact('docentes', 'search', 'estado');
    }

    public function store(Request $request): RedirectResponse
    {
        // Normaliza el código antes de validar para que un duplicado escrito
        // en minúsculas se detecte como error de validación y no como 500.
        $request->merge([
            'codAcceso' => strtoupper(trim((string) $request->input('codAcceso'))),
        ]);

        $validador = Validator::make($request->all(), [
            'codAcceso' => ['required', 'string', 'max:9', 'unique:acceso,codAcceso'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:acceso,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($validador->fails()) {
            // Deja rastro en el log: los errores de validación redirigen sin
            // generar un ERROR 500, así que sin esto no queda evidencia.
            Log::warning('No se pudo crear la cuenta de docente: validación fallida.', [
                'codAcceso' => $request->input('codAcceso'),
                'errores' => $validador->errors()->toArray(),
            ]);

            throw new ValidationException($validador);
        }

        $validated = $validador->validated();
        $codAcceso = $validated['codAcceso'];
        [$apePaterno, $apeMaterno, $nombres] = $this->partirNombre($validated['name']);

        // La cuenta de acceso y la ficha del docente son dos filas que deben
        // existir juntas: sin la fila en 'docentes' el docente no aparece en
        // horario, asistencia ni información. La transacción evita dejar solo
        // una de las dos si algo falla a mitad de camino.
        DB::transaction(function () use ($validated, $codAcceso, $apePaterno, $apeMaterno, $nombres) {
            Acceso::create([
                'codAcceso' => $codAcceso,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'clave' => $validated['password'],
                'rol' => 'D',
                'perfil' => 'D',
                'activo' => true,
            ]);

            Docente::create([
                'codDocente_fk' => $codAcceso,
                'apePaterno' => $apePaterno,
                'apeMaterno' => $apeMaterno,
                'nombres' => $nombres,
                'email' => $validated['email'],
                'estado' => '1',
                'fecModificacion' => now(),
            ]);
        });

        return redirect()->route('admin.docentes')->with('status', 'Cuenta de docente creada correctamente.');
    }

    /**
     * Separa el nombre completo en los campos obligatorios de 'docentes'.
     *
     * Acepta «APELLIDO1 APELLIDO2, NOMBRES» (formato sugerido) y, si no hay
     * coma, toma las dos primeras palabras como apellidos.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function partirNombre(string $nombre): array
    {
        $nombre = trim((string) preg_replace('/\s+/', ' ', $nombre));

        if (str_contains($nombre, ',')) {
            [$apellidos, $nombres] = array_map('trim', explode(',', $nombre, 2));
        } else {
            $apellidos = $nombre;
            $nombres = '';
        }

        $partes = preg_split('/\s+/', $apellidos, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $apePaterno = $partes[0] ?? $nombre;
        $apeMaterno = $partes[1] ?? $apePaterno;

        if ($nombres === '') {
            $nombres = count($partes) > 2
                ? implode(' ', array_slice($partes, 2))
                : $nombre;
        }

        return [$apePaterno, $apeMaterno, $nombres];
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
