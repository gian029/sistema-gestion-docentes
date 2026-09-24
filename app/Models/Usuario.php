<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Usuario extends Model
{
    protected $fillable = [
        'codUsuario_fk',
        'apePaterno',
        'apeMaterno',
        'nombres',
        'cargo',
        'area',
        'perIngreso',
        'fecNacimiento',
        'sexo',
        'telefono',
        'celular',
        'email',
        'direccion',
        'descripcion',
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
        return $this->belongsTo(Acceso::class, 'codUsuario_fk', 'codAcceso');
    }
}
