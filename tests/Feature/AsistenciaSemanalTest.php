<?php

use App\Models\Acceso;
use App\Models\AsistenciaDocente;
use App\Models\CalendarioAcademico;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Semestre;
use Carbon\Carbon;

function crearDocenteParaAsistenciaSemanal(string $codigo): Acceso
{
    $acceso = Acceso::factory()->create([
        'codAcceso' => $codigo,
        'rol' => 'D',
        'perfil' => 'D',
    ]);

    Docente::create([
        'codDocente_fk' => $codigo,
        'apePaterno' => 'TORRES',
        'apeMaterno' => 'RAMOS',
        'nombres' => 'ANA',
    ]);

    return $acceso;
}

function crearSemestreLectivoParaAsistencia(): Semestre
{
    $semestre = Semestre::create([
        'codPeriodo' => '20261',
        'fecInicio' => '2026-03-02',
        'fecFinal' => '2026-03-29',
        'periodoActual' => true,
    ]);

    foreach ([
        ['2026-03-02', '2026-03-08'],
        ['2026-03-09', '2026-03-15'],
        ['2026-03-16', '2026-03-22'],
        ['2026-03-23', '2026-03-29'],
    ] as $indice => [$inicio, $fin]) {
        CalendarioAcademico::create([
            'codPeriodo' => $semestre->codPeriodo,
            'numero_semana' => $indice + 1,
            'finicio' => $inicio,
            'ffinal' => $fin,
            'tipo' => 'L',
            'lectiva' => true,
        ]);
    }

    return $semestre;
}

function crearHorarioSemanal(Acceso $docente, string $curso = 'MBIF01', int $semestre = 20261): Horario
{
    return Horario::create([
        'codCurso' => $curso,
        'nomCurso' => 'BIOLOGÍA CELULAR',
        'secCurso' => 'A',
        'codAula' => 'AULA-1',
        'codDocente' => (int) substr($docente->codAcceso, 1),
        'docente' => 'NOMBRE ANTIGUO',
        'teopra' => 'T',
        'hora' => '09-11',
        'dia' => 'LU',
        'semestre' => $semestre,
    ]);
}

test('la lista diaria usa las ocurrencias de hoy y no repite cursos de una semana anterior', function () {
    $docente = crearDocenteParaAsistenciaSemanal('D00003001');
    crearSemestreLectivoParaAsistencia();
    $horario = crearHorarioSemanal($docente);

    AsistenciaDocente::create([
        'idHorario_fk' => $horario->id,
        'codDocente_fk' => $docente->codAcceso,
        'fechaMarcado' => '2026-03-09',
        'horEntrada' => '09:00:00',
        'horSalida' => '11:00:00',
        'estado' => 0,
    ]);

    $this->travelTo(Carbon::parse('2026-03-16 10:00:00', 'America/Lima'));

    $respuesta = $this->actingAs($docente)
        ->getJson(route('asistencia.api'))
        ->assertOk()
        ->assertJsonPath('fechaHoy', '2026-03-16')
        ->assertJsonCount(1, 'cursosHoy')
        ->assertJsonPath('cursosHoy.0.fecha', '2026-03-16')
        ->assertJsonPath('cursosHoy.0.id', null)
        ->assertJsonPath('cursosHoy.0.estado', 'PROGRAMADA');

    expect(collect($respuesta->json('eventos'))->where('fecha', '2026-03-09')->count())->toBe(1)
        ->and(collect($respuesta->json('eventos'))->where('fecha', '2026-03-16')->count())->toBe(1);

    $this->travelBack();
});

test('al abrir una ocurrencia se crea una sola sesión y las siguientes aperturas reutilizan la misma', function () {
    $docente = crearDocenteParaAsistenciaSemanal('D00003002');
    crearSemestreLectivoParaAsistencia();
    $horario = crearHorarioSemanal($docente);

    $this->travelTo(Carbon::parse('2026-03-09 08:00:00', 'America/Lima'));
    $this->actingAs($docente);

    $primera = $this->postJson(route('asistencia.sesion.asegurar'), [
        'idHorario' => $horario->id,
        'fecha' => '2026-03-16',
    ])->assertOk()
        ->assertJsonPath('estado', 'PROGRAMADA')
        ->assertJsonPath('fecha', '2026-03-16')
        ->assertJsonPath('curso', 'MBIF01 - BIOLOGÍA CELULAR');

    $segunda = $this->postJson(route('asistencia.sesion.asegurar'), [
        'idHorario' => $horario->id,
        'fecha' => '2026-03-16',
    ])->assertOk();

    expect($segunda->json('id'))->toBe($primera->json('id'))
        ->and(AsistenciaDocente::where('idHorario_fk', $horario->id)->whereDate('fechaMarcado', '2026-03-16')->count())->toBe(1);

    $this->putJson(route('asistencia.alumnos.update', $primera->json('id')), [])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'No se puede registrar asistencia antes de la fecha de la clase.');

    $this->travelBack();
});

test('no se puede crear una sesión de un horario ajeno, fuera del semestre o en feriado', function () {
    $docente = crearDocenteParaAsistenciaSemanal('D00003003');
    $otroDocente = crearDocenteParaAsistenciaSemanal('D00003004');
    crearSemestreLectivoParaAsistencia();
    $horarioPropio = crearHorarioSemanal($docente);
    $horarioAjeno = crearHorarioSemanal($otroDocente, 'MBIF02');
    CalendarioAcademico::create([
        'codPeriodo' => '20261',
        'numero_semana' => 99,
        'finicio' => '2026-03-16',
        'ffinal' => '2026-03-16',
        'tipo' => 'F',
        'lectiva' => false,
    ]);

    $this->actingAs($docente)
        ->postJson(route('asistencia.sesion.asegurar'), ['idHorario' => $horarioAjeno->id, 'fecha' => '2026-03-16'])
        ->assertNotFound();

    $this->postJson(route('asistencia.sesion.asegurar'), ['idHorario' => $horarioPropio->id, 'fecha' => '2026-04-06'])
        ->assertUnprocessable();

    $this->postJson(route('asistencia.sesion.asegurar'), ['idHorario' => $horarioPropio->id, 'fecha' => '2026-03-16'])
        ->assertUnprocessable();

    expect(AsistenciaDocente::count())->toBe(0);
});

test('el API de horario devuelve las fechas de los semestres del docente y la vista permite navegar semanas', function () {
    $docente = crearDocenteParaAsistenciaSemanal('D00003005');
    crearSemestreLectivoParaAsistencia();
    $horario = crearHorarioSemanal($docente);
    $horario->update(['docente' => 'NOMBRE ANTIGUO']);

    $this->actingAs($docente)
        ->getJson(route('horario.api'))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.codCurso', 'MBIF01');

    $this->getJson(route('horario.semestres.api'))
        ->assertOk()
        ->assertJsonPath('0.codPeriodo', '20261')
        ->assertJsonPath('0.fecInicio', '2026-03-02')
        ->assertJsonPath('0.fecFinal', '2026-03-29')
        ->assertJsonPath('0.periodoActual', true);

    $this->get(route('horario.docente'))
        ->assertOk()
        ->assertSee('Semana actual')
        ->assertSee('id="semanaActual"', false)
        ->assertSee('id="semanaAnterior"', false)
        ->assertSee('id="semanaSiguiente"', false)
        ->assertSee('id="rangoSemana"', false);
});

test('las clases se mantienen hasta el final del semestre aunque el calendario solo registre las primeras semanas', function () {
    $docente = crearDocenteParaAsistenciaSemanal('D00003006');
    $semestre = Semestre::create([
        'codPeriodo' => '20262',
        'fecInicio' => '2026-08-10',
        'fecFinal' => '2027-02-28',
        'periodoActual' => true,
    ]);

    // Como en producción: el calendario solo trae las primeras semanas,
    // pero las clases deben seguir hasta la fecha final del semestre.
    foreach ([
        ['2026-08-10', '2026-08-16'],
        ['2026-08-17', '2026-08-23'],
    ] as $indice => [$inicio, $fin]) {
        CalendarioAcademico::create([
            'codPeriodo' => $semestre->codPeriodo,
            'numero_semana' => $indice + 1,
            'finicio' => $inicio,
            'ffinal' => $fin,
            'tipo' => 'L',
            'lectiva' => true,
        ]);
    }

    $horario = crearHorarioSemanal($docente, 'MBIF01', 20262);

    $this->travelTo(Carbon::parse('2027-02-22 08:00:00', 'America/Lima'));

    $respuesta = $this->actingAs($docente)
        ->getJson(route('asistencia.api'))
        ->assertOk()
        ->assertJsonPath('fechaHoy', '2027-02-22')
        ->assertJsonCount(1, 'cursosHoy')
        ->assertJsonPath('cursosHoy.0.fecha', '2027-02-22');

    $fechas = collect($respuesta->json('eventos'))->pluck('fecha');

    expect($fechas)->toContain('2026-12-07')
        ->and($fechas)->toContain('2027-02-22')
        ->and($fechas)->not->toContain('2027-03-01');

    $this->postJson(route('asistencia.sesion.asegurar'), [
        'idHorario' => $horario->id,
        'fecha' => '2027-02-22',
    ])->assertOk();

    $this->assertDatabaseHas('asistencia_docente', [
        'idHorario_fk' => $horario->id,
        'fechaMarcado' => '2027-02-22',
        'semana_id' => null,
    ]);

    $this->travelBack();
});
