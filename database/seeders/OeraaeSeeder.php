<?php

namespace Database\Seeders;

use App\Enums\EstadoAsistencia;
use App\Models\AccesoOeraae;
use App\Models\Aula;
use App\Models\CalendarioAcademico;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\PlanEstudios;
use App\Models\Semestre;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OeraaeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- Semestres y calendario académico ---
        $semestre = Semestre::updateOrCreate(
            ['codPeriodo' => '20251'],
            [
                'fecInicio' => Carbon::create(2025, 3, 17),
                'fecFinal' => Carbon::create(2025, 7, 25),
                'verCurricular' => '20182',
                'periodoActual' => true,
            ]
        );

        $base = Carbon::create(2025, 3, 17);
        for ($i = 1; $i <= 16; $i++) {
            $ini = $base->copy()->addWeeks($i - 1);
            $fin = $ini->copy()->addDays(6);
            CalendarioAcademico::firstOrCreate(
                ['codPeriodo' => '20251', 'numero_semana' => $i],
                [
                    'nombre_semana' => "Semana $i",
                    'finicio' => $ini,
                    'ffinal' => $fin,
                    'actividad' => 'Clases',
                    'tipo' => 'L',
                    'lectiva' => true,
                ]
            );
        }

        // --- Aulas ---
        Aula::updateOrCreate(['codAula' => 'VIRTUAL'], ['nombre' => 'Clase virtual', 'esVirtual' => true, 'capAul' => 0]);
        Aula::updateOrCreate(['codAula' => 'LAB-01'], ['nombre' => 'Laboratorio 01', 'capAul' => 24, 'proyector' => true]);
        Aula::updateOrCreate(['codAula' => 'A-265'], ['nombre' => 'Aula 265', 'capAul' => 40, 'proyector' => true, 'pcDocente' => 1]);

        // --- Acceso + Docente (GARCIA RODRIGUEZ, CARLOS) ---
        $acceso = AccesoOeraae::updateOrCreate(
            ['codAcceso' => 'D00000001'],
            [
                'clave' => Hash::make('password'),
                'rol' => 'DOCENTE',
                'perfil' => 'DOC',
                'estado' => true,
            ]
        );

        $docente = Docente::updateOrCreate(
            ['codDocente_fk' => $acceso->codAcceso],
            [
                'codUni' => '1',
                'depAcademico' => 'Ingeniería',
                'dedicacion' => 'TC',
                'condicion' => 'NOMBRADO',
                'nomDoc' => 'GARCIA RODRIGUEZ, CARLOS',
                'email' => 'docente@test.com',
                'estado' => true,
            ]
        );

        // --- Plan de estudios (cursos del horario) ---
        $cursos = [
            'MBIF01' => 'Biología Celular',
            'MMAT01' => 'Cálculo I',
            'MQUI01' => 'Química General',
            'MINF01' => 'Intro. Programación',
        ];
        foreach ($cursos as $cod => $nom) {
            PlanEstudios::updateOrCreate(
                ['codCurso' => $cod],
                ['nomCurso' => $nom, 'ciclo' => 1, 'creditos' => 4, 'verCurricular' => '20182']
            );
        }

        // --- Horarios del docente ---
        $horarios = [
            ['MBIF01', 'C', 'A-265', 'LU', '07-09'],
            ['MMAT01', 'C', 'A-265', 'MA', '10-12'],
            ['MQUI01', 'C', 'LAB-01', 'VI', '08-10'],
            ['MINF01', 'C', 'VIRTUAL', 'MI', '18-20'],
        ];

        $horarioIds = [];
        foreach ($horarios as [$codCurso, $sec, $codAula, $dia, $hora]) {
            $h = Horario::firstOrCreate(
                [
                    'codCurso' => $codCurso,
                    'secCurso' => $sec,
                    'semestre' => 20251,
                    'dia' => $dia,
                    'hora' => $hora,
                ],
                [
                    'nomCurso' => $cursos[$codCurso],
                    'codAula' => $codAula,
                    'codDocente' => 1,
                    'docente' => $docente->nomDoc,
                    'teopra' => 'T',
                ]
            );
            $horarioIds[] = $h->id;
        }

        // --- Asistencias con lógica de estados ---
        $semana = CalendarioAcademico::where('codPeriodo', '20251')->orderBy('numero_semana')->first();

        DB::table('asistencia_docente')->delete();

        $estados = [
            EstadoAsistencia::PUNTUAL,
            EstadoAsistencia::TARDANZA,
            EstadoAsistencia::GENERADO,
            EstadoAsistencia::DESESTIMADO,
            EstadoAsistencia::TARDANZA,
            EstadoAsistencia::PUNTUAL,
            EstadoAsistencia::GENERADO,
            EstadoAsistencia::PUNTUAL,
        ];

        $insertedIds = [];
        foreach ($horarioIds as $i => $idHorario) {
            $estado = $estados[$i] ?? EstadoAsistencia::PUNTUAL;
            $esTardanza = $estado === EstadoAsistencia::TARDANZA;

            $id = DB::table('asistencia_docente')->insertGetId([
                'idHorario_fk' => $idHorario,
                'codDocente_fk' => $docente->codDocente_fk,
                'codAcceso_fk' => $acceso->codAcceso,
                'horEntrada' => $esTardanza ? '07:05:00' : '07:00:00',
                'horSalida' => '09:00:00',
                'minTardanza' => $esTardanza ? 5 : 0,
                'minTardanza_original' => $esTardanza ? 5 : 0,
                'fechaMarcado' => $base->copy()->addDays($i),
                'fechRegistro' => now(),
                'estado' => $estado->value,
                'estado_original' => $estado === EstadoAsistencia::DESESTIMADO ? EstadoAsistencia::GENERADO->value : null,
                'codRecuperacion' => null,
                'semana_id' => $semana->id,
                'estado_acta' => 0,
                'es_virtual' => $i === 3,
                'turno' => in_array($i, [2, 3, 7]) ? 'T' : 'M',
            ]);

            $insertedIds[$i] = $id;
        }

        // El registro DESESTIMADO referencia el original que recupera (no duplica falta)
        DB::table('asistencia_docente')
            ->where('id', $insertedIds[3])
            ->update(['codRecuperacion' => $insertedIds[0]]);

        $this->command->info('Seeder OERAAE ejecutado: '.count($horarioIds).' asistencias generadas.');
    }
}
