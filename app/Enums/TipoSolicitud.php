<?php

namespace App\Enums;

enum TipoSolicitud: int
{
    case INASISTENCIA = 0;
    case TARDANZA = 1;

    public function label(): string
    {
        return match ($this) {
            self::INASISTENCIA => 'INASISTENCIA',
            self::TARDANZA => 'TARDANZA',
        };
    }
}
