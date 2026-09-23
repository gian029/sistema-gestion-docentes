<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Formacion extends Model
{
    protected $table = 'formaciones';

    protected $fillable = [
        'codDocente_fk',
        'tipo',
        'pais',
        'universidad',
        'especialidad',
        'fechaInicio',
        'fechaFinal',
        'grado',
        'documento',
        'observacion',
    ];

    protected $casts = [
        'fechaInicio' => 'date',
        'fechaFinal' => 'date',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'codDocente_fk', 'codDocente_fk');
    }
}
