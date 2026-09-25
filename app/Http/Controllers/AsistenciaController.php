<?php

namespace App\Http\Controllers;

use App\Enums\EstadoAsistencia;
use App\Models\Alumno;
use App\Models\AsistenciaDocente;
use App\Models\CalendarioAcademico;
use App\Models\Docente;
use App\Models\Matricula;
use App\Models\Semestre;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class AsistenciaController extends Controller
{
    public function index(): View
    {
        return view('asistencia.docente');
    }

    public function datos(): JsonResponse
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return response()->json(['cursosHoy' => [], 'alumnos' => [], 'eventos' => []]);
        }

        $semestre = Semestre::where('periodoActual', true)->first();

        if (! $semestre) {
            return response()->json(['cursosHoy' => [], 'alumnos' => [], 'eventos' => []]);
        }

        $asistencias = AsistenciaDocente::with('horario', 'docente')
            ->where('codDocente_fk', $docente->codDocente_fk)
            ->whereHas('horario', fn ($q) => $q->where('semestre', (int) $semestre->codPeriodo))
            ->orderBy('fechaMarcado')
            ->orderBy('horEntrada')
            ->get();

        // Para la lista diaria usamos solo la semana más reciente con marcaciones
        $semanaActiva = $asistencias;
        $ultimaFecha = $asistencias->max('fechaMarcado');
        if ($ultimaFecha && $asistencias->isNotEmpty()) {
            $inicioSemana = $ultimaFecha->copy()->startOfWeek(Carbon::MONDAY);
            $finSemana = $ultimaFecha->copy()->endOfWeek(Carbon::SUNDAY);
            $semanaActiva = $asistencias->reject(fn (AsistenciaDocente $a) => $a->fechaMarcado->lt($inicioSemana) || $a->fechaMarcado->gt($finSemana));
        }

        $diasMap = ['LU' => 'Lunes', 'MA' => 'Martes', 'MI' => 'Miercoles', 'JU' => 'Jueves', 'VI' => 'Viernes', 'SA' => 'Sabado', 'DO' => 'Domingo'];

        $sesion = [];
        $cursosHoy = $semanaActiva->map(function (AsistenciaDocente $a) use (&$sesion, $diasMap) {
            $horario = $a->horario;
            $clave = $horario->codCurso.'-'.$horario->secCurso.'-'.$a->fechaMarcado->isoFormat('YYYY-MM-DD');
            $sesion[$clave] = ($sesion[$clave] ?? 0) + 1;

            return [
                'id' => $a->id,
                'curso' => $horario->codCurso.' - '.$horario->nomCurso,
                'hrClase' => $this->formatearHora($horario->hora),
                'hrMarcacion' => $a->horEntrada?->format('H:i') ?? '-',
                'estado' => $this->estadoTexto($a->estado),
                'sesion' => $sesion[$clave],
                'docente' => $a->docente ? trim($a->docente->apePaterno.' '.$a->docente->apeMaterno.', '.$a->docente->nombres) : '-',
                'dia' => $diasMap[$horario->dia] ?? $horario->dia,
                'tema' => $a->tema ?? '-',
            ];
        })->values();

        $alumnos = $this->alumnosSemestre((int) $semestre->codPeriodo, $docente);

        $eventos = $asistencias->map(fn (AsistenciaDocente $a) => [
            'title' => $a->horario->codCurso.' - '.$a->horario->nomCurso,
            'start' => $a->fechaMarcado->format('Y-m-d').'T'.$a->horEntrada?->format('H:i:s'),
            'end' => $a->fechaMarcado->format('Y-m-d').'T'.$a->horSalida?->format('H:i:s'),
            'className' => 'fc-event-asistencia',
            'tipo' => 'asistencia',
        ])->values();

        $feriados = CalendarioAcademico::where('codPeriodo', $semestre->codPeriodo)
            ->where('tipo', 'F')
            ->get()
            ->map(fn (CalendarioAcademico $c) => [
                'title' => $c->nombre_semana,
                'start' => $c->finicio->format('Y-m-d'),
                'className' => 'fc-event-feriado',
                'tipo' => 'feriado',
            ]);

        return response()->json([
            'cursosHoy' => $cursosHoy,
            'alumnos' => $alumnos,
            'eventos' => $eventos->merge($feriados),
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
