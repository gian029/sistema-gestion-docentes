<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Docente extends Model
{
    protected $fillable = [
        'codDocente_fk',
        'codUni',
        'depAcademico',
        'dedicacion',
        'condicion',
        'nomDoc',
        'email',
        'dni',
        'sexo',
        'fechaNacimiento',
        'telefonoFijo',
        'celular',
        'ruc',
        'libMilitar',
        'brevete',
        'categoria',
        'tieneVehiculo',
        'vehiculo',
        'estadoCivil',
        'fechaMatrimonio',
        'grupoSanguineo',
        'lugarNacimiento',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
        'vehiculo' => 'array',
        'lugarNacimiento' => 'array',
        'fechaNacimiento' => 'date',
        'fechaMatrimonio' => 'date',
    ];

    public function accesoOeraae(): BelongsTo
    {
        return $this->belongsTo(AccesoOeraae::class, 'codDocente_fk', 'codAcceso');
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
}
