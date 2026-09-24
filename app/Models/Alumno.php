<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alumno extends Model
{
    protected $fillable = [
        'codAlumno_fk',
        'especialidad',
        'apePaterno',
        'apeMaterno',
        'nombres',
        'espAnterior',
        'perIngreso',
        'fecIngreso',
        'dni',
        'fecNacimiento',
        'sexo',
        'telefono',
        'celular',
        'direccion',
        'email',
        'descripcion',
        'fecModificacion',
        'usuSistema',
    ];

    protected $casts = [
        'fecIngreso' => 'datetime',
        'fecNacimiento' => 'date',
        'fecModificacion' => 'datetime',
    ];

    public function acceso(): BelongsTo
    {
        return $this->belongsTo(Acceso::class, 'codAlumno_fk', 'codAcceso');
    }

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class, 'codAlumno_fk', 'codAlumno_fk');
    }

    public function datos(): HasOne
    {
        return $this->hasOne(AlumnoDato::class, 'codAlumno_fk', 'codAlumno_fk');
    }
}
