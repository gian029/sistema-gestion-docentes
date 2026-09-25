<?php

namespace App\Models;

use Database\Factories\AccesoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Acceso extends Authenticatable
{
    /** @use HasFactory<AccesoFactory> */
    use HasFactory, Notifiable;

    protected $table = 'acceso';

    protected $primaryKey = 'codAcceso';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'codAcceso',
        'clave',
        'rol',
        'perfil',
        'ultFecIngreso',
        'claNicial',
        'verClave',
        'name',
        'email',
        'activo',
        'email_verified_at',
    ];

    protected $hidden = [
        'clave',
        'remember_token',
    ];

    protected $casts = [
        'ultFecIngreso' => 'datetime',
        'clave' => 'hashed',
        'activo' => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    public function getAuthPassword(): string
    {
        return $this->clave;
    }

    public function usuario(): HasOne
    {
        return $this->hasOne(Usuario::class, 'codUsuario_fk', 'codAcceso');
    }

    public function docente(): HasMany
    {
        return $this->hasMany(Docente::class, 'codDocente_fk', 'codAcceso');
    }

    public function alumno(): HasMany
    {
        return $this->hasMany(Alumno::class, 'codAlumno_fk', 'codAcceso');
    }

    /**
     * Indica si el usuario es administrador (rol 'A').
     */
    public function esAdmin(): bool
    {
        return $this->rol === 'A';
    }

    /**
     * Indica si el usuario es un docente (rol 'D').
     */
    public function esDocente(): bool
    {
        return $this->rol === 'D';
    }
}
