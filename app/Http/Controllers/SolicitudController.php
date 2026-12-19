<?php

namespace App\Http\Controllers;

use App\Enums\EstadoSolicitud;
use App\Exceptions\SolicitudImportException;
use App\Exports\SolicitudesPlantilla;
use App\Imports\SolicitudesImport;
use App\Models\AlumnoDato;
use App\Models\AsistenciaDocente;
use App\Models\AuditoriaAsistenciaAlumno;
use App\Models\Docente;
use App\Models\SolicitudAsistenciaAlumno;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Solicitudes de justificación de inasistencia/tardanza de los alumnos de una
 * sesión. Los alumnos remiten su justificación al docente, que la carga desde
 * un archivo Excel y decide si la aprueba o rechaza.
 *
 * Aprobar una solicitud deja al alumno en "asistió", lo que se refleja tanto en
 * la tabla del detalle como en el acta física de la misma sesión.
 */
class SolicitudController extends Controller
{
    private function docenteAutenticado(): ?Docente
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        return Docente::where('codDocente_fk', $user->codAcceso)->first();
    }

    /**
     * Verifica que la sesión pertenezca al docente autenticado.
     */
    private function sesionAutorizada(AsistenciaDocente $asistencia): Docente
    {
        $docente = $this->docenteAutenticado();

        if (! $docente || $asistencia->codDocente_fk !== $docente->codDocente_fk) {
            abort(403, 'No autorizado para esta sesión.');
        }

        $asistencia->loadMissing(['horario', 'docente']);

        if (! $asistencia->horario) {
            abort(422, 'La sesión no tiene un horario asociado.');
        }

        return $docente;
    }

    /**
     * Lista las solicitudes de la sesión, con el alumno y su estado actual.
     */
    public function index(AsistenciaDocente $asistencia): JsonResponse
    {
        $this->sesionAutorizada($asistencia);

        $solicitudes = SolicitudAsistenciaAlumno::with('alumno.datos')
            ->where('id_asistencia_fk', $asistencia->id)
            ->orderByRaw('CASE estado WHEN 0 THEN 0 WHEN 1 THEN 1 ELSE 2 END')
            ->orderBy('codAlumno_fk')
            ->get()
            ->map(function (SolicitudAsistenciaAlumno $s) {
                $datos = $s->alumno?->datos;

                return [
                    'id' => $s->id,
                    'cod' => $s->codAlumno_fk,
                    'alumno' => $s->alumno
                        ? trim($s->alumno->apePaterno.' '.$s->alumno->apeMaterno).', '.$s->alumno->nombres
                        : 'ALUMNO SIN REGISTRO',
                    'tipo' => $s->tipo->value,
                    'tipoTexto' => $s->tipo->label(),
                    'motivo' => $s->motivo,
                    'descripcion' => $s->descripcion,
                    'fecha' => $s->fecha_solicitud?->format('d/m/Y'),
                    'estado' => $s->estado->value,
                    'estadoTexto' => $s->estado->label(),
                    'estadoBadge' => $s->estado->badge(),
                    'comentario' => $s->comentario_resolucion,
                    'fechaResolucion' => $s->fecha_resolucion?->timezone('America/Lima')->format('d/m/Y H:i'),
                    'origen' => $s->lote_importacion ? 'Importado' : 'Manual',
                    'asistioAhora' => (bool) ($datos?->actFisica ?? false),
                ];
            });

        return response()->json([
            'solicitudes' => $solicitudes,
            'resumen' => [
                'total' => $solicitudes->count(),
                'pendientes' => $solicitudes->where('estado', EstadoSolicitud::PENDIENTE->value)->count(),
                'aprobadas' => $solicitudes->where('estado', EstadoSolicitud::APROBADA->value)->count(),
                'rechazadas' => $solicitudes->where('estado', EstadoSolicitud::RECHAZADA->value)->count(),
            ],
        ]);
    }

    /**
     * El docente registra manualmente una solicitud (por ejemplo, cuando el
     * alumno la remitió por correo).
     */
    public function store(AsistenciaDocente $asistencia, Request $request): JsonResponse
    {
        $docente = $this->sesionAutorizada($asistencia);
        $this->validarSesionModificable($asistencia);

        $datos = $request->validate([
            'cod' => ['required', 'string'],
            'tipo' => ['required', 'integer', 'in:0,1'],
            'motivo' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'fecha' => ['nullable', 'date'],
        ]);

        if (! $this->esAlumnoDeLaSesion($asistencia, $datos['cod'])) {
            return response()->json([
                'message' => 'El alumno no está matriculado en esta sección.',
            ], 422);
        }

        $existente = SolicitudAsistenciaAlumno::where('id_asistencia_fk', $asistencia->id)
            ->where('codAlumno_fk', $datos['cod'])
            ->where('tipo', $datos['tipo'])
            ->first();

        if ($existente) {
            return response()->json([
                'message' => 'El alumno ya tiene una solicitud de ese tipo en esta sesión.',
            ], 422);
        }

        SolicitudAsistenciaAlumno::create([
            'id_asistencia_fk' => $asistencia->id,
            'codAlumno_fk' => $datos['cod'],
            'tipo' => $datos['tipo'],
            'motivo' => $datos['motivo'],
            'descripcion' => $datos['descripcion'] ?? null,
            'fecha_solicitud' => $datos['fecha'] ?? now()->toDateString(),
            'estado' => EstadoSolicitud::PENDIENTE,
            'lote_importacion' => null,
        ]);

        return response()->json([
            'message' => 'Solicitud registrada.',
            'resueltoPor' => $docente->codDocente_fk,
        ], 201);
    }

    /**
     * El docente aprueba o rechaza una solicitud. Al aprobarla, el alumno
     * queda con asistencia en la modalidad de la sesión.
     */
    public function resolver(AsistenciaDocente $asistencia, SolicitudAsistenciaAlumno $solicitud, Request $request): JsonResponse
    {
        $docente = $this->sesionAutorizada($asistencia);
        $this->validarSesionModificable($asistencia);

        if ($solicitud->id_asistencia_fk !== $asistencia->id) {
            abort(404, 'La solicitud no pertenece a esta sesión.');
        }

        $datos = $request->validate([
            'estado' => ['required', 'integer', 'in:0,1,2'],
            'comentario' => ['nullable', 'string', 'max:255'],
        ]);

        if ($solicitud->estado->value === (int) $datos['estado']) {
            return response()->json([
                'message' => 'La solicitud ya estaba en ese estado.',
            ], 422);
        }

        $aprobada = (int) $datos['estado'] === EstadoSolicitud::APROBADA->value;

        DB::transaction(function () use ($solicitud, $datos, $aprobada, $docente, $asistencia) {
            $solicitud->update([
                'estado' => $datos['estado'],
                'comentario_resolucion' => $datos['comentario'] ?? null,
                'resuelto_por' => $docente->codDocente_fk,
                'fecha_resolucion' => now(),
            ]);

            if (! $aprobada) {
                return;
            }

            // La aprobación solo altera la modalidad que corresponde a la sesión.
            $campo = $asistencia->es_virtual ? 'actVirtual' : 'actFisica';
            $registro = AlumnoDato::firstOrNew(['codAlumno_fk' => $solicitud->codAlumno_fk]);
            $anterior = $registro->exists ? (bool) $registro->{$campo} : null;

            if ($anterior === true) {
                return;
            }

            $registro->{$campo} = true;

            if ($registro->isDirty()) {
                $registro->save();
            }

            AuditoriaAsistenciaAlumno::create([
                'id_asistencia_fk' => $asistencia->id,
                'codAlumno_fk' => $solicitud->codAlumno_fk,
                'campo' => $campo,
                'valor_anterior' => $anterior,
                'valor_nuevo' => true,
                'codDocente_fk' => $docente->codDocente_fk,
            ]);
        });

        return response()->json([
            'message' => $aprobada
                ? 'Solicitud aprobada. El alumno queda con asistencia en esta sesión.'
                : 'Solicitud actualizada.',
        ]);
    }

    /**
     * Importa las solicitudes desde un archivo Excel.
     */
    public function importar(AsistenciaDocente $asistencia, Request $request): JsonResponse
    {
        $this->sesionAutorizada($asistencia);
        $this->validarSesionModificable($asistencia);

        $request->validate([
            'archivo' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:2048'],
        ]);

        try {
            $import = new SolicitudesImport($asistencia);
            Excel::import($import, $request->file('archivo'));
        } catch (SolicitudImportException $e) {
            return response()->json([
                'message' => 'No se pudo procesar el archivo.',
                'errores' => $e->errores(),
            ], 422);
        }

        return response()->json([
            'message' => $import->resumen(),
            'insertadas' => $import->insertadas(),
            'actualizadas' => $import->actualizadas(),
            'ignoradas' => $import->ignoradas(),
            'errores' => $import->errores(),
        ]);
    }

    /**
     * Plantilla vacía para que el docente sepa qué columnas llenar.
     */
    public function plantilla(AsistenciaDocente $asistencia)
    {
        $this->sesionAutorizada($asistencia);

        return Excel::download(
            new SolicitudesPlantilla($asistencia),
            'Plantilla_Solicitudes_'.$asistencia->id.'.xlsx'
        );
    }

    private function validarSesionModificable(AsistenciaDocente $asistencia): void
    {
        abort_if(
            $asistencia->fechaMarcado?->gt(Carbon::today('America/Lima')),
            422,
            'No se pueden registrar solicitudes antes de la fecha de la clase.'
        );
    }

    private function esAlumnoDeLaSesion(AsistenciaDocente $asistencia, string $cod): bool
    {
        return DB::table('matriculas')
            ->where('codCurso', $asistencia->horario->codCurso)
            ->where('secCurso', $asistencia->horario->secCurso)
            ->where('semestre', $asistencia->horario->semestre)
            ->where('codAlumno_fk', $cod)
            ->exists();
    }
}
