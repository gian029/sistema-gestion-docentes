<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CalendarioAcademico extends Model
{
    protected $table = 'calendario_academico';

    protected $fillable = [
        'codPeriodo',
        'nombre_semana',
        'numero_semana',
        'finicio',
        'ffinal',
        'actividad',
        'tipo',
        'lectiva',
    ];

    protected $casts = [
        'finicio' => 'date',
        'ffinal' => 'date',
        'lectiva' => 'boolean',
    ];

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class, 'codPeriodo', 'codPeriodo');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(AsistenciaDocente::class, 'semana_id', 'id');
    }
}
