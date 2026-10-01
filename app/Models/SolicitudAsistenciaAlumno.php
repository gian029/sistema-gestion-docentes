<?php

namespace App\Models;

use App\Enums\EstadoSolicitud;
use App\Enums\TipoSolicitud;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudAsistenciaAlumno extends Model
{
    protected $table = 'solicitudes_asistencia_alumno';

    protected $fillable = [
        'id_asistencia_fk',
        'codAlumno_fk',
        'tipo',
        'motivo',
        'descripcion',
        'fecha_solicitud',
        'estado',
        'resuelto_por',
        'fecha_resolucion',
        'comentario_resolucion',
        'lote_importacion',
    ];

    protected $casts = [
        'tipo' => TipoSolicitud::class,
        'estado' => EstadoSolicitud::class,
        'fecha_solicitud' => 'date',
        'fecha_resolucion' => 'datetime',
    ];

    public function asistencia(): BelongsTo
    {
        return $this->belongsTo(AsistenciaDocente::class, 'id_asistencia_fk', 'id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'codAlumno_fk', 'codAlumno_fk');
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'resuelto_por', 'codDocente_fk');
    }
}
