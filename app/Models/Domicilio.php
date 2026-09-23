<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Domicilio extends Model
{
    protected $fillable = [
        'codDocente_fk',
        'orden',
        'pais',
        'dirExtranjera',
        'departamento',
        'provincia',
        'distrito',
        'tipoVia',
        'nombreVia',
        'tipo',
        'numeroInmueble',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'codDocente_fk', 'codDocente_fk');
    }
}
