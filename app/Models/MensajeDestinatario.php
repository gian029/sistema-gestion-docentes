<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MensajeDestinatario extends Model
{
    protected $table = 'mensajes_destinatarios';

    protected $fillable = [
        'mensaje_id',
        'codDestinatario_fk',
        'leido_en',
        'borrado_en',
    ];

    protected $casts = [
        'leido_en' => 'datetime',
        'borrado_en' => 'datetime',
    ];

    public function mensaje(): BelongsTo
    {
        return $this->belongsTo(Mensaje::class);
    }

    public function destinatario(): BelongsTo
    {
        return $this->belongsTo(Acceso::class, 'codDestinatario_fk', 'codAcceso');
    }

    public function estaLeido(): bool
    {
        return $this->leido_en !== null;
    }
}
