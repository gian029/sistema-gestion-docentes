<?php

namespace App\Http\Controllers;

use App\Exports\ExportTabla;
use Barryvdh\DomPDF\Facade\Pdf as Dompdf;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Descargas reales (PDF con DOMPDF y Excel con Maatwebsite).
 */
class ExportController extends Controller
{
    /** Tablas perezosas desde public/json (misma fuente que las vistas). */
    private function json(string $file): array
    {
        $path = public_path("json/{$file}");

        if (! file_exists($path)) {
            abort(404, "Archivo de datos {$file} no existe.");
        }

        return json_decode(file_get_contents($path), true) ?: [];
    }

    private function cabecerasHorario(): array
    {
        return ['COD', 'CURSO', 'SEC', 'AULA', 'CÓD DOCENTE', 'DOCENTE', 'T/P', 'HORA', 'DÍA', 'SEMESTRE'];
    }

    private function filasHorario(): array
    {
        return collect($this->json('horarios.json'))->map(fn ($r) => [
            $r['codCurso'] ?? '', $r['nomCurso'] ?? '', $r['secCurso'] ?? '', $r['codAula'] ?? '',
            $r['codDocente'] ?? '', $r['docente'] ?? '', $r['teopra'] ?? '', $r['hora'] ?? '',
            $r['dia'] ?? '', $r['semestre'] ?? '',
        ])->all();
    }

    private function cabecerasAsistencia(): array
    {
        return ['ID', 'CURSO', 'HR CLASE', 'HR MARCACIÓN', 'ESTADO', 'SESIÓN', 'DOCENTE', 'DÍA', 'TEMA'];
    }

    private function filasAsistencia(): array
    {
        $data = $this->json('asistencia.json');

        return collect($data['cursosHoy'] ?? $data)->map(fn ($r) => [
            $r['id'] ?? '', $r['curso'] ?? '', $r['hrClase'] ?? '', $r['hrMarcacion'] ?? '',
            $r['estado'] ?? '', $r['sesion'] ?? '', $r['docente'] ?? '', $r['dia'] ?? '', $r['tema'] ?? '',
        ])->all();
    }

    private function cabecerasInformacion(): array
    {
        return ['ID', 'TIPO', 'PAÍS', 'UNIVERSIDAD', 'ESPECIALIDAD', 'F. INICIO', 'F. FIN', 'GRADO', 'DOCUMENTO', 'OBSERVACIÓN'];
    }

    private function filasInformacion(): array
    {
        $data = $this->json('informacion.json');
        $formacion = $data['formacion'] ?? [];

        return collect($formacion)->map(fn ($r) => [
            $r['id'] ?? '', $r['tipo'] ?? '', $r['pais'] ?? '', $r['universidad'] ?? '', $r['especialidad'] ?? '',
            $r['fechaInicio'] ?? '', $r['fechaFinal'] ?? '', $r['grado'] ?? '', $r['documento'] ?? '', $r['observacion'] ?? '',
        ])->all();
    }

    /** PDF — Horario Docente */
    public function horarioPdf(): Response
    {
        $pdf = Dompdf::loadView('exportaciones.pdf.tabla', [
            'titulo' => 'Horario Docente',
            'subtitulo' => 'Semestre Académico ' . now()->year,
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
            'subtitulo' => 'Marcaciones del día',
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
}
