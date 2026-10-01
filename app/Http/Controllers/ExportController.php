<?php

namespace App\Http\Controllers;

use App\Enums\EstadoAsistencia;
use App\Exports\ExportTabla;
use App\Models\AsistenciaDocente;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Matricula;
use App\Models\Semestre;
use Barryvdh\DomPDF\Facade\Pdf as Dompdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Descargas reales (PDF con DOMPDF y Excel con Maatwebsite).
 * Las exportaciones se generan desde la base de datos y quedan filtradas
 * por el docente autenticado, igual que las vistas del módulo.
 */
class ExportController extends Controller
{
    private function docenteAutenticado(): ?Docente
    {
        $user = auth()->user();

        if (! $user) {
            return null;
        }

        return Docente::where('codDocente_fk', $user->codAcceso)->first();
    }

    private function cabecerasHorario(): array
    {
        return ['COD', 'CURSO', 'SEC', 'AULA', 'CÓD DOCENTE', 'DOCENTE', 'T/P', 'HORA', 'DÍA', 'SEMESTRE'];
    }

    private function filasHorario(): array
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return [];
        }

        $query = Horario::where('docente', trim($docente->apePaterno.' '.$docente->apeMaterno.', '.$docente->nombres));

        if (request()->filled('semestre')) {
            $query->where('semestre', request()->integer('semestre'));
        }

        return $query->orderBy('semestre')->orderBy('dia')->orderBy('hora')
            ->get()
            ->map(fn (Horario $h) => [
                $h->codCurso, $h->nomCurso, $h->secCurso, $h->codAula, $h->codDocente,
                $h->docente, $h->teopra, $h->hora, $h->dia, $h->semestre,
            ])
            ->all();
    }

    private function cabecerasAsistencia(): array
    {
        return ['ID', 'CURSO', 'HR CLASE', 'HR MARCACIÓN', 'ESTADO', 'SESIÓN', 'DOCENTE', 'DÍA', 'TEMA'];
    }

    private function filasAsistencia(): array
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return [];
        }

        $semestre = Semestre::where('periodoActual', true)->first();

        if (! $semestre) {
            return [];
        }

        $asistencias = AsistenciaDocente::with('horario', 'docente')
            ->where('codDocente_fk', $docente->codDocente_fk)
            ->whereHas('horario', fn ($q) => $q->where('semestre', (int) $semestre->codPeriodo))
            ->orderBy('fechaMarcado')
            ->orderBy('horEntrada')
            ->get();

        $ultimaFecha = $asistencias->max('fechaMarcado');

        if ($ultimaFecha && $asistencias->isNotEmpty()) {
            $inicioSemana = $ultimaFecha->copy()->startOfWeek(Carbon::MONDAY);
            $finSemana = $ultimaFecha->copy()->endOfWeek(Carbon::SUNDAY);
            $asistencias = $asistencias->reject(fn (AsistenciaDocente $a) => $a->fechaMarcado->lt($inicioSemana) || $a->fechaMarcado->gt($finSemana));
        }

        $diasMap = ['LU' => 'Lunes', 'MA' => 'Martes', 'MI' => 'Miercoles', 'JU' => 'Jueves', 'VI' => 'Viernes', 'SA' => 'Sabado', 'DO' => 'Domingo'];

        $sesion = [];

        return $asistencias
            ->map(function (AsistenciaDocente $a) use (&$sesion, $diasMap) {
                $horario = $a->horario;
                $clave = $horario->codCurso.'-'.$horario->secCurso.'-'.$a->fechaMarcado->isoFormat('YYYY-MM-DD');
                $sesion[$clave] = ($sesion[$clave] ?? 0) + 1;

                return [
                    $a->id,
                    $horario->codCurso.' - '.$horario->nomCurso,
                    $this->formatearHora($horario->hora),
                    $a->horEntrada?->format('H:i') ?? '-',
                    $this->estadoTexto($a->estado),
                    $sesion[$clave],
                    $a->docente ? trim($a->docente->apePaterno.' '.$a->docente->apeMaterno.', '.$a->docente->nombres) : '-',
                    $diasMap[$horario->dia] ?? $horario->dia,
                    $a->tema ?? '-',
                ];
            })
            ->values()
            ->all();
    }

    private function cabecerasInformacion(): array
    {
        return ['ID', 'TIPO', 'PAÍS', 'UNIVERSIDAD', 'ESPECIALIDAD', 'F. INICIO', 'F. FIN', 'GRADO', 'DOCUMENTO', 'OBSERVACIÓN'];
    }

    private function filasInformacion(): array
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return [];
        }

        return $docente->formaciones()->orderBy('id')
            ->get()
            ->map(fn ($f) => [
                $f->id, $f->tipo, $f->pais, $f->universidad, $f->especialidad,
                $f->fechaInicio, $f->fechaFinal, $f->grado, $f->documento, $f->observacion,
            ])
            ->all();
    }

    /** PDF — Horario Docente */
    public function horarioPdf(): Response
    {
        $pdf = Dompdf::loadView('exportaciones.pdf.tabla', [
            'titulo' => 'Horario Docente',
            'subtitulo' => 'Semestre Académico '.now()->year,
            'cabeceras' => $this->cabecerasHorario(),
            'filas' => $this->filasHorario(),
        ]);

        return $pdf->download('Horario_Docente.pdf');
    }

    /** PDF — Asistencia Docente */
    public function asistenciaPdf(): Response
    {
        $pdf = Dompdf::loadView('exportaciones.pdf.tabla', [
            'titulo' => 'Asistencia Docente',
            'subtitulo' => 'Marcaciones de la semana',
            'cabeceras' => $this->cabecerasAsistencia(),
            'filas' => $this->filasAsistencia(),
        ]);

        return $pdf->download('Asistencia_Docente.pdf');
    }

    /** PDF — Información Docente (Formación Profesional) */
    public function informacionPdf(): Response
    {
        $pdf = Dompdf::loadView('exportaciones.pdf.tabla', [
            'titulo' => 'Información Docente',
            'subtitulo' => 'Formación Profesional',
            'cabeceras' => $this->cabecerasInformacion(),
            'filas' => $this->filasInformacion(),
        ]);

        return $pdf->download('Informacion_Docente_Formacion.pdf');
    }

    /** Excel — Horario Docente */
    public function horarioExcel(): BinaryFileResponse
    {
        return Excel::download(
            new ExportTabla('Horario Docente', $this->cabecerasHorario(), $this->filasHorario()),
            'Horario_Docente.xlsx'
        );
    }

    /** Excel — Asistencia Docente */
    public function asistenciaExcel(): BinaryFileResponse
    {
        return Excel::download(
            new ExportTabla('Asistencia Docente', $this->cabecerasAsistencia(), $this->filasAsistencia()),
            'Asistencia_Docente.xlsx'
        );
    }

    /** Excel — Información Docente (Formación Profesional) */
    public function informacionExcel(): BinaryFileResponse
    {
        return Excel::download(
            new ExportTabla('Información Docente (Formación)', $this->cabecerasInformacion(), $this->filasInformacion()),
            'Informacion_Docente_Formacion.xlsx'
        );
    }

    /** PDF — Acta física de una sesión (lista de alumnos para firma) */
    public function actaPdf(AsistenciaDocente $asistencia): Response|JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente || $asistencia->codDocente_fk !== $docente->codDocente_fk) {
            return response()->json(['message' => 'No autorizado para ver esta sesión.'], 403);
        }

        $asistencia->loadMissing(['horario', 'docente']);
        $horario = $asistencia->horario;

        if (! $horario) {
            return response()->json(['message' => 'La sesión no tiene un horario asociado.'], 422);
        }

        $alumnos = Matricula::with('alumno.datos')
            ->where('codCurso', $horario->codCurso)
            ->where('secCurso', $horario->secCurso)
            ->where('semestre', $horario->semestre)
            ->get()
            ->map(function (Matricula $m) use ($asistencia) {
                $alumno = $m->alumno;
                $datos = $alumno?->datos;
                $asistio = $asistencia->es_virtual ? $datos?->actVirtual : $datos?->actFisica;

                return [
                    'nombres' => $alumno
                        ? trim($alumno->apePaterno.' '.$alumno->apeMaterno).', '.$alumno->nombres
                        : 'ALUMNO SIN REGISTRO',
                    'cod' => $m->codAlumno_fk,
                    'estado' => is_null($asistio) ? '' : ($asistio ? 'P' : 'F'),
                ];
            })
            ->sortBy('nombres')
            ->values()
            ->all();

        $previas = AsistenciaDocente::where('idHorario_fk', $asistencia->idHorario_fk)
            ->whereDate('fechaMarcado', '<=', $asistencia->fechaMarcado)
            ->count();

        $pdf = Dompdf::loadView('exportaciones.pdf.acta', [
            'institucion' => 'Universidad Nacional de Educación Enrique Guzmán y Valle',
            'facultad' => 'Facultad de Ciencias',
            'departamento' => 'Departamento Académico',
            'sesion' => [
                'numero' => max(1, $previas),
                'fecha' => $asistencia->fechaMarcado?->format('d/m/Y'),
                'fechaTexto' => $asistencia->fechaMarcado?->locale('es')->isoFormat('dddd D [de] MMMM [de] Y'),
                'modalidad' => $asistencia->es_virtual ? 'VIRTUAL' : 'PRESENCIAL',
            ],
            'curso' => [
                'codigo' => $horario->codCurso,
                'nombre' => $horario->nomCurso,
                'seccion' => $horario->secCurso,
                'aula' => $horario->codAula,
                'tipo' => $horario->teopra,
                'semestre' => $horario->semestre,
                'hora' => $this->formatearHora($horario->hora),
            ],
            'docente' => $asistencia->docente
                ? trim($asistencia->docente->apePaterno.' '.$asistencia->docente->apeMaterno.', '.$asistencia->docente->nombres)
                : '-',
            'tema' => $asistencia->tema ?: '-',
            'alumnos' => $alumnos,
        ]);

        $nombre = 'Acta_'.$horario->codCurso.'_'.$horario->secCurso.'_S'.max(1, $previas).'.pdf';

        return $pdf->download($nombre);
    }

    private function formatearHora(string $hora): string
    {
        $partes = explode('-', $hora);

        return sprintf('%02d:00 - %02d:00', (int) $partes[0], (int) ($partes[1] ?? 0));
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
