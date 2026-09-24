<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Docente extends Model
{
    protected $fillable = [
        'codDocente_fk',
        'codUni',
        'apePaterno',
        'apeMaterno',
        'nombres',
        'depAcademico',
        'telefono',
        'celular',
        'email',
        'dedicacion',
        'fecNacimiento',
        'sexo',
        'direccion',
        'observacion',
        'descripcion',
        'condicion',
        'estado',
        'fecModificacion',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'fecNacimiento' => 'date',
        'fecModificacion' => 'datetime',
    ];

    public function acceso(): BelongsTo
    {
        return $this->belongsTo(Acceso::class, 'codDocente_fk', 'codAcceso');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(AsistenciaDocente::class, 'codDocente_fk', 'codDocente_fk');
    }

    public function domicilios(): HasMany
    {
        return $this->hasMany(Domicilio::class, 'codDocente_fk', 'codDocente_fk');
    }

    public function familiares(): HasMany
    {
        return $this->hasMany(Familiar::class, 'codDocente_fk', 'codDocente_fk');
    }

    public function formaciones(): HasMany
    {
        return $this->hasMany(Formacion::class, 'codDocente_fk', 'codDocente_fk');
    }

    public function datos(): HasOne
    {
        return $this->hasOne(DocenteDato::class, 'codDocente_fk', 'codDocente_fk');
    }
}
