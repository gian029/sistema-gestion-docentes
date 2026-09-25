<?php

namespace App\Exports;

use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Exportación genérica de tablas a Excel (.xlsx).
 * Usada por ExportController para Horario, Asistencia e Información Docente.
 */
class ExportTabla implements FromArray, WithColumnWidths, WithHeadings, WithStyles, WithTitle
{
    private string $nombreHoja;

    /** @var array<int, string> */
    private array $cabeceras;

    /** @var array<int, array<int, string|int|null>> */
    private array $filas;

    public function __construct(string $nombreHoja, array $cabeceras, array $filas)
    {
        $this->nombreHoja = Str::limit($nombreHoja, 30, '');
        $this->cabeceras = $cabeceras;
        $this->filas = $filas;
    }

    public function array(): array
    {
        return $this->filas;
    }

    public function headings(): array
    {
        return $this->cabeceras;
    }

    /**
     * @return array<string, int>
     */
    public function columnWidths(): array
    {
        $anchos = [];
        $letras = $this->letrasColumnas(count($this->cabeceras));

        foreach ($letras as $letra) {
            $anchos[$letra] = 24;
        }

        return $anchos;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'D9E2F3']]],
        ];
    }

    public function title(): string
    {
        return $this->nombreHoja;
    }

    /**
     * @param  int  $n  Nº de columnas
     * @return array<int, string> Letras A, B, C… AA…
     */
    private function letrasColumnas(int $n): array
    {
        $letras = [];
        for ($i = 1; $i <= $n; $i++) {
            $letras[] = $this->letra($i);
        }

        return $letras;
    }

    private function letra(int $i): string
    {
        $nom = '';
        while ($i > 0) {
            $mod = ($i - 1) % 26;
            $nom = chr(65 + $mod).$nom;
            $i = intdiv($i - 1, 26);
        }

        return $nom;
    }
}
