<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FechasAsistencia extends Model
{
    protected $table = 'fechas_asistencia';

    protected $fillable = [
        'periodo',
        'fechInicioAsistencia',
        'fechFinalAsistencia',
        'periodoActual',
    ];

    protected $casts = [
        'fechInicioAsistencia' => 'date',
        'fechFinalAsistencia' => 'date',
        'periodoActual' => 'boolean',
    ];

    public function semestre(): BelongsTo
    {
        return $this->belongsTo(Semestre::class, 'periodo', 'codPeriodo');
    }
}
