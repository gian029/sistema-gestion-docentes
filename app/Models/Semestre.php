<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semestre extends Model
{
    protected $primaryKey = 'codPeriodo';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'codPeriodo',
        'fecInicio',
        'fecFinal',
        'verCurricular',
        'periodoActual',
    ];

    protected $casts = [
        'fecInicio' => 'date',
        'fecFinal' => 'date',
        'periodoActual' => 'boolean',
    ];

    public function calendario(): HasMany
    {
        return $this->hasMany(CalendarioAcademico::class, 'codPeriodo', 'codPeriodo');
    }

    public function fechasAsistencia(): HasMany
    {
        return $this->hasMany(FechasAsistencia::class, 'periodo', 'codPeriodo');
    }
}
