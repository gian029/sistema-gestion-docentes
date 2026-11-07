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
        // El nombre se pasa a mayúsculas (respetando tildes y eñes) y se
        // ajustan los espacios para que el formato sea el esperado.
        $nombre = $request->input('name');

        $request->merge([
            'codAcceso' => strtoupper(trim((string) $request->input('codAcceso'))),
            'name' => is_string($nombre) ? $this->normalizarNombre($nombre) : $nombre,
        ]);

        $validador = Validator::make($request->all(), [
            'codAcceso' => ['required', 'string', 'max:9', 'unique:acceso,codAcceso'],
            'name' => ['required', 'string', 'max:255', 'regex:'.$this->patronNombre()],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:acceso,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.regex' => 'Usa el formato APELLIDO1 APELLIDO2, NOMBRES. Ejemplo: QUISPE ROJAS, MARÍA ELENA.',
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
        [$apePaterno, $apeMaterno, $nombres] = $this->fraccionarNombre($validated['name']);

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
     * Deja el nombre en mayúsculas y con un solo espacio entre palabras.
     *
     * Se usa mb_strtoupper para conservar correctamente tildes, diéresis y
     * eñes (por ejemplo «María» pasa a «MARÍA»).
     */
    private function normalizarNombre(string $nombre): string
    {
        $nombre = trim((string) preg_replace('/\s+/', ' ', $nombre));
        $nombre = (string) preg_replace('/\s*,\s*/', ', ', $nombre);

        return mb_strtoupper($nombre, 'UTF-8');
    }

    /**
     * Patrón del formato obligatorio «APELLIDO1 APELLIDO2, NOMBRES».
     *
     * Admite dos o más apellidos (compuestos como «DE LA CRUZ GOMEZ»), solo
     * letras españolas (incluidas Á É Í Ó Ú Ü Ñ) con apóstrofo o guion
     * internos, coma seguida de un espacio y al menos un nombre.
     */
    private function patronNombre(): string
    {
        $palabra = "[A-ZÁÉÍÓÚÜÑ]+(?:['-][A-ZÁÉÍÓÚÜÑ]+)*";

        return "/^{$palabra}(?: {$palabra})+, {$palabra}(?: {$palabra})*\$/u";
    }

    /**
     * Separa el nombre completo en los campos obligatorios de 'docentes'.
     *
     * El formato ya está validado, así que el apellido paterno son todas las
     * palabras anteriores a la coma menos la última (admite apellidos
     * compuestos) y el materno es la última palabra.
     *
     * @return array{0: string, 1: string, 2: string}
     */
    private function fraccionarNombre(string $nombre): array
    {
        [$apellidos, $nombres] = array_map('trim', explode(',', $nombre, 2));

        $partes = preg_split('/\s+/', $apellidos, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $apeMaterno = (string) array_pop($partes);
        $apePaterno = implode(' ', $partes);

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
