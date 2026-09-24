<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumnoDato extends Model
{
    protected $table = 'alumno_datos';

    protected $fillable = [
        'codAlumno_fk',
        'condicion',
        'actFisica',
        'actVirtual',
    ];

    protected $casts = [
        'actFisica' => 'boolean',
        'actVirtual' => 'boolean',
    ];

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'codAlumno_fk', 'codAlumno_fk');
    }
}
