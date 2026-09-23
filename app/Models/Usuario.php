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
        'nomUsuario',
        'email',
        'dni',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function accesoOeraae(): BelongsTo
    {
        return $this->belongsTo(AccesoOeraae::class, 'codUsuario_fk', 'codAcceso');
    }
}
