<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Matricula extends Model
{
    protected $fillable = [
        'codAlumno_fk',
        'codCurso',
        'secCurso',
        'fecIngreso',
        'semestre',
    ];

    protected $casts = [
        'fecIngreso' => 'datetime',
    ];

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'codAlumno_fk', 'codAlumno_fk');
    }

    public function planEstudios(): BelongsTo
    {
        return $this->belongsTo(PlanEstudios::class, 'codCurso', 'codCurso');
    }
}
