<?php

namespace App\Http\Controllers;

use App\Enums\EstadoAsistencia;
use App\Exports\ExportTabla;
use App\Exports\InformacionDocenteExport;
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
    public const INSTITUCION = 'Universidad Nacional de Ingeniería';

    public const FACULTAD = 'Facultad de Ingeniería Mecánica';

    public const DEPARTAMENTO = 'Oficina de Estadística, Registros Académicos y Apoyo a la Enseñanza';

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

    private function numeroDocenteHorario(Docente $docente): ?int
    {
        $codigo = (string) $docente->codDocente_fk;
        $numero = strlen($codigo) > 1 ? substr($codigo, 1) : '';

        return ctype_digit($numero) ? (int) $numero : null;
    }

    private function filasHorario(): array
    {
        $docente = $this->docenteAutenticado();
        $numeroDocente = $docente ? $this->numeroDocenteHorario($docente) : null;

        if (! $docente || $numeroDocente === null) {
            return [];
        }

        $query = Horario::where('codDocente', $numeroDocente);

        if (request()->filled('semestre')) {
            $query->where('semestre', request()->integer('semestre'));
        }

        $nombreDocente = trim($docente->apePaterno.' '.$docente->apeMaterno.', '.$docente->nombres);

        return $query->orderBy('semestre')->orderBy('dia')->orderBy('hora')
            ->get()
            ->map(fn (Horario $h) => [
                $h->codCurso, $h->nomCurso, $h->secCurso, $h->codAula, $h->codDocente,
                $nombreDocente, $h->teopra, $h->hora, $h->dia, $h->semestre,
            ])
            ->all();
    }

    private function cabecerasAsistencia(): array
    {
        return ['ID', 'CURSO', 'FECHA', 'HR CLASE', 'HR MARCACIÓN', 'ESTADO', 'SESIÓN', 'DOCENTE', 'DÍA', 'TEMA'];
    }

    /**
     * Devuelve las marcaciones de la semana más reciente del semestre actual.
     * Las filas sin fecha se conservan al final con fecha y sesión indicadas como no registradas.
     *
     * @return array{filas: array<int, array<int, string|int>>, subtitulo: string}
     */
    private function datosAsistenciaExportable(): array
    {
        $docente = $this->docenteAutenticado();
        $semestre = Semestre::where('periodoActual', true)->first();

        if (! $docente || ! $semestre) {
            return ['filas' => [], 'subtitulo' => 'No hay un semestre actual con marcaciones para exportar.'];
        }

        $asistencias = AsistenciaDocente::with('horario', 'docente')
            ->where('codDocente_fk', $docente->codDocente_fk)
            ->whereHas('horario', fn ($q) => $q->where('semestre', (int) $semestre->codPeriodo))
            ->orderBy('fechaMarcado')
            ->orderBy('horEntrada')
            ->get();

        $ultimaFecha = $asistencias->filter(fn (AsistenciaDocente $a) => $a->fechaMarcado !== null)->max('fechaMarcado');
        $inicioSemana = $ultimaFecha?->copy()->startOfWeek(Carbon::MONDAY);
        $finSemana = $ultimaFecha?->copy()->endOfWeek(Carbon::SUNDAY);

        $asistencias = $asistencias->filter(function (AsistenciaDocente $asistencia) use ($inicioSemana, $finSemana): bool {
            if ($asistencia->fechaMarcado === null || $inicioSemana === null || $finSemana === null) {
                return true;
            }

            return $asistencia->fechaMarcado->betweenIncluded($inicioSemana, $finSemana);
        });

        $diasMap = [
            'LU' => 'Lunes', 'MA' => 'Martes', 'MI' => 'Miércoles', 'JU' => 'Jueves',
            'VI' => 'Viernes', 'SA' => 'Sábado', 'DO' => 'Domingo',
        ];
        $sesion = [];
        $filas = $asistencias->map(function (AsistenciaDocente $asistencia) use (&$sesion, $diasMap): array {
            $horario = $asistencia->horario;
            $fecha = $asistencia->fechaMarcado;
            $clave = $horario->codCurso.'-'.$horario->secCurso.'-'.($fecha?->format('Y-m-d') ?? 'sin-fecha');
            $sesion[$clave] = ($sesion[$clave] ?? 0) + 1;

            return [
                $asistencia->id,
                $horario->codCurso.' - '.$horario->nomCurso,
                $fecha?->format('d/m/Y') ?? 'Sin fecha',
                $this->formatearHora($horario->hora),
                $asistencia->horEntrada?->format('H:i') ?? '-',
                $this->estadoTexto($asistencia->estado),
                $fecha ? $sesion[$clave] : '-',
                $asistencia->docente ? trim($asistencia->docente->apePaterno.' '.$asistencia->docente->apeMaterno.', '.$asistencia->docente->nombres) : '-',
                $diasMap[$horario->dia] ?? $horario->dia,
                $asistencia->tema ?? '-',
            ];
        })->values()->all();

        $subtitulo = $ultimaFecha
            ? 'Semestre '.$semestre->codPeriodo.' · Semana del '.$inicioSemana->format('d/m/Y').' al '.$finSemana->format('d/m/Y')
            : 'Semestre '.$semestre->codPeriodo.' · Marcaciones sin fecha registrada';

        if ($asistencias->contains(fn (AsistenciaDocente $a) => $a->fechaMarcado === null)) {
            $subtitulo .= ' · Incluye registros sin fecha';
        }

        return ['filas' => $filas, 'subtitulo' => $subtitulo];
    }

    /**
     * @return array{personales: array<int, array{0: string, 1: string}>, domicilios: array<int, array<int, string>>, familiares: array<int, array<int, string>>, formaciones: array<int, array<int, string>>, nombre: string}
     */
    private function datosInformacionDocente(): array
    {
        $docente = $this->docenteAutenticado();

        if (! $docente) {
            return ['personales' => [], 'domicilios' => [], 'familiares' => [], 'formaciones' => [], 'nombre' => 'Docente'];
        }

        $docente->loadMissing(['datos', 'domicilios', 'familiares', 'formaciones']);
        $datos = $docente->datos;
        $vehiculo = $datos?->vehiculo ?? [];
        $nacimiento = $datos?->lugarNacimiento ?? [];
        $nombre = trim($docente->apePaterno.' '.$docente->apeMaterno.', '.$docente->nombres);
        $personales = [
            ['Nombre', $nombre],
            ['Código docente', (string) $docente->codDocente_fk],
            ['Correo', $docente->email ?: 'No registrado'],
            ['Sexo', $this->sexoTexto($datos?->sexo ?? $docente->sexo)],
            ['Fecha de nacimiento', $this->fechaTexto($datos?->fechaNacimiento ?? $docente->fecNacimiento)],
            ['DNI', $datos?->dni ?: 'No registrado'],
            ['Teléfono fijo', $datos?->telefonoFijo ?? $docente->telefono ?? 'No registrado'],
            ['Celular', $datos?->celular ?? $docente->celular ?? 'No registrado'],
            ['RUC', $datos?->ruc ?: 'No registrado'],
            ['Libreta militar', $datos?->libMilitar ?: 'No registrado'],
            ['Brevete', $datos?->brevete ?: 'No registrado'],
            ['Categoría', $this->categoriaTexto($datos?->categoria)],
            ['Estado civil', $this->estadoCivilTexto($datos?->estadoCivil)],
            ['Fecha de matrimonio', $this->fechaTexto($datos?->fechaMatrimonio)],
            ['Grupo sanguíneo', $datos?->grupoSanguineo ?: 'No registrado'],
            ['¿Tiene vehículo?', $datos?->tieneVehiculo === 'S' ? 'Sí' : ($datos?->tieneVehiculo === 'N' ? 'No' : 'No registrado')],
            ['Vehículo', $this->componerDetalle($vehiculo, ['modelo' => 'Modelo', 'placa' => 'Placa', 'anio' => 'Año', 'color' => 'Color'])],
            ['Lugar de nacimiento', $this->componerDetalle($nacimiento, [
                'pais' => 'País', 'departamento' => 'Departamento', 'provincia' => 'Provincia',
                'distrito' => 'Distrito', 'direccionExtranjera' => 'Dirección',
            ])],
        ];

        $domicilios = $docente->domicilios->sortBy('orden')->map(fn ($domicilio) => [
            (string) $domicilio->orden,
            $domicilio->pais ?: '—',
            $domicilio->dirExtranjera ?: '—',
            $domicilio->departamento ?: '—',
            $domicilio->provincia ?: '—',
            $domicilio->distrito ?: '—',
            $domicilio->tipoVia ?: '—',
            $domicilio->nombreVia ?: '—',
            $domicilio->tipo ?: '—',
            $domicilio->numeroInmueble ?: '—',
        ])->values()->all();

        $familiares = $docente->familiares->sortBy('id')->map(fn ($familiar) => [
            $familiar->nombre ?: '—',
            $familiar->parentesco ?: '—',
            $this->fechaTexto($familiar->fechaNacimiento),
            $this->estadoCivilTexto($familiar->estadoCivil),
            $familiar->nivelEstudios ?: '—',
            $familiar->ocupacion ?: '—',
            $familiar->depende === 'S' ? 'Sí' : ($familiar->depende === 'N' ? 'No' : '—'),
        ])->values()->all();

        $formaciones = $docente->formaciones->sortBy('id')->map(fn ($formacion) => [
            $this->tipoFormacionTexto($formacion->tipo),
            $formacion->pais ?: '—',
            $formacion->universidad ?: '—',
            $formacion->especialidad ?: '—',
            $this->fechaTexto($formacion->fechaInicio),
            $this->fechaTexto($formacion->fechaFinal),
            $formacion->grado ?: '—',
            $formacion->documento ?: '—',
            $formacion->observacion ?: '—',
        ])->values()->all();

        return compact('personales', 'domicilios', 'familiares', 'formaciones', 'nombre');
    }

    private function fechaTexto(mixed $fecha): string
    {
        return $fecha?->format('d/m/Y') ?? 'No registrado';
    }

    private function sexoTexto(?string $sexo): string
    {
        return match ($sexo) {
            'M' => 'Masculino',
            'F' => 'Femenino',
            default => 'No registrado',
        };
    }

    private function estadoCivilTexto(?string $estadoCivil): string
    {
        return match ($estadoCivil) {
            'S' => 'Soltero/a',
            'C' => 'Casado/a',
            'D' => 'Divorciado/a',
            'V' => 'Viudo/a',
            'U' => 'Unión de hecho',
            default => $estadoCivil ?: 'No registrado',
        };
    }

    private function categoriaTexto(?string $categoria): string
    {
        return match ($categoria) {
            'PRINCIPAL' => 'Principal',
            'ASOCIADO' => 'Asociado',
            'AUXILIAR' => 'Auxiliar',
            'SIN_CATEGORIA' => 'Sin categoría',
            default => $categoria ?: 'No registrado',
        };
    }

    private function tipoFormacionTexto(?string $tipo): string
    {
        return match ($tipo) {
            'PROFESIONAL' => 'Profesional', 'TECNICO' => 'Técnico', 'TECNOLOGO' => 'Tecnólogo',
            'BACHILLER' => 'Bachiller', 'POSTGRADO' => 'Postgrado', 'TECNICA' => 'Técnico Superior',
            'CURSO' => 'Curso', 'DIPLOMADO' => 'Diplomado', 'MAESTRIA' => 'Maestría',
            'DOCTORADO' => 'Doctorado', 'OTRO' => 'Otro', default => $tipo ?: 'No registrado',
        };
    }

    /**
     * @param  array<string, mixed>|null  $datos
     * @param  array<string, string>  $etiquetas
     */
    private function componerDetalle(?array $datos, array $etiquetas): string
    {
        if (! $datos) {
            return 'No registrado';
        }

        $partes = [];
        foreach ($etiquetas as $clave => $etiqueta) {
            $valor = $datos[$clave] ?? null;
            if ($valor !== null && $valor !== '') {
                $partes[] = $etiqueta.': '.$valor;
            }
        }

        return $partes === [] ? 'No registrado' : implode('; ', $partes);
    }

    /** PDF — Horario Docente */
    public function horarioPdf(): Response
    {
        $semestre = request()->query('semestre');
        $subtitulo = $semestre !== null && $semestre !== ''
            ? 'Semestre académico '.$semestre
            : 'Todos los semestres';
        $pdf = Dompdf::loadView('exportaciones.pdf.tabla', [
            'titulo' => 'Horario Docente',
            'subtitulo' => $subtitulo,
            'cabeceras' => $this->cabecerasHorario(),
            'filas' => $this->filasHorario(),
        ]);

        return $pdf->download('Horario_Docente.pdf');
    }

    /** PDF — Asistencia Docente */
    public function asistenciaPdf(): Response
    {
        $datos = $this->datosAsistenciaExportable();
        $pdf = Dompdf::loadView('exportaciones.pdf.tabla', [
            'titulo' => 'Asistencia Docente',
            'subtitulo' => $datos['subtitulo'],
            'cabeceras' => $this->cabecerasAsistencia(),
            'filas' => $datos['filas'],
        ]);

        return $pdf->download('Asistencia_Docente.pdf');
    }

    /** PDF — Información completa del docente */
    public function informacionPdf(): Response
    {
        $datos = $this->datosInformacionDocente();
        $pdf = Dompdf::loadView('exportaciones.pdf.informacion', $datos)
            ->setPaper('a4', 'landscape');

        return $pdf->download('Informacion_Docente.pdf');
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
        $datos = $this->datosAsistenciaExportable();

        return Excel::download(
            new ExportTabla('Asistencia Docente', $this->cabecerasAsistencia(), $datos['filas']),
            'Asistencia_Docente.xlsx'
        );
    }

    /** Excel — Información completa del docente */
    public function informacionExcel(): BinaryFileResponse
    {
        $datos = $this->datosInformacionDocente();

        return Excel::download(
            new InformacionDocenteExport(
                $datos['personales'],
                $datos['domicilios'],
                $datos['familiares'],
                $datos['formaciones'],
            ),
            'Informacion_Docente.xlsx'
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

        $consultaSesiones = AsistenciaDocente::where('idHorario_fk', $asistencia->idHorario_fk);

        if ($asistencia->fechaMarcado !== null) {
            $consultaSesiones->whereDate('fechaMarcado', '<=', $asistencia->fechaMarcado);
        } else {
            $consultaSesiones->where('id', '<=', $asistencia->id);
        }

        $previas = $consultaSesiones->count();

        $pdf = Dompdf::loadView('exportaciones.pdf.acta', [
            'institucion' => self::INSTITUCION,
            'facultad' => self::FACULTAD,
            'departamento' => self::DEPARTAMENTO,
            'sesion' => [
                'numero' => max(1, $previas),
                'fecha' => $asistencia->fechaMarcado?->format('d/m/Y') ?? 'Sin fecha registrada',
                'fechaTexto' => $asistencia->fechaMarcado?->locale('es')->isoFormat('dddd D [de] MMMM [de] Y') ?? 'Sin fecha registrada',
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
