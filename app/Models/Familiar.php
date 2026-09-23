<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Familiar extends Model
{
    protected $table = 'familiares';

    protected $fillable = [
        'codDocente_fk',
        'nombre',
        'parentesco',
        'fechaNacimiento',
        'estadoCivil',
        'nivelEstudios',
        'ocupacion',
        'depende',
    ];

    protected $casts = [
        'fechaNacimiento' => 'date',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'codDocente_fk', 'codDocente_fk');
    }
}
