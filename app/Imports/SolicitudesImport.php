<?php

namespace App\Imports;

use App\Enums\EstadoSolicitud;
use App\Models\AsistenciaDocente;
use App\Models\Docente;
use App\Models\SolicitudAsistenciaAlumno;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

/**
 * Importa solicitudes de justificación desde Excel/CSV.
 *
 * El archivo debe traer las columnas: CODIGO, TIPO, MOTIVO, DESCRIPCION, FECHA.
 * Se ignoran (con aviso) los códigos que no están matriculados en la sección de
 * la sesión, de modo que un archivo con alumnos de otra sección no ensucia la
 * sesión. Reimportar el mismo archivo actualiza en vez de duplicar.
 */
class SolicitudesImport implements ToCollection, WithHeadingRow
{
    private const TIPOS = [
        'INASISTENCIA' => 0,
        'F' => 0,
        'FALTA' => 0,
        'TARDANZA' => 1,
        'T' => 1,
        'TARDE' => 1,
    ];

    private int $insertadas = 0;

    private int $actualizadas = 0;

    /** @var array<int, string> */
    private array $errores = [];

    private string $lote;

    public function __construct(private readonly AsistenciaDocente $asistencia)
    {
        $this->lote = 'LOTE-'.now()->format('Ymd-His');
    }

    public function collection(Collection $rows): void
    {
        // Alumnos válidamente matriculados en la sección de esta sesión.
        $matriculados = DB::table('matriculas')
            ->where('codCurso', $this->asistencia->horario->codCurso)
            ->where('secCurso', $this->asistencia->horario->secCurso)
            ->where('semestre', $this->asistencia->horario->semestre)
            ->pluck('codAlumno_fk')
            ->flip();

        $docente = Docente::where('codDocente_fk', $this->asistencia->codDocente_fk)->first();
        $fila = 2; // la 1 es el encabezado

        DB::transaction(function () use ($rows, $matriculados, $docente, &$fila) {
            foreach ($rows as $row) {
                $fila++;
                $cod = trim((string) ($row['codigo'] ?? $row['cod'] ?? ''));

                if ($cod === '') {
                    continue;
                }

                if (! $matriculados->has($cod)) {
                    $this->errores[] = "Fila {$fila}: el código {$cod} no está matriculado en esta sección (se omite).";

                    continue;
                }

                $tipo = $this->normalizarTipo((string) ($row['tipo'] ?? ''));

                if ($tipo === null) {
                    $this->errores[] = "Fila {$fila}: tipo '{$row['tipo']}' no válido, use INASISTENCIA o TARDANZA (se omite).";

                    continue;
                }

                $motivo = trim((string) ($row['motivo'] ?? ''));

                if ($motivo === '') {
                    $this->errores[] = "Fila {$fila}: el motivo está vacío (se omite).";

                    continue;
                }

                $fecha = $this->normalizarFecha($row['fecha'] ?? null);
                $existente = SolicitudAsistenciaAlumno::where('id_asistencia_fk', $this->asistencia->id)
                    ->where('codAlumno_fk', $cod)
                    ->where('tipo', $tipo)
                    ->first();

                $descripcion = trim((string) ($row['descripcion'] ?? '')) ?: null;
                $estado = $this->normalizarEstado($row['estado'] ?? null);

                if ($existente) {
                    // Sólo se actualizan los datos de la solicitud; el estado que
                    // ya resolvió el docente no se pisa con una reimportación.
                    $existente->update([
                        'motivo' => mb_substr($motivo, 0, 150),
                        'descripcion' => $descripcion,
                        'fecha_solicitud' => $fecha,
                        'lote_importacion' => $this->lote,
                    ]);

                    if ($estado !== null && $existente->estado !== $estado) {
                        $existente->update([
                            'estado' => $estado,
                            'resuelto_por' => $docente?->codDocente_fk,
                            'fecha_resolucion' => now(),
                        ]);
                    }

                    $this->actualizadas++;

                    continue;
                }

                SolicitudAsistenciaAlumno::create([
                    'id_asistencia_fk' => $this->asistencia->id,
                    'codAlumno_fk' => $cod,
                    'tipo' => $tipo,
                    'motivo' => mb_substr($motivo, 0, 150),
                    'descripcion' => $descripcion,
                    'fecha_solicitud' => $fecha,
                    'estado' => $estado ?? EstadoSolicitud::PENDIENTE,
                    'resuelto_por' => $estado !== null ? $docente?->codDocente_fk : null,
                    'fecha_resolucion' => $estado !== null ? now() : null,
                    'lote_importacion' => $this->lote,
                ]);

                $this->insertadas++;
            }
        });
    }

    public function insertadas(): int
    {
        return $this->insertadas;
    }

    public function actualizadas(): int
    {
        return $this->actualizadas;
    }

    /**
     * Filas omitidas por no pertenecer a la sección o estar incompletas.
     */
    public function ignoradas(): int
    {
        return count($this->errores);
    }

    public function errores(): array
    {
        return $this->errores;
    }

    public function resumen(): string
    {
        $partes = [];

        if ($this->insertadas > 0) {
            $partes[] = $this->insertadas.' nueva(s)';
        }

        if ($this->actualizadas > 0) {
            $partes[] = $this->actualizadas.' actualizada(s)';
        }

        if ($this->errores !== []) {
            $partes[] = count($this->errores).' omitida(s)';
        }

        return 'Importación completada'.($partes ? ': '.implode(', ', $partes) : ': sin cambios.');
    }

    private function normalizarTipo(string $valor): ?int
    {
        $clave = mb_strtoupper(trim($valor));

        return self::TIPOS[$clave] ?? null;
    }

    private function normalizarEstado(mixed $valor): ?EstadoSolicitud
    {
        if ($valor === null || trim((string) $valor) === '') {
            return null;
        }

        return match (mb_strtoupper(trim((string) $valor))) {
            'PENDIENTE' => EstadoSolicitud::PENDIENTE,
            'APROBADA', 'APROBADO' => EstadoSolicitud::APROBADA,
            'RECHAZADA', 'RECHAZADO' => EstadoSolicitud::RECHAZADA,
            default => null,
        };
    }

    private function normalizarFecha(mixed $valor): Carbon
    {
        if ($valor === null || trim((string) $valor) === '') {
            return Carbon::today();
        }

        if (is_numeric($valor)) {
            return Carbon::instance(Date::excelToDateTimeObject((float) $valor));
        }

        try {
            return Carbon::parse(trim((string) $valor));
        } catch (\Throwable) {
            return Carbon::today();
        }
    }
}
