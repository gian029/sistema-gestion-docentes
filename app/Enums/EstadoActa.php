<?php

namespace App\Enums;

enum EstadoActa: int
{
    case EN_PROCESO = 0;
    case CERRADA = 1;
    case VISADA = 2;

    public function label(): string
    {
        return match ($this) {
            self::EN_PROCESO => 'EN PROCESO',
            self::CERRADA => 'CERRADA',
            self::VISADA => 'VISADA',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::EN_PROCESO => 'bg-warning text-dark',
            self::CERRADA => 'bg-primary',
            self::VISADA => 'bg-success',
        };
    }
}
