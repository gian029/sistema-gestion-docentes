<?php

namespace Database\Seeders;

use App\Models\Horario;
use Illuminate\Database\Seeder;

class HorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Horario::truncate();

        $horarios = [
            [
                'codCurso' => 'MBIF01',
                'nomCurso' => 'BIOLOGÍA CELULAR',
                'secCurso' => 'C',
                'codAula' => 'CCLAB-1D',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'T',
                'hora' => '07-09',
                'dia' => 'LU',
                'semestre' => 20251,
            ],
            [
                'codCurso' => 'MBIF01',
                'nomCurso' => 'BIOLOGÍA CELULAR',
                'secCurso' => 'C',
                'codAula' => 'CCLAB-1D',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'P',
                'hora' => '09-11',
                'dia' => 'MI',
                'semestre' => 20251,
            ],
            [
                'codCurso' => 'MMAT01',
                'nomCurso' => 'CÁLCULO I',
                'secCurso' => 'C',
                'codAula' => 'A201',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'T',
                'hora' => '10-12',
                'dia' => 'MA',
                'semestre' => 20251,
            ],
            [
                'codCurso' => 'MMAT01',
                'nomCurso' => 'CÁLCULO I',
                'secCurso' => 'C',
                'codAula' => 'A201',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'P',
                'hora' => '14-16',
                'dia' => 'JU',
                'semestre' => 20251,
            ],
            [
                'codCurso' => 'MQUI01',
                'nomCurso' => 'QUÍMICA GENERAL',
                'secCurso' => 'C',
                'codAula' => 'ALABQ-2',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'T',
                'hora' => '08-10',
                'dia' => 'VI',
                'semestre' => 20251,
            ],
            [
                'codCurso' => 'MQUI01',
                'nomCurso' => 'QUÍMICA GENERAL',
                'secCurso' => 'C',
                'codAula' => 'ALABQ-2',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'P',
                'hora' => '10-12',
                'dia' => 'SA',
                'semestre' => 20251,
            ],
            [
                'codCurso' => 'MFIS01',
                'nomCurso' => 'FÍSICA I',
                'secCurso' => 'C',
                'codAula' => 'B302',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'T',
                'hora' => '16-18',
                'dia' => 'LU',
                'semestre' => 20251,
            ],
            [
                'codCurso' => 'MINF01',
                'nomCurso' => 'INTRODUCCIÓN A LA PROGRAMACIÓN',
                'secCurso' => 'C',
                'codAula' => 'CLAB-3',
                'codDocente' => 87546374,
                'docente' => 'GARCIA RODRIGUEZ, CARLOS',
                'teopra' => 'P',
                'hora' => '18-20',
                'dia' => 'MI',
                'semestre' => 20251,
            ],
        ];

        foreach ($horarios as $horario) {
            Horario::create($horario);
        }
    }
}
