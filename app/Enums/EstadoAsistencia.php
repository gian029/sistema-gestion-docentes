<?php

namespace App\Enums;

enum EstadoAsistencia: int
{
    case PUNTUAL = 0;
    case TARDANZA = 1;
    case FALTA = 2;
    case GENERADO = 10;
    case ELIMINADO = 11;
    case VERIFICACION = 12;
    case DESESTIMADO = 13;

    public function label(): string
    {
        return match ($this) {
            self::PUNTUAL => 'Puntual',
            self::TARDANZA => 'Tardanza',
            self::FALTA => 'Falta',
            self::GENERADO => 'Generado',
            self::ELIMINADO => 'Eliminado',
            self::VERIFICACION => 'Verificación',
            self::DESESTIMADO => 'Desestimado',
        };
    }
}
