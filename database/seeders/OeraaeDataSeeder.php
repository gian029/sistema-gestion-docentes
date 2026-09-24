<?php

namespace Database\Seeders;

use App\Enums\EstadoAsistencia;
use App\Models\Acceso;
use App\Models\Alumno;
use App\Models\AlumnoDato;
use App\Models\Aula;
use App\Models\CalendarioAcademico;
use App\Models\Docente;
use App\Models\DocenteDato;
use App\Models\Domicilio;
use App\Models\Familiar;
use App\Models\Formacion;
use App\Models\Horario;
use App\Models\Matricula;
use App\Models\PlanEstudios;
use App\Models\Semestre;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OeraaeDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $horariosRaw = json_decode(file_get_contents(public_path('json/horarios.json')), true);
        $alumnosRaw = json_decode(file_get_contents(public_path('json/alumnos.json')), true);
        $infoRaw = json_decode(file_get_contents(public_path('json/informacion.json')), true);

        // --- Cuenta administradora (rol 'A') ---
        Acceso::updateOrCreate(
            ['codAcceso' => 'A00000001'],
            [
                'clave' => Hash::make('password123'),
                'rol' => 'A',
                'perfil' => 'A',
                'name' => 'Administrador',
                'email' => 'gian999@gian.com',
                'activo' => true,
                'email_verified_at' => now(),
            ]
        );

        // --- Usuarios (administrativos) - tabla usuarios ---
        $adminConfig = [
            [
                'acceso' => 'A00000002',
                'apePaterno' => 'QUISPE',
                'apeMaterno' => 'HUAMAN',
                'nombres' => 'ROSA MARIA',
                'cargo' => 'Jefe de Registros Académicos',
                'area' => 'Registros',
                'perIngreso' => 2020,
                'email' => 'rosa@test.com',
            ],
            [
                'acceso' => 'A00000003',
                'apePaterno' => 'FLORES',
                'apeMaterno' => 'SANCHEZ',
                'nombres' => 'Luis Alberto',
                'cargo' => 'Asistente de Sistemas',
                'area' => 'Informática',
                'perIngreso' => 2021,
                'email' => 'luis@test.com',
            ],
        ];
        foreach ($adminConfig as $admin) {
            Acceso::updateOrCreate(
                ['codAcceso' => $admin['acceso']],
                [
                    'clave' => Hash::make('password123'),
                    'rol' => 'A',
                    'perfil' => 'A',
                    'name' => trim($admin['apePaterno'].' '.$admin['apeMaterno'].', '.$admin['nombres']),
                    'email' => $admin['email'],
                    'activo' => true,
                    'email_verified_at' => now(),
                ]
            );

            Usuario::updateOrCreate(
                ['codUsuario_fk' => $admin['acceso']],
                [
                    'apePaterno' => $admin['apePaterno'],
                    'apeMaterno' => $admin['apeMaterno'],
                    'nombres' => $admin['nombres'],
                    'cargo' => $admin['cargo'],
                    'area' => $admin['area'],
                    'perIngreso' => $admin['perIngreso'],
                    'email' => $admin['email'],
                    'estado' => '1',
                ]
            );
        }

        // --- Semestres derivados de horarios.json ---
        $semestres = collect($horariosRaw)->pluck('semestre')->unique()->sort()->values();
        $semestreActual = $semestres->max();
        foreach ($semestres as $codigo) {
            $anio = (int) substr((string) $codigo, 0, 4);
            $periodo = (int) substr((string) $codigo, 4, 1);
            $inicio = $periodo === 1 ? Carbon::create($anio, 3, 17) : Carbon::create($anio, 8, 10);
            $fin = $periodo === 1 ? Carbon::create($anio, 7, 25) : Carbon::create($anio, 12, 19);

            Semestre::updateOrCreate(
                ['codPeriodo' => (string) $codigo],
                [
                    'fecInicio' => $inicio,
                    'fecFinal' => $fin,
                    'verCurricular' => '20182',
                    'periodoActual' => $codigo === $semestreActual,
                ]
            );
        }

        // --- Calendario académico del semestre actual (16 semanas de lunes a domingo) ---
        $fechaIniSemestre = Semestre::where('codPeriodo', (string) $semestreActual)->value('fecInicio');
        $baseCal = Carbon::parse($fechaIniSemestre);
        for ($i = 1; $i <= 16; $i++) {
            $ini = $baseCal->copy()->addWeeks($i - 1);
            $fin = $ini->copy()->addDays(6);
            CalendarioAcademico::updateOrCreate(
                ['codPeriodo' => (string) $semestreActual, 'numero_semana' => $i],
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

        // Feriado demostrativo del semestre actual (para el calendario de asistencia)
        CalendarioAcademico::updateOrCreate(
            ['codPeriodo' => (string) $semestreActual, 'numero_semana' => 999],
            [
                'nombre_semana' => 'Feriado - Día de la Fuerza Aérea del Perú',
                'finicio' => $baseCal->copy()->addWeeks(3)->addDays(2),
                'ffinal' => $baseCal->copy()->addWeeks(3)->addDays(2),
                'actividad' => 'Feriado',
                'tipo' => 'F',
                'lectiva' => false,
            ]
        );

        // --- Aulas (las del horario.json + especiales) ---
        $aulas = collect($horariosRaw)->pluck('codAula')->unique()->sort()->values()->toArray();
        $aulas = array_merge(['VIRTUAL'], $aulas);
        foreach ($aulas as $codAula) {
            Aula::updateOrCreate(
                ['codAula' => $codAula],
                [
                    'nombre' => $codAula,
                    'capAul' => 40,
                    'proyector' => true,
                    'esVirtual' => $codAula === 'VIRTUAL',
                ]
            );
        }

        // --- Plan de estudios (cursos del horario) ---
        $cursos = collect($horariosRaw)
            ->unique('codCurso')
            ->mapWithKeys(fn ($h) => [$h['codCurso'] => $h['nomCurso']])
            ->toArray();
        foreach ($cursos as $cod => $nom) {
            PlanEstudios::updateOrCreate(
                ['codCurso' => $cod],
                ['nomCurso' => $nom, 'ciclo' => 1, 'creditos' => 4, 'verCurricular' => '20182']
            );
        }

        // --- Acceso + Docentes con datos personales ---
        // Cada usuario DOCENTE del sistema se vincula con un Docente real (email = user email).
        $docentesConfig = [
            [
                'acceso' => 'D00000001',
                'email' => 'docente@test.com',
                'dp' => $infoRaw['datosPersonales'],
            ],
            [
                'acceso' => 'D00000002',
                'email' => 'juan@test.com',
                'dp' => [
                    'nombre' => 'PEREZ RAMIREZ, JUAN CARLOS',
                    'sexo' => 'M',
                    'fechaNacimiento' => '1988-07-21',
                    'dni' => '46223344',
                    'telefonoFijo' => '01-3456789',
                    'celular' => '998112233',
                    'ruc' => '20462233441',
                    'libMilitar' => '334455',
                    'brevete' => 'B-66778',
                    'categoria' => 'AUXILIAR',
                    'tieneVehiculo' => 'S',
                    'vehiculo' => ['modelo' => 'Mazda 3', 'placa' => 'PJK-456', 'anio' => 2019, 'color' => 'Gris'],
                    'estadoCivil' => 'C',
                    'fechaMatrimonio' => '2014-11-08',
                    'grupoSanguineo' => 'A+',
                    'lugarNacimiento' => ['pais' => 'PERU', 'departamento' => 'AREQUIPA', 'provincia' => 'AREQUIPA', 'distrito' => 'JOSE LUIS BUSTAMANTE'],
                ],
            ],
            [
                'acceso' => 'D00000003',
                'email' => 'maria@test.com',
                'dp' => [
                    'nombre' => 'LOPEZ SANCHEZ, MARIA ELENA',
                    'sexo' => 'F',
                    'fechaNacimiento' => '1990-03-12',
                    'dni' => '47112255',
                    'telefonoFijo' => '01-4561234',
                    'celular' => '991234567',
                    'ruc' => '20471122559',
                    'libMilitar' => null,
                    'brevete' => 'C-11223',
                    'categoria' => 'ASOCIADO',
                    'tieneVehiculo' => 'N',
                    'vehiculo' => null,
                    'estadoCivil' => 'S',
                    'fechaMatrimonio' => null,
                    'grupoSanguineo' => 'O-',
                    'lugarNacimiento' => ['pais' => 'PERU', 'departamento' => 'LIMA', 'provincia' => 'LIMA', 'distrito' => 'SURCO'],
                ],
            ],
            [
                'acceso' => 'D00000004',
                'email' => 'ana@test.com',
                'dp' => [
                    'nombre' => 'TORRES FLORES, ANA LUCIA',
                    'sexo' => 'F',
                    'fechaNacimiento' => '1985-12-02',
                    'dni' => '45556677',
                    'telefonoFijo' => '01-7896543',
                    'celular' => '997889900',
                    'ruc' => '20455566771',
                    'libMilitar' => null,
                    'brevete' => 'D-99887',
                    'categoria' => 'PRINCIPAL',
                    'tieneVehiculo' => 'S',
                    'vehiculo' => ['modelo' => 'Hyundai Tucson', 'placa' => 'TKK-101', 'anio' => 2021, 'color' => 'Negro'],
                    'estadoCivil' => 'C',
                    'fechaMatrimonio' => '2009-04-25',
                    'grupoSanguineo' => 'B+',
                    'lugarNacimiento' => ['pais' => 'PERU', 'departamento' => 'CUSCO', 'provincia' => 'CUSCO', 'distrito' => 'WANCHAQ'],
                ],
            ],
            [
                'acceso' => 'D00000005',
                'email' => 'carlos@test.com',
                'dp' => [
                    'nombre' => 'RUIZ VARGAS, CARLOS ALBERTO',
                    'sexo' => 'M',
                    'fechaNacimiento' => '1982-09-30',
                    'dni' => '40334455',
                    'telefonoFijo' => '01-9876543',
                    'celular' => '966112233',
                    'ruc' => '20403344551',
                    'libMilitar' => '778899',
                    'brevete' => 'E-44556',
                    'categoria' => 'ASOCIADO',
                    'tieneVehiculo' => 'N',
                    'vehiculo' => null,
                    'estadoCivil' => 'C',
                    'fechaMatrimonio' => '2006-01-15',
                    'grupoSanguineo' => 'AB+',
                    'lugarNacimiento' => ['pais' => 'PERU', 'departamento' => 'LA LIBERTAD', 'provincia' => 'TRUJILLO', 'distrito' => 'VICTOR LARCO'],
                ],
            ],
        ];

        $docentes = [];
        foreach ($docentesConfig as $config) {
            $acceso = Acceso::updateOrCreate(
                ['codAcceso' => $config['acceso']],
                [
                    'clave' => Hash::make('password123'),
                    'rol' => 'D',
                    'perfil' => 'D',
                    'name' => $config['dp']['nombre'],
                    'email' => $config['email'],
                    'activo' => true,
                    'email_verified_at' => now(),
                ]
            );

            $dp = $config['dp'];
            [$apellidos, $nombres] = array_pad(explode(',', $dp['nombre'], 2), 2, '');
            [$apePaterno, $apeMaterno] = array_pad(explode(' ', trim($apellidos), 2), 2, '');

            $docente = Docente::updateOrCreate(
                ['codDocente_fk' => $acceso->codAcceso],
                [
                    'codUni' => '1',
                    'apePaterno' => $apePaterno,
                    'apeMaterno' => $apeMaterno,
                    'nombres' => trim($nombres),
                    'depAcademico' => 'FI',
                    'dedicacion' => 'TC',
                    'condicion' => 'NOMBRADO',
                    'telefono' => $dp['telefonoFijo'],
                    'celular' => $dp['celular'],
                    'email' => $config['email'],
                    'fecNacimiento' => $dp['fechaNacimiento'] ?? null,
                    'sexo' => $dp['sexo'] ?? null,
                    'estado' => '1',
                ]
            );

            DocenteDato::updateOrCreate(
                ['codDocente_fk' => $docente->codDocente_fk],
                [
                    'dni' => $dp['dni'],
                    'sexo' => $dp['sexo'],
                    'fechaNacimiento' => $dp['fechaNacimiento'],
                    'telefonoFijo' => $dp['telefonoFijo'],
                    'celular' => $dp['celular'],
                    'ruc' => $dp['ruc'],
                    'libMilitar' => $dp['libMilitar'],
                    'brevete' => $dp['brevete'],
                    'categoria' => $dp['categoria'],
                    'tieneVehiculo' => $dp['tieneVehiculo'],
                    'vehiculo' => $dp['vehiculo'],
                    'estadoCivil' => $dp['estadoCivil'],
                    'fechaMatrimonio' => $dp['fechaMatrimonio'],
                    'grupoSanguineo' => $dp['grupoSanguineo'],
                    'lugarNacimiento' => $dp['lugarNacimiento'],
                ]
            );

            // Domicilios (1-2 por docente)
            Domicilio::where('codDocente_fk', $docente->codDocente_fk)->delete();
            $domicilios = $config['acceso'] === 'D00000001'
                ? $infoRaw['domicilios']
                : $this->domiciliosDemo((int) substr($config['acceso'], -1));
            foreach ($domicilios as $dom) {
                Domicilio::create(['codDocente_fk' => $docente->codDocente_fk] + $dom);
            }

            // Familiares (2-3 por docente)
            Familiar::where('codDocente_fk', $docente->codDocente_fk)->delete();
            $familiares = $config['acceso'] === 'D00000001'
                ? array_map(fn ($f) => array_diff_key($f, ['id' => 1]), $infoRaw['familiares'])
                : $this->familiaresDemo((int) substr($config['acceso'], -1));
            foreach ($familiares as $fam) {
                Familiar::create(['codDocente_fk' => $docente->codDocente_fk] + $fam);
            }

            // Formaciones (1-2 por docente)
            Formacion::where('codDocente_fk', $docente->codDocente_fk)->delete();
            $formaciones = $config['acceso'] === 'D00000001'
                ? array_map(fn ($f) => array_diff_key($f, ['id' => 1]), $infoRaw['formacion'])
                : $this->formacionesDemo((int) substr($config['acceso'], -1));
            foreach ($formaciones as $for) {
                Formacion::create(['codDocente_fk' => $docente->codDocente_fk] + $for);
            }

            $docentes[] = $docente;
        }

        // --- Horarios asignados por docente (cursos repartidos entre los 5) ---
        Horario::query()->delete();
        // Cada curso lo dicta un único docente. Se reparten para que todos tengan
        // carga similar y al menos un horario en el semestre actual.
        $asignacionCursos = [
            'MBIF01' => 'D00000001',
            'MMAT01' => 'D00000002',
            'MFIS01' => 'D00000003',
            'MINF01' => 'D00000004',
            'MQUI01' => 'D00000005',
            'MQUI02' => 'D00000001',
            'MFIS02' => 'D00000003',
            'MINF02' => 'D00000005',
            'MEST01' => 'D00000001',
            'MMAT02' => 'D00000003',
            'MBIO02' => 'D00000002',
            'MECO01' => 'D00000003',
            'MESA02' => 'D00000004',
        ];
        $docentesPorCodigo = collect($docentes)->keyBy('codDocente_fk');
        foreach ($horariosRaw as $h) {
            unset($h['id']);
            // El codDocente numérico es herencia (no se usa para filtrar); el
            // filtrado por docente se hace por nombre (columna `docente`).
            $dueño = $docentesPorCodigo->get($asignacionCursos[$h['codCurso']] ?? 'D00000001');
            $h['docente'] = trim($dueño->apePaterno.' '.$dueño->apeMaterno.', '.$dueño->nombres);
            Horario::create($h);
        }

        // --- Alumnos y matrículas (de alumnos.json) + accesos ALUMNO ---
        $codigos = [];
        $matriculas = [];
        foreach ($alumnosRaw as $grupo) {
            foreach ($grupo['alumnos'] as $al) {
                $codigos[$al['cod']] = $al;
                $matriculas[] = [
                    'codAlumno_fk' => $al['cod'],
                    'codCurso' => $grupo['codCurso'],
                    'secCurso' => $grupo['secCurso'],
                    'semestre' => $grupo['semestre'],
                ];
            }
        }

        foreach ($codigos as $cod => $al) {
            Acceso::updateOrCreate(
                ['codAcceso' => $cod],
                [
                    'clave' => Hash::make('password'),
                    'rol' => 'U',
                    'perfil' => 'U',
                    'name' => $al['apellidos'].', '.$al['nombres'],
                    'email' => null,
                    'activo' => true,
                ]
            );

            [$apePaterno, $apeMaterno] = array_pad(explode(' ', $al['apellidos'], 2), 2, '');
            Alumno::updateOrCreate(
                ['codAlumno_fk' => $cod],
                [
                    'especialidad' => $al['especialidad'],
                    'apePaterno' => $apePaterno,
                    'apeMaterno' => $apeMaterno,
                    'nombres' => $al['nombres'],
                    'perIngreso' => (int) substr($cod, 0, 4),
                    'dni' => '7'.substr($cod, -7),
                    'email' => $al['email'],
                    'usuSistema' => 'SISTEMA',
                ]
            );

            AlumnoDato::updateOrCreate(
                ['codAlumno_fk' => $cod],
                [
                    'condicion' => $al['condicion'],
                    'actFisica' => true,
                    'actVirtual' => true,
                ]
            );
        }

        Matricula::query()->delete();
        foreach ($matriculas as $mat) {
            $sem = (string) $mat['semestre'];
            Matricula::create($mat + ['fecIngreso' => Semestre::where('codPeriodo', $sem)->value('fecInicio')]);
        }

        // --- Asistencias demo del semestre actual (por semana lectiva, un set por docente) ---
        $this->sembrarAsistencias($semestreActual, $docentes);

        $this->command->info('Seeder OERAAE completo: '.count($horariosRaw).' horarios, '.count($codigos).' alumnos, '.count($matriculas).' matrículas, '.count($docentes).' docentes.');
    }

    /**
     * Genera asistencias demostrativas para el semestre actual, una serie por docente.
     *
     * Se anclan a las últimas semanas relativas a la fecha de hoy para que el
     * calendario y la lista de cursos del día reflejen actividad reciente.
     *
     * @param  Collection<int, Docente>  $docentes
     */
    private function sembrarAsistencias(int $semestreActual, $docentes): void
    {
        DB::table('asistencia_docente')->delete();

        $diasMap = ['LU' => 0, 'MA' => 1, 'MI' => 2, 'JU' => 3, 'VI' => 4, 'SA' => 5];

        $rotacion = [
            EstadoAsistencia::PUNTUAL,
            EstadoAsistencia::PUNTUAL,
            EstadoAsistencia::TARDANZA,
            EstadoAsistencia::PUNTUAL,
            EstadoAsistencia::FALTA,
            EstadoAsistencia::GENERADO,
            EstadoAsistencia::PUNTUAL,
            EstadoAsistencia::TARDANZA,
        ];

        $hoy = Carbon::now()->startOfDay();
        $inicioSemanaActual = $hoy->copy()->startOfWeek(Carbon::MONDAY);
        $semanaReal = CalendarioAcademico::where('codPeriodo', (string) $semestreActual)
            ->orderByDesc('numero_semana')
            ->first();

        // Semanas [actual] y [actual-1, actual-2, actual-3]: actividad reciente
        $semanasRelativas = [0, -1, -2, -3];
        $numSemanas = count($semanasRelativas);

        $totalInsertados = 0;

        foreach ($docentes as $docente) {
            $horarios = Horario::where('semestre', $semestreActual)
                ->where('docente', trim($docente->apePaterno.' '.$docente->apeMaterno.', '.$docente->nombres))
                ->orderBy('dia')
                ->orderBy('hora')
                ->get();

            $index = 0;
            $insertedIds = [];
            $indexNum = 0;

            foreach ($semanasRelativas as $offsetSemanas) {
                $lunes = $inicioSemanaActual->copy()->addWeeks($offsetSemanas);
                $numSemana = $numSemanas - $indexNum;

                foreach ($horarios as $horario) {
                    $offsetDia = $diasMap[$horario->dia] ?? null;
                    if ($offsetDia === null) {
                        continue;
                    }

                    // No generar en el futuro (solo fuera del alcance del offset actual hacia atrás)
                    $fecha = $lunes->copy()->addDays($offsetDia);
                    if ($fecha->gt($hoy)) {
                        continue;
                    }

                    $horaActual = (int) substr($horario->hora, 0, 2);
                    $estado = $rotacion[$index % count($rotacion)];
                    $esTardanza = $estado === EstadoAsistencia::TARDANZA;

                    $id = DB::table('asistencia_docente')->insertGetId([
                        'idHorario_fk' => $horario->id,
                        'codDocente_fk' => $docente->codDocente_fk,
                        'codAcceso_fk' => $docente->codDocente_fk,
                        'horEntrada' => $esTardanza
                            ? sprintf('%02d:%02d:%02d', $horaActual, 5, 0)
                            : sprintf('%02d:00:00', $horaActual),
                        'horSalida' => sprintf('%02d:00:00', (int) substr($horario->hora, 3, 2)),
                        'minTardanza' => $esTardanza ? 5 : 0,
                        'minTardanza_original' => $esTardanza ? 5 : 0,
                        'fechaMarcado' => $fecha,
                        'fechRegistro' => $fecha->copy()->setTime(8, 0),
                        'tema' => "Tema de la sesión semana {$numSemana}",
                        'estado' => $estado->value,
                        'estado_original' => null,
                        'codRecuperacion' => null,
                        'semana_id' => $semanaReal?->id,
                        'estado_acta' => 0,
                        'es_virtual' => $horario->codAula === 'VIRTUAL',
                        'turno' => $horaActual < 12 ? 'M' : 'T',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $insertedIds[] = $id;
                    $index++;
                }

                $indexNum++;
            }

            // Marcar el primer registro como recuperable (para la lógica DESESTIMADO → GENERADO)
            if (count($insertedIds) > 1) {
                DB::table('asistencia_docente')
                    ->where('id', $insertedIds[0])
                    ->update(['codRecuperacion' => $insertedIds[1]]);
            }

            $totalInsertados += count($insertedIds);
        }

        $this->command->info('Asistencias demo del semestre '.$semestreActual.': '.$totalInsertados.' registros.');
    }

    /**
     * Domicilios demo para los docentes adicionales.
     */
    private function domiciliosDemo(int $n): array
    {
        $distritos = ['CERCADO DE LIMA', 'MIRAFLORES', 'SAN BORJA', 'LA MOLINA', 'TRUJILLO CERCADO'];
        $via = ['AV', 'JR', 'CA'];

        return [
            [
                'orden' => 1,
                'pais' => 'PERU',
                'dirExtranjera' => '-',
                'departamento' => $n % 2 === 0 ? 'LIMA' : 'AREQUIPA',
                'provincia' => $n % 2 === 0 ? 'LIMA' : 'AREQUIPA',
                'distrito' => $distritos[$n % count($distritos)],
                'tipoVia' => $via[$n % count($via)],
                'nombreVia' => $n % 2 === 0 ? 'Los Girasoles' : 'El Sol',
                'tipo' => $n % 2 === 0 ? 'C' : 'D',
                'numeroInmueble' => (string) ($n * 100 + 5),
            ],
            [
                'orden' => 2,
                'pais' => 'PERU',
                'dirExtranjera' => '-',
                'departamento' => 'LIMA',
                'provincia' => 'LIMA',
                'distrito' => $distritos[($n + 1) % count($distritos)],
                'tipoVia' => 'AV',
                'nombreVia' => 'Condominio Los Parques',
                'tipo' => 'D',
                'numeroInmueble' => (string) ($n * 100 + 7),
            ],
        ];
    }

    /**
     * Familiares demo para los docentes adicionales.
     */
    private function familiaresDemo(int $n): array
    {
        $madres = ['GARCIA LOPEZ, ROSA', 'SANCHEZ GOMEZ, NORMA', 'FLORES CASTRO, LUCIA', 'VARGAS DIAZ, ELENA'];
        $padres = ['PEREZ NUÑEZ, JUAN', 'LOPEZ RAMOS, FELIX', 'TORRES SALAS, LUIS', 'RUIZ MENDOZA, ANDRES'];

        return [
            $n % 2 === 0
                ? [
                    'nombre' => $madres[$n % count($madres)],
                    'parentesco' => 'MADRE',
                    'estadoCivil' => 'C',
                    'nivelEstudios' => 'SECUNDARIA',
                    'ocupacion' => 'Ama de casa',
                    'depende' => 'N',
                ]
                : [
                    'nombre' => $padres[$n % count($padres)],
                    'parentesco' => 'PADRE',
                    'estadoCivil' => 'C',
                    'nivelEstudios' => 'TECNICA',
                    'ocupacion' => 'Independiente',
                    'depende' => 'N',
                ],
            [
                'nombre' => 'FIGUEROA VEGA, CAMILA',
                'parentesco' => 'HIJO',
                'estadoCivil' => 'S',
                'nivelEstudios' => 'SECUNDARIA',
                'ocupacion' => 'Estudiante',
                'depende' => 'S',
            ],
        ];
    }

    /**
     * Formaciones demo para los docentes adicionales.
     */
    private function formacionesDemo(int $n): array
    {
        $especialidades = ['INGENIERIA DE SOFTWARE', 'MATEMATICAS PURAS', 'REDES Y SEGURIDAD', 'GESTION ACADEMICA'];

        return [
            [
                'tipo' => 'PROFESIONAL',
                'pais' => 'PERU',
                'universidad' => $n % 2 === 0 ? 'UNIVERSIDAD NACIONAL DE INGENIERIA' : 'UNIVERSIDAD NACIONAL DE SAN AGUSTIN',
                'especialidad' => $especialidades[$n % count($especialidades)],
                'fechaInicio' => '2005-04-01',
                'fechaFinal' => '2010-12-20',
                'grado' => 'INGENIERO',
                'documento' => 'titulo.pdf',
            ],
            [
                'tipo' => 'MAESTRIA',
                'pais' => 'PERU',
                'universidad' => $n % 2 === 0 ? 'PONTIFICIA UNIVERSIDAD CATOLICA DEL PERU' : 'UNIVERSIDAD NACIONAL MAYOR DE SAN MARCOS',
                'especialidad' => $especialidades[($n + 1) % count($especialidades)],
                'fechaInicio' => '2012-04-01',
                'fechaFinal' => '2014-12-15',
                'grado' => 'MAGISTER',
                'documento' => 'maestria.pdf',
            ],
        ];
    }
}
