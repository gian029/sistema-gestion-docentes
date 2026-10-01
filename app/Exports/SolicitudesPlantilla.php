<?php

namespace App\Exports;

use App\Models\AsistenciaDocente;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Plantilla de importación de solicitudes de una sesión.
 *
 * Las filas de ejemplo usan un código de placeholder que no existe en la base,
 * así que importar la plantilla tal cual no crea solicitudes reales: el
 * importador lo reporta como omitido y sirve de ejemplo del formato esperado.
 */
class SolicitudesPlantilla implements FromArray, WithColumnWidths, WithHeadings, WithStyles, WithTitle
{
    private string $nombreHoja = 'Solicitudes';

    /** @var array<int, string> */
    private array $cabeceras = [
        'CODIGO',
        'TIPO',
        'MOTIVO',
        'DESCRIPCION',
        'FECHA',
        'ESTADO',
    ];

    /**
     * Filas de ejemplo. Solo se usa el primero de cada tipo; los códigos son
     * placeholders deliberadamente inexistentes.
     *
     * @return array<int, array<int, string>>
     */
    private array $filas = [
        [
            'CODIGO' => 'CODIGO_ALUMNO',
            'TIPO' => 'INASISTENCIA',
            'MOTIVO' => 'Descanso médico',
            'DESCRIPCION' => 'Adjunto certificado médico. Ejemplo: reemplace por la descripción real.',
            'FECHA' => 'dd/mm/aaaa',
            'ESTADO' => 'PENDIENTE',
        ],
        [
            'CODIGO' => 'CODIGO_ALUMNO',
            'TIPO' => 'TARDANZA',
            'MOTIVO' => 'Tráfico',
            'DESCRIPCION' => 'Llegué 15 minutos tarde por bloqueo de vía. Ejemplo.',
            'FECHA' => 'dd/mm/aaaa',
            'ESTADO' => 'PENDIENTE',
        ],
    ];

    public function __construct(AsistenciaDocente $asistencia)
    {
        $this->nombreHoja = Str::limit('Solicitudes', 30, '');
    }

    public function array(): array
    {
        return $this->filas;
    }

    public function headings(): array
    {
        return $this->cabeceras;
    }

    public function columnWidths(): array
    {
        return ['A' => 16, 'B' => 16, 'C' => 24, 'D' => 48, 'E' => 13, 'F' => 13];
    }

    public function title(): string
    {
        return $this->nombreHoja;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF1F4E79']],
            ],
        ];
    }
}
