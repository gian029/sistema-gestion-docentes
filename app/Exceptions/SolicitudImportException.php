<?php

namespace App\Exceptions;

use Exception;

class SolicitudImportException extends Exception
{
    /** @var array<int, string> */
    private array $errores;

    public function __construct(array $errores)
    {
        parent::__construct('Error al importar solicitudes.');
        $this->errores = $errores;
    }

    public function errores(): array
    {
        return $this->errores;
    }
}
