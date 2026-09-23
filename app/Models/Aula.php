<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aula extends Model
{
    protected $primaryKey = 'codAula';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'codAula',
        'nombre',
        'capAul',
        'tipSilla',
        'tipEntrada',
        'proyector',
        'pcAlumno',
        'pcDocente',
        'esVirtual',
    ];

    protected $casts = [
        'proyector' => 'boolean',
        'esVirtual' => 'boolean',
    ];

    public function horarios(): HasMany
    {
        return $this->hasMany(Horario::class, 'codAula', 'codAula');
    }
}
