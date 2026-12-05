<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Archivo adjunto de un mensaje interno.
 */
class MensajeAdjunto extends Model
{
    use HasFactory;

    protected $table = 'mensajes_adjuntos';

    protected $fillable = [
        'mensaje_id',
        'nombre_original',
        'ruta',
        'peso',
        'tipo',
    ];

    protected $casts = [
        'peso' => 'integer',
    ];

    public function mensaje(): BelongsTo
    {
        return $this->belongsTo(Mensaje::class);
    }

    /**
     * Peso del archivo en un formato legible (KB o MB).
     */
    public function pesoLegible(): string
    {
        if ($this->peso >= 1024 * 1024) {
            return number_format($this->peso / (1024 * 1024), 1, ',', '.').' MB';
        }

        if ($this->peso >= 1024) {
            return number_format($this->peso / 1024, 0, ',', '.').' KB';
        }

        return $this->peso.' bytes';
    }
}
