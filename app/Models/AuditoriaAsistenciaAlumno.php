<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditoriaAsistenciaAlumno extends Model
{
    protected $table = 'auditoria_asistencia_alumno';

    protected $fillable = [
        'id_asistencia_fk',
        'codAlumno_fk',
        'campo',
        'valor_anterior',
        'valor_nuevo',
        'codDocente_fk',
    ];

    protected $casts = [
        'valor_anterior' => 'boolean',
        'valor_nuevo' => 'boolean',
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
        return $this->belongsTo(Docente::class, 'codDocente_fk', 'codDocente_fk');
    }
}
