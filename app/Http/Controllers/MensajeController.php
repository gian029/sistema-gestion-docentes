<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMensajeRequest;
use App\Models\Acceso;
use App\Models\Mensaje;
use App\Models\MensajeAdjunto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Mensajería interna entre cuentas de acceso.
 */
class MensajeController extends Controller
{
    /**
     * Bandeja de recibidos o de enviados, según el parámetro «bandeja».
     */
    public function index(Request $request): View
    {
        $usuario = $request->user();
        $bandeja = 'todos';

        $consulta = Mensaje::with([
            'remitente.docente.datos',
            'remitente.alumno.datos',
            'destinatarios.destinatario.docente.datos',
            'destinatarios.destinatario.alumno.datos',
            'adjuntos',
        ])->where(function ($consulta) use ($usuario) {
            $consulta->where(function ($consulta) use ($usuario) {
                $consulta->where('codRemitente_fk', $usuario->codAcceso)
                    ->whereNull('borrado_remitente_en');
            })->orWhereHas('destinatarios', function ($consulta) use ($usuario) {
                $consulta->where('codDestinatario_fk', $usuario->codAcceso)
                    ->whereNull('borrado_en');
            });
        });

        $mensajes = $consulta->latest()->paginate(10)->withQueryString();
        $noLeidos = $usuario->mensajesNoLeidos()->count();

        return view('mensajes.index', compact('mensajes', 'bandeja', 'noLeidos'));
    }

    /**
     * Formulario para redactar un mensaje.
     */
    public function create(Request $request): View
    {
        $codigos = old('destinatarios', old('destinatario') ? [old('destinatario')] : []);
        $seleccionados = collect($codigos)
            ->filter()
            ->map(fn ($codigo) => Acceso::with(['docente.datos', 'alumno.datos'])->where('codAcceso', $codigo)->first())
            ->filter()
            ->map(fn (Acceso $cuenta) => $this->datosDestinatario($cuenta))
            ->values();

        return view('mensajes.create', compact('seleccionados'));
    }

    public function buscarDestinatarios(Request $request): JsonResponse
    {
        $termino = trim((string) $request->query('q', ''));

        if ($termino === '') {
            return response()->json(['data' => [], 'ocultos' => 0]);
        }

        $consulta = Acceso::with(['docente.datos', 'alumno.datos'])
            ->where('activo', true)
            ->where('codAcceso', '!=', $request->user()->codAcceso)
            ->where(function ($consulta) use ($termino) {
                $consulta->where('name', 'like', "%{$termino}%")
                    ->orWhere('email', 'like', "%{$termino}%")
                    ->orWhere('codAcceso', 'like', "%{$termino}%");
            })
            ->orderByRaw("FIELD(rol, 'D', 'U', 'A')")
            ->orderBy('name');

        $total = (clone $consulta)->count();
        $cuentas = $consulta->limit(10)->get(['codAcceso', 'name', 'email', 'rol']);

        return response()->json([
            'data' => $cuentas->map(fn (Acceso $cuenta) => $this->datosDestinatario($cuenta)),
            'ocultos' => max(0, $total - $cuentas->count()),
        ]);
    }

    /**
     * Guarda el mensaje y sus adjuntos.
     */
    public function store(StoreMensajeRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $archivos = $request->file('adjuntos', []);
        $archivos = is_array($archivos) ? $archivos : [$archivos];
        $rutas = [];

        try {
            $mensaje = DB::transaction(function () use ($request, $datos, $archivos, &$rutas) {
                $destinatarios = $datos['destinatarios'] ?? [$datos['destinatario']];
                $mensaje = Mensaje::create([
                    'codRemitente_fk' => $request->user()->codAcceso,
                    'codDestinatario_fk' => $destinatarios[0],
                    'asunto' => $datos['asunto'] ?? null,
                    'cuerpo' => $datos['cuerpo'],
                ]);

                foreach ($destinatarios as $codigo) {
                    $mensaje->destinatarios()->create([
                        'codDestinatario_fk' => $codigo,
                    ]);
                }

                foreach ($archivos as $archivo) {
                    $ruta = $archivo->store('mensajes', 'local');
                    $rutas[] = $ruta;

                    $mensaje->adjuntos()->create([
                        'nombre_original' => $this->nombreOriginalSeguro($archivo->getClientOriginalName()),
                        'ruta' => $ruta,
                        'peso' => $archivo->getSize(),
                        'tipo' => $archivo->getMimeType(),
                    ]);
                }

                return $mensaje;
            });
        } catch (Throwable $e) {
            // Si falla la base de datos, no deben quedar archivos sueltos.
            Storage::disk('local')->delete($rutas);

            throw $e;
        }

        return redirect()
            ->route('mensajes.show', $mensaje)
            ->with('status', 'Mensaje enviado correctamente.');
    }

    /**
     * Muestra un mensaje solo al remitente o al destinatario.
     */
    public function show(Request $request, Mensaje $mensaje): View
    {
        $usuario = $request->user();
        $esRemitente = $mensaje->codRemitente_fk === $usuario->codAcceso
            && $mensaje->borrado_remitente_en === null;
        $destinatario = $mensaje->destinatarios()
            ->where('codDestinatario_fk', $usuario->codAcceso)
            ->whereNull('borrado_en')
            ->first();
        $esDestinatario = $destinatario !== null
            || (! $mensaje->destinatarios()->exists()
                && $mensaje->codDestinatario_fk === $usuario->codAcceso);

        abort_unless($esRemitente || $esDestinatario, 404);

        if ($destinatario !== null && ! $destinatario->estaLeido()) {
            $destinatario->update(['leido_en' => now()]);
        } elseif ($esDestinatario && ! $mensaje->estaLeido()) {
            $mensaje->update(['leido_en' => now()]);
        }

        $mensaje->load(['remitente', 'destinatarios.destinatario', 'adjuntos']);

        return view('mensajes.show', compact('mensaje', 'esRemitente', 'esDestinatario'));
    }

    public function eliminar(Request $request, Mensaje $mensaje): RedirectResponse
    {
        $usuario = $request->user();

        if ($mensaje->codRemitente_fk === $usuario->codAcceso) {
            $mensaje->update(['borrado_remitente_en' => now()]);
        } else {
            $destinatario = $mensaje->destinatarios()
                ->where('codDestinatario_fk', $usuario->codAcceso)
                ->firstOrFail();
            $destinatario->update(['borrado_en' => now()]);
        }

        $mensaje->load('destinatarios');

        if ($mensaje->borrado_remitente_en !== null
            && $mensaje->destinatarios->every(fn ($destinatario) => $destinatario->borrado_en !== null)) {
            $rutas = $mensaje->adjuntos()->pluck('ruta')->all();
            $mensaje->delete();
            Storage::disk('local')->delete($rutas);
        }

        return redirect()->route('mensajes.index')->with('status', 'Mensaje eliminado de tu bandeja.');
    }

    /**
     * Descarga un adjunto. Responde 404 a cualquier cuenta ajena al mensaje.
     */
    public function descargarAdjunto(Request $request, Mensaje $mensaje, MensajeAdjunto $adjunto): StreamedResponse
    {
        $usuario = $request->user();

        $esRemitente = $mensaje->codRemitente_fk === $usuario->codAcceso
            && $mensaje->borrado_remitente_en === null;
        $esDestinatario = $mensaje->destinatarios()
            ->where('codDestinatario_fk', $usuario->codAcceso)
            ->whereNull('borrado_en')
            ->exists()
            || (! $mensaje->destinatarios()->exists()
                && $mensaje->codDestinatario_fk === $usuario->codAcceso);

        abort_unless($esRemitente || $esDestinatario, 404);
        abort_unless((int) $adjunto->mensaje_id === (int) $mensaje->id, 404);

        $disco = Storage::disk('local');

        abort_unless($disco->exists($adjunto->ruta), 404);

        return $disco->download($adjunto->ruta, $adjunto->nombre_original);
    }

    /**
     * Nombre original del adjunto, truncado a 255 caracteres sin perder la extensión.
     */
    private function nombreOriginalSeguro(string $nombre): string
    {
        $nombre = basename($nombre);
        $extension = pathinfo($nombre, PATHINFO_EXTENSION);
        $sufijo = $extension === '' ? '' : '.'.$extension;
        $base = $extension === '' ? $nombre : mb_substr($nombre, 0, mb_strlen($nombre) - mb_strlen($sufijo));
        $base = mb_substr($base, 0, max(0, 255 - mb_strlen($sufijo)));

        return mb_substr($base.$sufijo, 0, 255);
    }

    private function datosDestinatario(Acceso $cuenta): array
    {
        $perfil = $cuenta->rol === 'D' ? $cuenta->docente->first()?->datos?->foto : null;

        return [
            'codigo' => $cuenta->codAcceso,
            'nombre' => $cuenta->name ?: $cuenta->codAcceso,
            'email' => $cuenta->email,
            'rol' => match ($cuenta->rol) {
                'D' => 'Docente',
                'U' => 'Estudiante',
                default => 'Administrador',
            },
            'foto' => $perfil,
        ];
    }
}
