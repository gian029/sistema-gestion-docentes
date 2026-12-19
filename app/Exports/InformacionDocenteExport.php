<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Exporta la ficha completa del docente, separada en hojas por sección.
 */
class InformacionDocenteExport implements Export, WithMultipleSheets
{
    /**
     * @param  array<int, array<int, string>>  $personales
     * @param  array<int, array<int, string>>  $domicilios
     * @param  array<int, array<int, string>>  $familiares
     * @param  array<int, array<int, string>>  $formaciones
     */
    public function __construct(
        private array $personales,
        private array $domicilios,
        private array $familiares,
        private array $formaciones,
    ) {}

    /**
     * @return array<int, ExportTabla>
     */
    public function sheets(): array
    {
        return [
            new ExportTabla('Datos personales', ['CAMPO', 'VALOR'], $this->personales),
            new ExportTabla('Domicilios', [
                'ORDEN', 'PAÍS', 'DIRECCIÓN EXTRANJERA', 'DEPARTAMENTO', 'PROVINCIA',
                'DISTRITO', 'TIPO DE VÍA', 'NOMBRE DE VÍA', 'TIPO', 'NÚMERO',
            ], $this->domicilios),
            new ExportTabla('Familiares', [
                'NOMBRE', 'PARENTESCO', 'FECHA DE NACIMIENTO', 'ESTADO CIVIL',
                'NIVEL DE ESTUDIOS', 'OCUPACIÓN', 'DEPENDE',
            ], $this->familiares),
            new ExportTabla('Formación', [
                'TIPO', 'PAÍS', 'UNIVERSIDAD', 'ESPECIALIDAD', 'FECHA DE INICIO',
                'FECHA DE FIN', 'GRADO', 'DOCUMENTO', 'OBSERVACIÓN',
            ], $this->formaciones),
        ];
    }
}
