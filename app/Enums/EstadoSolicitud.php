<?php

namespace App\Enums;

enum EstadoSolicitud: int
{
    case PENDIENTE = 0;
    case APROBADA = 1;
    case RECHAZADA = 2;

    public function label(): string
    {
        return match ($this) {
            self::PENDIENTE => 'PENDIENTE',
            self::APROBADA => 'APROBADA',
            self::RECHAZADA => 'RECHAZADA',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::PENDIENTE => 'bg-warning text-dark',
            self::APROBADA => 'bg-success',
            self::RECHAZADA => 'bg-danger',
        };
    }
}
