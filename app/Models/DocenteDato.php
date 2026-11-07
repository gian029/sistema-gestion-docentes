<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocenteDato extends Model
{
    protected $table = 'docente_datos';

    protected $fillable = [
        'codDocente_fk',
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
        'foto',
    ];

    protected $casts = [
        'vehiculo' => 'array',
        'lugarNacimiento' => 'array',
        'fechaNacimiento' => 'date',
        'fechaMatrimonio' => 'date',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'codDocente_fk', 'codDocente_fk');
    }
}
