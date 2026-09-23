<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanEstudios extends Model
{
    protected $primaryKey = 'codCurso';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'codCurso',
        'nomCurso',
        'especialidad',
        'sisEvaluacion',
        'horTeoria',
        'horPractica',
        'horLaboratorio',
        'creditos',
        'preRequisitos',
        'ciclo',
        'verCurricular',
    ];

    protected $casts = [
        'creditos' => 'float',
    ];

    public function horarios(): HasMany
    {
        return $this->hasMany(Horario::class, 'codCurso', 'codCurso');
    }

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class, 'codCurso', 'codCurso');
    }
}
