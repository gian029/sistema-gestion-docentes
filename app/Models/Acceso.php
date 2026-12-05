<?php

namespace App\Models;

use Database\Factories\AccesoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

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

    /**
     * Rutas de adjuntos que se eliminarán después de borrar la cuenta.
     *
     * @var array<int, string>
     */
    private array $rutasAdjuntosPendientes = [];

    /**
     * Al eliminar una cuenta, sus mensajes se borran en cascada. Los archivos
     * adjuntos no pueden quedar huérfanos en el disco: las rutas se recogen
     * antes del borrado y los archivos se eliminan cuando la base confirma.
     */
    protected static function booted(): void
    {
        static::deleting(function (Acceso $acceso) {
            $acceso->rutasAdjuntosPendientes = MensajeAdjunto::whereHas('mensaje', function ($consulta) use ($acceso) {
                $consulta->where('codRemitente_fk', $acceso->codAcceso)
                    ->orWhere('codDestinatario_fk', $acceso->codAcceso);
            })->pluck('ruta')->all();
        });

        static::deleted(function (Acceso $acceso) {
            if ($acceso->rutasAdjuntosPendientes !== []) {
                Storage::disk('local')->delete($acceso->rutasAdjuntosPendientes);
            }
        });
    }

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

    public function mensajesRecibidos(): HasManyThrough
    {
        return $this->hasManyThrough(
            Mensaje::class,
            MensajeDestinatario::class,
            'codDestinatario_fk',
            'id',
            'codAcceso',
            'mensaje_id',
        );
    }

    public function mensajesEnviados(): HasMany
    {
        return $this->hasMany(Mensaje::class, 'codRemitente_fk', 'codAcceso');
    }

    public function mensajesNoLeidos(): HasManyThrough
    {
        return $this->mensajesRecibidos()
            ->whereHas('destinatarios', function ($consulta) {
                $consulta->where('codDestinatario_fk', $this->codAcceso)
                    ->whereNull('leido_en')
                    ->whereNull('borrado_en');
            });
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

    public function fotoPerfil(): ?string
    {
        return $this->docente->first()?->datos?->foto;
    }
}
