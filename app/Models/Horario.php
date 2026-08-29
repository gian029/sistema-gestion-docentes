<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $fillable = [
        'codCurso',
        'nomCurso',
        'secCurso',
        'codAula',
        'codDocente',
        'docente',
        'teopra',
        'hora',
        'dia',
        'semestre',
    ];
}
