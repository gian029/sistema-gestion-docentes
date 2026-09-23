<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class, 'codAula', 'codAula');
    }

    public function planEstudios(): BelongsTo
    {
        return $this->belongsTo(PlanEstudios::class, 'codCurso', 'codCurso');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(AsistenciaDocente::class, 'idHorario_fk', 'id');
    }
}
