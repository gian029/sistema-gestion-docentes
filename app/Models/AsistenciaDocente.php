<?php

namespace App\Models;

use App\Enums\EstadoActa;
use App\Enums\EstadoAsistencia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsistenciaDocente extends Model
{
    protected $table = 'asistencia_docente';

    protected $fillable = [
        'idHorario_fk',
        'codDocente_fk',
        'codAcceso_fk',
        'horEntrada',
        'horSalida',
        'minTardanza',
        'minTardanza_original',
        'fechaMarcado',
        'fechRegistro',
        'tema',
        'estado',
        'estado_original',
        'codRecuperacion',
        'semana_id',
        'estado_acta',
        'es_virtual',
        'turno',
    ];

    protected $casts = [
        'estado' => EstadoAsistencia::class,
        'estado_original' => EstadoAsistencia::class,
        'estado_acta' => EstadoActa::class,
        'horEntrada' => 'datetime:H:i:s',
        'horSalida' => 'datetime:H:i:s',
        'fechaMarcado' => 'date',
        'fechRegistro' => 'datetime',
        'es_virtual' => 'boolean',
    ];

    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class, 'idHorario_fk', 'id');
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'codDocente_fk', 'codDocente_fk');
    }

    public function semana(): BelongsTo
    {
        return $this->belongsTo(CalendarioAcademico::class, 'semana_id', 'id');
    }

    public function recuperacion(): BelongsTo
    {
        return $this->belongsTo(self::class, 'codRecuperacion', 'id');
    }
}
