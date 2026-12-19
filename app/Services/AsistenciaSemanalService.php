<?php

namespace App\Services;

use App\Enums\EstadoAsistencia;
use App\Models\AsistenciaDocente;
use App\Models\CalendarioAcademico;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Semestre;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Construye las ocurrencias semanales de los horarios y crea la sesión
 * persistente cuando el docente abre el detalle de una ocurrencia.
 */
class AsistenciaSemanalService
{
    private const ZONA_HORARIA = 'America/Lima';

    /** @var array<string, int> */
    private const DIAS_SEMANA = [
        'LU' => 1,
        'MA' => 2,
        'MI' => 3,
        'JU' => 4,
        'VI' => 5,
        'SA' => 6,
        'DO' => 7,
    ];

    /** @var array<int, string> */
    private const NOMBRES_DIA = [
        1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
        5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
    ];

    /**
     * Lista las clases recurrentes dentro de las semanas lectivas del semestre.
     * Si una sesión ya existe, conserva su estado y su identificador.
     *
     * @return array<int, array<string, int|string|null>>
     */
    public function ocurrencias(Docente $docente, Semestre $semestre): array
    {
        $numeroDocente = $this->numeroDocente($docente);

        if ($numeroDocente === null) {
            return [];
        }

        $horarios = Horario::query()
            ->where('codDocente', $numeroDocente)
            ->where('semestre', (int) $semestre->codPeriodo)
            ->orderBy('dia')
            ->orderBy('hora')
            ->get();

        if ($horarios->isEmpty()) {
            return [];
        }

        $bloqueos = CalendarioAcademico::query()
            ->where('codPeriodo', $semestre->codPeriodo)
            ->where(function ($consulta) {
                $consulta->where('tipo', 'F')->orWhere('lectiva', false);
            })
            ->whereNotNull('finicio')
            ->get()
            ->map(fn (CalendarioAcademico $bloqueo) => [
                'inicio' => $bloqueo->finicio->format('Y-m-d'),
                'fin' => ($bloqueo->ffinal ?? $bloqueo->finicio)->format('Y-m-d'),
            ]);

        $asistencias = AsistenciaDocente::with(['horario', 'docente'])
            ->where('codDocente_fk', $docente->codDocente_fk)
            ->whereIn('idHorario_fk', $horarios->pluck('id'))
            ->whereNotNull('fechaMarcado')
            ->whereDate('fechaMarcado', '>=', $semestre->fecInicio->format('Y-m-d'))
            ->whereDate('fechaMarcado', '<=', $semestre->fecFinal->format('Y-m-d'))
            ->get();

        $porOcurrencia = $asistencias->groupBy(
            fn (AsistenciaDocente $asistencia) => $asistencia->idHorario_fk.'|'.$asistencia->fechaMarcado->format('Y-m-d')
        );
        $usadas = [];
        $clavesGeneradas = [];
        $ocurrencias = [];
        $numeroSesion = [];
        $inicioSemestre = Carbon::parse($semestre->fecInicio->format('Y-m-d'), self::ZONA_HORARIA)->startOfDay();
        $finSemestre = Carbon::parse($semestre->fecFinal->format('Y-m-d'), self::ZONA_HORARIA)->startOfDay();

        foreach ($horarios as $horario) {
            $diaEsperado = self::DIAS_SEMANA[$horario->dia] ?? null;

            if ($diaEsperado === null) {
                continue;
            }

            // La repetición semanal cubre todo el semestre (hasta su fecha final),
            // no solo las semanas registradas: así el calendario, «Cursos de hoy»
            // y el horario docente muestran el mismo rango de fechas.
            for ($fecha = $inicioSemestre->copy(); $fecha->lte($finSemestre); $fecha->addDay()) {
                if ($fecha->dayOfWeekIso !== $diaEsperado) {
                    continue;
                }

                $fechaClave = $fecha->format('Y-m-d');

                $estaBloqueada = $bloqueos->contains(
                    fn (array $rango) => $fechaClave >= $rango['inicio'] && $fechaClave <= $rango['fin']
                );

                if ($estaBloqueada) {
                    continue;
                }

                $clave = $horario->id.'|'.$fechaClave;

                if (isset($clavesGeneradas[$clave])) {
                    continue;
                }
                $clavesGeneradas[$clave] = true;

                $asistencia = $porOcurrencia->get($clave)?->first();
                $numeroSesion[$horario->id] = ($numeroSesion[$horario->id] ?? 0) + 1;

                if ($asistencia) {
                    $usadas[$asistencia->id] = true;
                }

                $ocurrencias[] = $this->formatearOcurrencia(
                    $horario,
                    $fechaClave,
                    $numeroSesion[$horario->id],
                    $asistencia,
                    trim($docente->apePaterno.' '.$docente->apeMaterno.', '.$docente->nombres),
                );
            }
        }

        // Las sesiones que no coinciden con la repetición semanal pueden ser
        // recuperaciones u otros cambios de fecha: no se descartan del calendario.
        foreach ($asistencias as $asistencia) {
            if (isset($usadas[$asistencia->id]) || ! $asistencia->horario) {
                continue;
            }

            $fechaClave = $asistencia->fechaMarcado->format('Y-m-d');
            $ocurrencias[] = $this->formatearOcurrencia(
                $asistencia->horario,
                $fechaClave,
                1,
                $asistencia,
                trim($docente->apePaterno.' '.$docente->apeMaterno.', '.$docente->nombres),
                'asistencia',
            );
        }

        usort($ocurrencias, fn (array $a, array $b) => [$a['fecha'], $a['inicio'], $a['idHorario']] <=> [$b['fecha'], $b['inicio'], $b['idHorario']]);

        return $ocurrencias;
    }

    /**
     * Busca o crea la sesión de una ocurrencia. El horario se bloquea dentro
     * de la transacción para que dos aperturas simultáneas no dupliquen filas.
     */
    public function asegurarSesion(Docente $docente, int $idHorario, string $fechaTexto): AsistenciaDocente
    {
        $numeroDocente = $this->numeroDocente($docente);

        abort_if($numeroDocente === null, 403, 'El código del docente no es válido.');

        $semestre = Semestre::where('periodoActual', true)->first();
        abort_unless($semestre, 422, 'No hay un semestre activo.');

        return DB::transaction(function () use ($docente, $numeroDocente, $semestre, $idHorario, $fechaTexto): AsistenciaDocente {
            $horario = Horario::query()
                ->whereKey($idHorario)
                ->where('codDocente', $numeroDocente)
                ->where('semestre', (int) $semestre->codPeriodo)
                ->lockForUpdate()
                ->firstOrFail();

            $fecha = Carbon::createFromFormat('!Y-m-d', $fechaTexto, self::ZONA_HORARIA);
            $inicioSemestre = Carbon::parse($semestre->fecInicio->format('Y-m-d'), self::ZONA_HORARIA)->startOfDay();
            $finSemestre = Carbon::parse($semestre->fecFinal->format('Y-m-d'), self::ZONA_HORARIA)->startOfDay();
            abort_unless($fecha->betweenIncluded($inicioSemestre, $finSemestre), 422, 'La fecha está fuera del semestre activo.');

            $diaEsperado = self::DIAS_SEMANA[$horario->dia] ?? null;
            abort_unless($diaEsperado === $fecha->dayOfWeekIso, 422, 'La fecha no coincide con el día semanal del curso.');

            $semana = CalendarioAcademico::query()
                ->where('codPeriodo', $semestre->codPeriodo)
                ->where('lectiva', true)
                ->where('tipo', '!=', 'F')
                ->whereDate('finicio', '<=', $fecha->toDateString())
                ->whereDate('ffinal', '>=', $fecha->toDateString())
                ->first();

            $esFeriado = CalendarioAcademico::query()
                ->where('codPeriodo', $semestre->codPeriodo)
                ->where('tipo', 'F')
                ->whereDate('finicio', '<=', $fecha->toDateString())
                ->whereDate('ffinal', '>=', $fecha->toDateString())
                ->exists();
            abort_if($esFeriado, 422, 'No se puede crear una sesión en un día feriado.');

            $esNoLectivo = CalendarioAcademico::query()
                ->where('codPeriodo', $semestre->codPeriodo)
                ->where('lectiva', false)
                ->where('tipo', '!=', 'F')
                ->whereDate('finicio', '<=', $fecha->toDateString())
                ->whereDate('ffinal', '>=', $fecha->toDateString())
                ->exists();
            abort_if($esNoLectivo, 422, 'La fecha no corresponde a una semana lectiva.');

            $asistencia = AsistenciaDocente::query()
                ->where('idHorario_fk', $horario->id)
                ->whereDate('fechaMarcado', $fecha->toDateString())
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if ($asistencia) {
                return $asistencia;
            }

            return AsistenciaDocente::create([
                'idHorario_fk' => $horario->id,
                'codDocente_fk' => $docente->codDocente_fk,
                'codAcceso_fk' => $docente->codDocente_fk,
                'fechaMarcado' => $fecha->toDateString(),
                'estado' => EstadoAsistencia::GENERADO,
                'estado_acta' => 0,
                'es_virtual' => $horario->codAula === 'VIRTUAL',
                'semana_id' => $semana?->id,
                'turno' => $this->horaInicio($horario->hora) < 12 ? 'M' : 'T',
            ]);
        });
    }

    /** @return array<string, int|string|null> */
    private function formatearOcurrencia(
        Horario $horario,
        string $fecha,
        int $numeroSesion,
        ?AsistenciaDocente $asistencia,
        string $nombreDocente,
        string $tipo = 'horario',
    ): array {
        $inicio = $this->horaInicio($horario->hora);
        $fin = $this->horaFin($horario->hora);
        $diaNumero = Carbon::parse($fecha, self::ZONA_HORARIA)->dayOfWeekIso;
        $horaMarcacion = $asistencia?->horEntrada?->format('H:i') ?? '-';
        $horaSalida = $asistencia?->horSalida?->format('H:i') ?? '-';

        return [
            'id' => $asistencia?->id,
            'idHorario' => $horario->id,
            'fecha' => $fecha,
            'idEvento' => $tipo.'-'.$horario->id.'-'.$fecha.'-'.($asistencia?->id ?? 'programada'),
            'title' => $horario->codCurso.' - '.$horario->nomCurso,
            'curso' => $horario->codCurso.' - '.$horario->nomCurso,
            'hrClase' => sprintf('%02d:00 - %02d:00', $inicio, $fin),
            'hrMarcacion' => $horaMarcacion,
            'hrSalida' => $horaSalida,
            'estado' => $asistencia ? $this->estadoTexto($asistencia->estado) : 'PROGRAMADA',
            'sesion' => $numeroSesion,
            'docente' => $nombreDocente !== '' ? $nombreDocente : 'SIN REGISTRO',
            'dia' => self::NOMBRES_DIA[$diaNumero],
            'tema' => $asistencia?->tema ?? '-',
            'aula' => $horario->codAula,
            'inicio' => sprintf('%02d:00:00', $inicio),
            'fin' => sprintf('%02d:00:00', $fin),
            'start' => $fecha.'T'.sprintf('%02d:00:00', $inicio),
            'end' => $fecha.'T'.sprintf('%02d:00:00', $fin),
            'className' => $asistencia ? 'fc-event-asistencia' : 'fc-event-programada',
            'tipo' => $tipo,
        ];
    }

    private function numeroDocente(Docente $docente): ?int
    {
        $codigo = (string) $docente->codDocente_fk;
        $numero = strlen($codigo) > 1 ? substr($codigo, 1) : '';

        return ctype_digit($numero) ? (int) $numero : null;
    }

    private function horaInicio(string $hora): int
    {
        $partes = preg_split('/\s*-\s*/', trim($hora)) ?: [];

        return max(0, min(23, (int) ($partes[0] ?? 0)));
    }

    private function horaFin(string $hora): int
    {
        $partes = preg_split('/\s*-\s*/', trim($hora)) ?: [];

        return max(0, min(23, (int) ($partes[1] ?? $this->horaInicio($hora))));
    }

    private function estadoTexto(EstadoAsistencia $estado): string
    {
        return match ($estado) {
            EstadoAsistencia::PUNTUAL => 'PUNTUAL',
            EstadoAsistencia::TARDANZA => 'TARDANZA',
            EstadoAsistencia::FALTA => 'INASISTENCIA',
            EstadoAsistencia::GENERADO => 'PROGRAMADA',
            EstadoAsistencia::ELIMINADO, EstadoAsistencia::DESESTIMADO => 'NO APLICA',
            EstadoAsistencia::VERIFICACION => 'EN CAMBIO',
        };
    }
}
