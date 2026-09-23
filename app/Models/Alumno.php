<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumno extends Model
{
    protected $fillable = [
        'codAlumno_fk',
        'apePaterno',
        'apeMaterno',
        'nomAlumno',
        'condicion',
        'email',
        'especialidad',
        'espAnterior',
        'perIngreso',
        'dni',
        'estado',
        'actFisica',
        'actVirtual',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'actFisica' => 'boolean',
        'actVirtual' => 'boolean',
    ];

    public function accesoOeraae(): BelongsTo
    {
        return $this->belongsTo(AccesoOeraae::class, 'codAlumno_fk', 'codAcceso');
    }

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class, 'codAlumno_fk', 'codAlumno_fk');
    }
}
