<?php

namespace App\Http\Controllers;

use App\Enums\EstadoAsistencia;
use App\Models\Alumno;
use App\Models\AlumnoDato;
use App\Models\AsistenciaDocente;
use App\Models\AuditoriaAsistenciaAlumno;
use App\Models\CalendarioAcademico;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Matricula;
use App\Models\Semestre;
use App\Services\AsistenciaSemanalService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    public function index(): View
    {
        return view('asistencia.docente');
    }

    public function datos(AsistenciaSemanalService $asistenciaSemanal): JsonResponse
    {
        $docente = $this->docenteAutenticado();
        $fechaHoy = Carbon::now('America/Lima')->toDateString();
        $diaHoy = Carbon::parse($fechaHoy, 'America/Lima')->locale('es')->isoFormat('dddd');

        if (! $docente) {
            return response()->json(['cursosHoy' => [], 'alumnos' => [], 'eventos' => [], 'fechaHoy' => $fechaHoy, 'diaHoy' => $diaHoy]);
        }

        $semestre = Semestre::where('periodoActual', true)->first();

        if (! $semestre) {
            return response()->json(['cursosHoy' => [], 'alumnos' => [], 'eventos' => [], 'fechaHoy' => $fechaHoy, 'diaHoy' => $diaHoy]);
        }

        $ocurrencias = collect($asistenciaSemanal->ocurrencias($docente, $semestre));
        $cursosHoy = $ocurrencias->where('fecha', $fechaHoy)->values();
        $alumnos = $this->alumnosSemestre((int) $semestre->codPeriodo, $docente);

        $eventos = $ocurrencias->map(fn (array $ocurrencia) => [
            'id' => $ocurrencia['idEvento'],
            'title' => $ocurrencia['title'],
            'start' => $ocurrencia['start'],
            'end' => $ocurrencia['end'],
            'className' => $ocurrencia['className'],
            'tipo' => $ocurrencia['tipo'],
            'asistenciaId' => $ocurrencia['id'],
            'idHorario' => $ocurrencia['idHorario'],
            'fecha' => $ocurrencia['fecha'],
            'sesion' => $ocurrencia['sesion'],
            'docente' => $ocurrencia['docente'],
            'dia' => $ocurrencia['dia'],
            'hora' => $ocurrencia['hrClase'],
            'hrmarcacion' => $ocurrencia['hrMarcacion'],
            'hrSalida' => $ocurrencia['hrSalida'],
            'curso' => $ocurrencia['curso'],
            'tema' => $ocurrencia['tema'],
        ]);

        $feriados = CalendarioAcademico::where('codPeriodo', $semestre->codPeriodo)
            ->where('tipo', 'F')
            ->whereNotNull('finicio')
            ->get()
            ->map(fn (CalendarioAcademico $calendario) => [
                'id' => 'feriado-'.$calendario->id,
                'title' => $calendario->nombre_semana,
                'start' => $calendario->finicio->format('Y-m-d'),
                'allDay' => true,
                'className' => 'fc-event-feriado',
                'tipo' => 'feriado',
            ]);

        return response()->json([
            'cursosHoy' => $cursosHoy,
            'alumnos' => $alumnos,
            'eventos' => $eventos->merge($feriados)->values(),
            'fechaHoy' => $fechaHoy,
            'diaHoy' => $diaHoy,
        ]);
    }

    /**
     * Crea de forma idempotente la sesión de una clase que aún no tiene registro.
     */
    public function asegurarSesion(Request $request, AsistenciaSemanalService $asistenciaSemanal): JsonResponse
    {
        $datos = $request->validate([
            'idHorario' => ['required', 'integer', 'min:1'],
            'fecha' => ['required', 'date_format:Y-m-d'],
        ]);
        $docente = $this->docenteAutenticado();

        abort_unless($docente, 403, 'No se encontró el docente autenticado.');

        $asistencia = $asistenciaSemanal->asegurarSesion($docente, (int) $datos['idHorario'], $datos['fecha']);
        $horario = $asistencia->horario()->firstOrFail();

        return response()->json([
            'id' => $asistencia->id,
            'fecha' => $asistencia->fechaMarcado?->format('Y-m-d'),
            'sesion' => $this->numeroSesion($asistencia, $horario),
            'docente' => $this->nombreDocente($asistencia),
            'dia' => Carbon::parse($datos['fecha'], 'America/Lima')->locale('es')->isoFormat('dddd'),
            'hora' => $this->formatearHora($horario->hora),
            'hrmarcacion' => $asistencia->horEntrada?->format('H:i') ?? '-',
            'hrSalida' => $asistencia->horSalida?->format('H:i') ?? '-',
            'curso' => $horario->codCurso.' - '.$horario->nomCurso,
            'tema' => $asistencia->tema ?? '-',
            'estado' => $this->estadoTexto($asistencia->estado),
        ]);
    }

    /**
     * Lista de alumnos matriculados en el semestre (para el detalle de asistencia).
     */
    private function alumnosSemestre(int $semestre, ?Docente $docente): array
    {
        $codigos = Matricula::where('semestre', $semestre)->pluck('codAlumno_fk')->unique();

        $responsable = $docente ? strtoupper($docente->apePaterno) : 'SIN REGISTRO';

        return Alumno::whereIn('codAlumno_fk', $codigos)
            ->orderBy('apePaterno')
            ->with([
                'matriculas' => fn ($q) => $q->where('semestre', $semestre),
                'datos',
            ])
            ->get()
            ->map(fn (Alumno $a) => [
                'cod' => $a->codAlumno_fk,
                'nombres' => trim($a->apePaterno.' '.$a->apeMaterno).', '.$a->nombres,
                'sec' => $a->matriculas->first()?->secCurso ?? '-',
                'responsable' => $responsable,
                'actFisica' => $a->datos?->actFisica,
                'actVirtual' => $a->datos?->actVirtual,
            ])
            ->values()
            ->all();
    }

    /**
     * Acta física de una sesión: encabezado + alumnos matriculados en esa
     * sección. A diferencia de `alumnosSemestre()`, aquí la lista corresponde
     * al curso y sección concretos del horario de la sesión.
     */
    public function acta(AsistenciaDocente $asistencia): JsonResponse
    {
        $this->sesionAutorizada($asistencia);

        $esVirtual = (bool) $asistencia->es_virtual;
        $horario = $asistencia->horario;

        $alumnos = array_map(
            fn (array $a) => [
                'cod' => $a['cod'],
                'nombres' => $a['nombres'],
                'dni' => $a['dni'],
                'estado' => $esVirtual ? ($a['actVirtual'] ? 'P' : 'F') : ($a['actFisica'] ? 'P' : 'F'),
            ],
            $this->alumnosDeSeccion($horario)
        );

        return response()->json([
            'sesion' => [
                'id' => $asistencia->id,
                'numero' => $this->numeroSesion($asistencia, $asistencia->horario),
                'fecha' => $asistencia->fechaMarcado?->format('Y-m-d'),
                'fechaTexto' => $asistencia->fechaMarcado?->locale('es')->isoFormat('dddd D [de] MMMM [de] Y'),
                'docente' => $asistencia->docente
                    ? trim($asistencia->docente->apePaterno.' '.$asistencia->docente->apeMaterno.', '.$asistencia->docente->nombres)
                    : '-',
                'curso' => $horario->codCurso,
                'nombreCurso' => $horario->nomCurso,
                'seccion' => $horario->secCurso,
                'aula' => $horario->codAula,
                'tipo' => $horario->teopra,
                'hora' => $this->formatearHora($horario->hora),
                'semestre' => $horario->semestre,
                'modalidad' => $asistencia->es_virtual ? 'VIRTUAL' : 'PRESENCIAL',
                'tema' => $asistencia->tema,
                'estadoActa' => $asistencia->estado_acta->value,
                'estadoActaTexto' => $asistencia->estado_acta->label(),
                'estadoActaBadge' => $asistencia->estado_acta->badge(),
            ],
            'alumnos' => $alumnos,
            'resumen' => [
                'total' => count($alumnos),
                'presentes' => count(array_filter($alumnos, fn ($a) => $a['estado'] === 'P')),
                'faltas' => count(array_filter($alumnos, fn ($a) => $a['estado'] === 'F')),
            ],
        ]);
    }

    /**
     * Alumnos matriculados en el curso y sección del horario indicado, con
     * sus marcas de asistencia física y virtual. Es la fuente única que usan
     * la tabla de detalle, el guardado y el acta física.
     */
    private function alumnosDeSeccion(Horario $horario): array
    {
        return Matricula::with('alumno.datos')
            ->where('codCurso', $horario->codCurso)
            ->where('secCurso', $horario->secCurso)
            ->where('semestre', $horario->semestre)
            ->distinct()
            ->get()
            ->map(function (Matricula $m) {
                $alumno = $m->alumno;

                return [
                    'cod' => $m->codAlumno_fk,
                    'nombres' => $alumno
                        ? trim($alumno->apePaterno.' '.$alumno->apeMaterno).', '.$alumno->nombres
                        : 'ALUMNO SIN REGISTRO',
                    'dni' => $alumno?->dni ?? '-',
                    'sec' => $m->secCurso,
                    'actFisica' => (bool) ($alumno?->datos?->actFisica ?? false),
                    'actVirtual' => (bool) ($alumno?->datos?->actVirtual ?? false),
                ];
            })
            ->sortBy('nombres')
            ->values()
            ->all();
    }

    /**
     * Número de sesión del curso/sección hasta la fecha de la asistencia dada.
     */
    private function numeroSesion(AsistenciaDocente $asistencia, Horario $horario): int
    {
        if (! $asistencia->fechaMarcado) {
            return 1;
        }

        $previas = AsistenciaDocente::where('idHorario_fk', $asistencia->idHorario_fk)
            ->whereDate('fechaMarcado', '<=', $asistencia->fechaMarcado)
            ->count();

        return max(1, $previas);
    }

    /**
     * Verifica que la sesión pertenezca al docente autenticado.
     * Devuelve el docente autenticado y aborta con 403/422 si no corresponde.
     */
    private function sesionAutorizada(AsistenciaDocente $asistencia): Docente
    {
        $docente = $this->docenteAutenticado();

        if (! $docente || $asistencia->codDocente_fk !== $docente->codDocente_fk) {
            abort(403, 'No autorizado para ver esta sesión.');
        }

        $asistencia->loadMissing(['horario', 'docente']);

        if (! $asistencia->horario) {
            abort(422, 'La sesión no tiene un horario asociado.');
        }

        return $docente;
    }

    /**
     * Alumnos de la sección del horario, en la forma que usa la tabla de
     * asistencia del detalle (no la lista global del semestre).
     */
    public function alumnos(AsistenciaDocente $asistencia): JsonResponse
    {
        $this->sesionAutorizada($asistencia);

        $responsable = $this->nombreDocente($asistencia);

        return response()->json([
            'alumnos' => $this->alumnosDeSeccion($asistencia->horario),
            'responsable' => $responsable,
        ]);
    }

    /**
     * Guarda la asistencia de los alumnos de la sección y registra en la
     * bitácora cada campo que realmente cambió.
     */
    public function actualizarAlumnos(AsistenciaDocente $asistencia, Request $request): JsonResponse
    {
        $docente = $this->sesionAutorizada($asistencia);

        if ($asistencia->fechaMarcado?->gt(Carbon::today('America/Lima'))) {
            return response()->json(['message' => 'No se puede registrar asistencia antes de la fecha de la clase.'], 422);
        }

        $datos = $request->validate([
            'alumnos' => ['required', 'array', 'min:1'],
            'alumnos.*.cod' => ['required', 'string', 'exists:alumnos,codAlumno_fk'],
            'alumnos.*.actFisica' => ['required', 'boolean'],
            'alumnos.*.actVirtual' => ['required', 'boolean'],
        ]);

        // Solo se aceptan alumnos matriculados en esta sección.
        $matriculados = Matricula::where('codCurso', $asistencia->horario->codCurso)
            ->where('secCurso', $asistencia->horario->secCurso)
            ->where('semestre', $asistencia->horario->semestre)
            ->pluck('codAlumno_fk')
            ->all();

        $cambios = [];

        DB::transaction(function () use ($datos, $matriculados, $asistencia, $docente, &$cambios) {
            foreach ($datos['alumnos'] as $item) {
                if (! in_array($item['cod'], $matriculados, true)) {
                    continue;
                }

                $registro = AlumnoDato::firstOrNew(['codAlumno_fk' => $item['cod']]);

                foreach (['actFisica', 'actVirtual'] as $campo) {
                    $nuevo = (bool) $item[$campo];
                    $anterior = $registro->exists ? (bool) $registro->{$campo} : null;

                    if ($anterior === $nuevo) {
                        continue;
                    }

                    $registro->{$campo} = $nuevo;

                    $cambios[] = [
                        'id_asistencia_fk' => $asistencia->id,
                        'codAlumno_fk' => $item['cod'],
                        'campo' => $campo,
                        'valor_anterior' => $anterior,
                        'valor_nuevo' => $nuevo,
                        'codDocente_fk' => $docente->codDocente_fk,
                    ];
                }

                if ($registro->isDirty()) {
                    $registro->save();
                }
            }

            foreach ($cambios as $cambio) {
                AuditoriaAsistenciaAlumno::create($cambio);
            }
        });

        return response()->json([
            'message' => $cambios === []
                ? 'No hubo cambios que registrar.'
                : 'Asistencia guardada. Se registraron '.count($cambios).' cambio(s).',
            'cambios' => count($cambios),
            'responsable' => $this->nombreDocente($asistencia),
            'alumnos' => $this->alumnosDeSeccion($asistencia->horario),
        ]);
    }

    /**
     * Bitácora de cambios de la sesión para la pestaña "Control de cambios".
     */
    public function cambios(AsistenciaDocente $asistencia): JsonResponse
    {
        $this->sesionAutorizada($asistencia);

        $cambios = AuditoriaAsistenciaAlumno::with(['alumno', 'docente'])
            ->where('id_asistencia_fk', $asistencia->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (AuditoriaAsistenciaAlumno $c) => [
                'id' => $c->id,
                'alumno' => $c->codAlumno_fk,
                'nombreAlumno' => $c->alumno
                    ? trim($c->alumno->apePaterno.' '.$c->alumno->apeMaterno).', '.$c->alumno->nombres
                    : 'ALUMNO SIN REGISTRO',
                'campo' => $c->campo,
                'campoTexto' => $c->campo === 'actFisica' ? 'Act. Física' : 'Act. Virtual',
                'anterior' => $c->valor_anterior,
                'nuevo' => $c->valor_nuevo,
                'responsable' => $c->docente
                    ? trim($c->docente->apePaterno.' '.$c->docente->apeMaterno.', '.$c->docente->nombres)
                    : $c->codDocente_fk,
                'fecha' => $c->created_at?->timezone('America/Lima')->format('d/m/Y H:i'),
            ]);

        return response()->json(['cambios' => $cambios, 'total' => $cambios->count()]);
    }

    private function nombreDocente(AsistenciaDocente $asistencia): string
    {
        return $asistencia->docente
            ? trim($asistencia->docente->apePaterno.' '.$asistencia->docente->apeMaterno.', '.$asistencia->docente->nombres)
            : 'SIN REGISTRO';
    }

    private function formatearHora(string $hora): string
    {
        $partes = explode('-', $hora);

        return sprintf('%02d:00 - %02d:00', (int) $partes[0], (int) ($partes[1] ?? 0));
    }

    private function docenteAutenticado(): ?Docente
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        return Docente::where('codDocente_fk', $user->codAcceso)
            ->first();
    }

    private function estadoTexto(EstadoAsistencia $estado): string
    {
        return match ($estado) {
            EstadoAsistencia::PUNTUAL => 'PUNTUAL',
            EstadoAsistencia::TARDANZA => 'TARDANZA',
            EstadoAsistencia::FALTA => 'INASISTENCIA',
            EstadoAsistencia::GENERADO => 'PROGRAMADA',
            EstadoAsistencia::ELIMINADO => 'NO APLICA',
            EstadoAsistencia::VERIFICACION => 'EN CAMBIO',
            EstadoAsistencia::DESESTIMADO => 'NO APLICA',
        };
    }
}
