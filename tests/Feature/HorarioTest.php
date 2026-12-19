<?php

use App\Models\Acceso;
use App\Models\Docente;
use App\Models\Horario;

function crearDocenteConHorario(
    string $codigo,
    string $apePaterno,
    string $apeMaterno,
    string $nombres,
    string $codCurso,
    string $secCurso,
    int $semestre = 20251,
): Acceso {
    $acceso = Acceso::factory()->create([
        'codAcceso' => $codigo,
        'rol' => 'D',
        'perfil' => 'D',
        'name' => trim($apePaterno.' '.$apeMaterno.', '.$nombres),
    ]);

    Docente::create([
        'codDocente_fk' => $codigo,
        'apePaterno' => $apePaterno,
        'apeMaterno' => $apeMaterno,
        'nombres' => $nombres,
    ]);

    Horario::create([
        'codCurso' => $codCurso,
        'nomCurso' => 'CURSO DE PRUEBA',
        'secCurso' => $secCurso,
        'codAula' => 'AULA-1',
        'codDocente' => (int) preg_replace('/\D/', '', $codigo),
        'docente' => trim($apePaterno.' '.$apeMaterno.', '.$nombres),
        'teopra' => 'T',
        'hora' => '07-09',
        'dia' => 'LU',
        'semestre' => $semestre,
    ]);

    return $acceso;
}

test('un docente puede consultar los alumnos de su propia sección', function () {
    $docente = crearDocenteConHorario('D00000101', 'GARCIA', 'RODRIGUEZ', 'CARLOS', 'MBIF01', 'A');

    $this->actingAs($docente)
        ->getJson(route('horario.alumnos.api', [
            'semestre' => 20251,
            'codCurso' => 'MBIF01',
            'secCurso' => 'A',
        ]))
        ->assertOk()
        ->assertJsonPath('codCurso', 'MBIF01')
        ->assertJsonPath('secCurso', 'A')
        ->assertJsonPath('codAula', 'AULA-1')
        ->assertJsonCount(0, 'alumnos');
});

test('un docente no puede consultar los alumnos de una sección ajena', function () {
    $docentePropio = crearDocenteConHorario('D00000101', 'GARCIA', 'RODRIGUEZ', 'CARLOS', 'MBIF01', 'A');
    crearDocenteConHorario('D00000102', 'PEREZ', 'GOMEZ', 'ANA', 'MBIF02', 'B');

    $this->actingAs($docentePropio)
        ->getJson(route('horario.alumnos.api', [
            'semestre' => 20251,
            'codCurso' => 'MBIF02',
            'secCurso' => 'B',
        ]))
        ->assertForbidden()
        ->assertJsonPath('message', 'No tienes acceso a los alumnos de esta sección.');
});

test('el acceso por codigo no depende del nombre del docente', function () {
    $docente = crearDocenteConHorario('D00000101', 'GARCIA', 'RODRIGUEZ', 'CARLOS', 'MBIF01', 'A');

    Docente::where('codDocente_fk', $docente->codAcceso)
        ->update(['nombres' => 'NOMBRE ACTUALIZADO']);

    $this->actingAs($docente)
        ->getJson(route('horario.alumnos.api', [
            'semestre' => 20251,
            'codCurso' => 'MBIF01',
            'secCurso' => 'A',
        ]))
        ->assertOk();
});

test('convierte los codigos reales del seeder al numero usado por horarios', function () {
    $docente = crearDocenteConHorario('D00000001', 'GARCIA', 'RODRIGUEZ', 'CARLOS', 'MBIF01', 'A');

    $this->actingAs($docente)
        ->getJson(route('horario.alumnos.api', [
            'semestre' => 20251,
            'codCurso' => 'MBIF01',
            'secCurso' => 'A',
        ]))
        ->assertOk();
});

test('rechaza un codigo de acceso con sufijo no numerico', function () {
    $docente = crearDocenteConHorario('D00000ABC', 'GARCIA', 'RODRIGUEZ', 'CARLOS', 'MBIF01', 'A');

    $this->actingAs($docente)
        ->getJson(route('horario.alumnos.api', [
            'semestre' => 20251,
            'codCurso' => 'MBIF01',
            'secCurso' => 'A',
        ]))
        ->assertForbidden()
        ->assertJsonPath('message', 'No autorizado.');
});

test('en pantallas angostas el horario se muestra como lista de una sola columna', function () {
    $docente = crearDocenteConHorario('D00000103', 'LOPEZ', 'DIAZ', 'MARIA', 'MBIF03', 'C');

    $this->actingAs($docente)
        ->get(route('horario.docente'))
        ->assertOk()
        ->assertSee('card shadow-sm d-none d-lg-block', false)
        ->assertSee('id="listaHorario" class="d-lg-none"', false)
        ->assertSee('renderizarListaHorario', false)
        ->assertSee('item-horario-curso', false);
});
