<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mensaje interno enviado de una cuenta de acceso a otra.
 */
class Mensaje extends Model
{
    use HasFactory;

    /** Cantidad máxima de archivos por mensaje. */
    public const ADJUNTOS_MAXIMOS = 5;

    /** Peso máximo de cada archivo, en kilobytes (5 MB). */
    public const PESO_ARCHIVO_KB = 5120;

    /** Peso máximo del conjunto de archivos, en megabytes. */
    public const PESO_TOTAL_MB = 25;

    /** Longitud máxima del asunto. */
    public const ASUNTO_MAXIMO = 150;

    /** Longitud máxima del cuerpo. */
    public const CUERPO_MAXIMO = 5000;

    /** Extensiones permitidas para los adjuntos. */
    public const EXTENSIONES = ['jpg', 'jpeg', 'png'];

    /**
     * Extensiones permitidas en texto legible: «JPG, JPEG o PNG».
     */
    public static function extensionesLegibles(): string
    {
        $etiquetas = array_map('strtoupper', self::EXTENSIONES);
        $ultima = array_pop($etiquetas);

        return implode(', ', $etiquetas).' o '.$ultima;
    }

    protected $table = 'mensajes';

    protected $fillable = [
        'codRemitente_fk',
        'codDestinatario_fk',
        'asunto',
        'cuerpo',
        'leido_en',
        'borrado_remitente_en',
    ];

    protected $casts = [
        'leido_en' => 'datetime',
        'borrado_remitente_en' => 'datetime',
    ];

    public function remitente(): BelongsTo
    {
        return $this->belongsTo(Acceso::class, 'codRemitente_fk', 'codAcceso');
    }

    public function destinatario(): BelongsTo
    {
        return $this->belongsTo(Acceso::class, 'codDestinatario_fk', 'codAcceso');
    }

    public function destinatarios(): HasMany
    {
        return $this->hasMany(MensajeDestinatario::class);
    }

    public function adjuntos(): HasMany
    {
        return $this->hasMany(MensajeAdjunto::class);
    }

    /**
     * Indica si el destinatario ya abrió el mensaje.
     */
    public function estaLeido(): bool
    {
        return $this->leido_en !== null;
    }
}
