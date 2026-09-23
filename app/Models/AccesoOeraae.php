<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccesoOeraae extends Model
{
    protected $table = 'acceso_oeraae';

    protected $primaryKey = 'codAcceso';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'codAcceso',
        'clave',
        'rol',
        'perfil',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];

    public function usuario(): HasMany
    {
        return $this->hasMany(Usuario::class, 'codUsuario_fk', 'codAcceso');
    }

    public function docente(): HasMany
    {
        return $this->hasMany(Docente::class, 'codDocente_fk', 'codAcceso');
    }

    public function alumno(): HasMany
    {
        return $this->hasMany(Alumno::class, 'codAlumno_fk', 'codAcceso');
    }
}
