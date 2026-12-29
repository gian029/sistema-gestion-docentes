<?php

use App\Http\Controllers\ExportController;
use App\Models\Acceso;
use App\Models\AsistenciaDocente;
use App\Models\Docente;
use App\Models\DocenteDato;
use App\Models\Domicilio;
use App\Models\Familiar;
use App\Models\Formacion;
use App\Models\Horario;
use App\Models\Semestre;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

function crearDocenteParaExportacion(string $codigo, string $nombre = 'ANA TORRES'): Acceso
{
    $acceso = Acceso::factory()->create([
        'codAcceso' => $codigo,
        'rol' => 'D',
        'perfil' => 'D',
        'name' => $nombre,
        'email' => strtolower(str_replace(' ', '.', $nombre)).'@example.test',
    ]);

    Docente::create([
        'codDocente_fk' => $codigo,
        'apePaterno' => 'TORRES',
        'apeMaterno' => 'RAMOS',
        'nombres' => $nombre === 'ANA TORRES' ? 'ANA' : $nombre,
        'email' => strtolower(str_replace(' ', '.', $nombre)).'@example.test',
    ]);

    return $acceso;
}

function leerLibroExcel(BinaryFileResponse $respuesta): Spreadsheet
{
    $ruta = $respuesta->getFile()->getPathname();

    return IOFactory::load($ruta);
}

test('la exportación de horario usa el código docente aunque el nombre del horario esté desactualizado', function () {
    $docente = crearDocenteParaExportacion('D00001001');

    Horario::create([
        'codCurso' => 'MBIF01',
        'nomCurso' => 'BIOLOGÍA CELULAR',
        'secCurso' => 'A',
        'codAula' => 'AULA-1',
        'codDocente' => 1001,
        'docente' => 'NOMBRE ANTIGUO',
        'teopra' => 'T',
        'hora' => '07-09',
        'dia' => 'LU',
        'semestre' => 20251,
    ]);

    $respuesta = $this->actingAs($docente)
        ->get(route('export.horario.excel', ['semestre' => 20251]))
        ->assertOk()
        ->assertDownload('Horario_Docente.xlsx')
        ->baseResponse;

    $hoja = leerLibroExcel($respuesta)->getActiveSheet();

    expect($hoja->getCell('A2')->getValue())->toBe('MBIF01')
        ->and($hoja->getCell('F2')->getValue())->toBe('TORRES RAMOS, ANA')
        ->and($hoja->getCell('J2')->getValue())->toBe(20251);

    $this->actingAs($docente)
        ->get(route('export.horario.pdf', ['semestre' => 20251]))
        ->assertOk()
        ->assertDownload('Horario_Docente.pdf');
});

test('las exportaciones de asistencia incluyen fecha y no fallan con marcaciones sin fecha', function () {
    $docente = crearDocenteParaExportacion('D00001002');

    Semestre::create([
        'codPeriodo' => '20251',
        'fecInicio' => '2025-03-01',
        'fecFinal' => '2025-07-31',
        'periodoActual' => true,
    ]);

    $horario = Horario::create([
        'codCurso' => 'MBIF02',
        'nomCurso' => 'BIOLOGÍA',
        'secCurso' => 'B',
        'codAula' => 'AULA-2',
        'codDocente' => 1002,
        'docente' => 'TORRES RAMOS, ANA',
        'teopra' => 'T',
        'hora' => '09-11',
        'dia' => 'MA',
        'semestre' => 20251,
    ]);

    AsistenciaDocente::create([
        'idHorario_fk' => $horario->id,
        'codDocente_fk' => $docente->codAcceso,
        'fechaMarcado' => null,
        'estado' => 0,
    ]);

    AsistenciaDocente::create([
        'idHorario_fk' => $horario->id,
        'codDocente_fk' => $docente->codAcceso,
        'fechaMarcado' => '2025-05-12',
        'estado' => 1,
    ]);

    $respuesta = $this->actingAs($docente)
        ->get(route('export.asistencia.excel'))
        ->assertOk()
        ->assertDownload('Asistencia_Docente.xlsx')
        ->baseResponse;

    $hoja = leerLibroExcel($respuesta)->getActiveSheet();

    expect($hoja->getCell('C1')->getValue())->toBe('FECHA')
        ->and($hoja->getCell('C2')->getValue())->toBe('Sin fecha')
        ->and($hoja->getCell('C3')->getValue())->toBe('12/05/2025');

    $this->actingAs($docente)
        ->get(route('export.asistencia.pdf'))
        ->assertOk()
        ->assertDownload('Asistencia_Docente.pdf');
});

test('la exportación Excel de información contiene hojas personales, domicilios, familiares y formación del docente autenticado', function () {
    $docente = crearDocenteParaExportacion('D00001003');
    $ficha = Docente::where('codDocente_fk', $docente->codAcceso)->firstOrFail();

    DocenteDato::create([
        'codDocente_fk' => $docente->codAcceso,
        'dni' => '12345678',
        'sexo' => 'F',
        'fechaNacimiento' => '1985-04-03',
        'celular' => '987654321',
        'tieneVehiculo' => 'S',
        'vehiculo' => ['modelo' => 'Auto', 'placa' => 'ABC123'],
        'lugarNacimiento' => ['pais' => 'Perú', 'departamento' => 'Lima'],
    ]);
    Domicilio::create([
        'codDocente_fk' => $ficha->codDocente_fk,
        'orden' => 1,
        'pais' => 'Perú',
        'departamento' => 'Lima',
        'provincia' => 'Lima',
        'distrito' => 'Chaclacayo',
        'nombreVia' => 'Av. Principal',
    ]);
    Familiar::create([
        'codDocente_fk' => $ficha->codDocente_fk,
        'nombre' => 'FAMILIAR DE PRUEBA',
        'parentesco' => 'Hijo',
        'depende' => 'S',
    ]);
    Formacion::create([
        'codDocente_fk' => $ficha->codDocente_fk,
        'tipo' => 'MAESTRIA',
        'pais' => 'Perú',
        'universidad' => 'Universidad de Prueba',
        'especialidad' => 'Educación',
    ]);

    $respuesta = $this->actingAs($docente)
        ->get(route('export.informacion.excel'))
        ->assertOk()
        ->assertDownload('Informacion_Docente.xlsx')
        ->baseResponse;

    $libro = leerLibroExcel($respuesta);

    expect($libro->getSheetNames())->toBe(['Datos personales', 'Domicilios', 'Familiares', 'Formación'])
        ->and($libro->getSheetByName('Datos personales')->toArray())->toContain(['Nombre', 'TORRES RAMOS, ANA'])
        ->and($libro->getSheetByName('Datos personales')->toArray())->toContain(['DNI', '12345678'])
        ->and($libro->getSheetByName('Domicilios')->getCell('H2')->getValue())->toBe('Av. Principal')
        ->and($libro->getSheetByName('Familiares')->getCell('A2')->getValue())->toBe('FAMILIAR DE PRUEBA')
        ->and($libro->getSheetByName('Formación')->getCell('A2')->getValue())->toBe('Maestría');
});

test('la exportación PDF de información presenta todas las secciones y admite datos vacíos', function () {
    $docente = crearDocenteParaExportacion('D00001004');

    $this->actingAs($docente)
        ->get(route('export.informacion.pdf'))
        ->assertOk()
        ->assertDownload('Informacion_Docente.pdf');

    $html = view('exportaciones.pdf.informacion', [
        'nombre' => 'DOCENTE DE PRUEBA',
        'personales' => [],
        'domicilios' => [],
        'familiares' => [],
        'formaciones' => [],
    ])->render();

    expect($html)
        ->toContain('Datos personales')
        ->toContain('Domicilios')
        ->toContain('Familiares')
        ->toContain('Formación profesional')
        ->toContain('No hay datos personales registrados.');
});

test('el acta PDF no falla si la sesión no tiene fecha y advierte que la asistencia no es histórica', function () {
    $docente = crearDocenteParaExportacion('D00001005');
    $horario = Horario::create([
        'codCurso' => 'MBIF05',
        'nomCurso' => 'CURSO DE PRUEBA',
        'secCurso' => 'A',
        'codAula' => 'AULA-5',
        'codDocente' => 1005,
        'docente' => 'TORRES RAMOS, ANA',
        'teopra' => 'T',
        'hora' => '07-09',
        'dia' => 'LU',
        'semestre' => 20251,
    ]);
    $asistencia = AsistenciaDocente::create([
        'idHorario_fk' => $horario->id,
        'codDocente_fk' => $docente->codAcceso,
        'fechaMarcado' => null,
        'estado' => 0,
    ]);

    $this->actingAs($docente)
        ->get(route('export.asistencia.acta.pdf', $asistencia))
        ->assertOk()
        ->assertDownload('Acta_MBIF05_A_S1.pdf');

    expect(file_get_contents(resource_path('views/exportaciones/pdf/acta.blade.php')))
        ->toContain('no un histórico por sesión');
});

test('el acta PDF usa la identificación de la UNI y de la Facultad de Ingeniería Mecánica', function () {
    $docente = crearDocenteParaExportacion('D00001006');
    $horario = Horario::create([
        'codCurso' => 'MBIF06',
        'nomCurso' => 'CURSO DE PRUEBA',
        'secCurso' => 'A',
        'codAula' => 'AULA-6',
        'codDocente' => 1006,
        'docente' => 'TORRES RAMOS, ANA',
        'teopra' => 'T',
        'hora' => '07-09',
        'dia' => 'LU',
        'semestre' => 20251,
    ]);
    $asistencia = AsistenciaDocente::create([
        'idHorario_fk' => $horario->id,
        'codDocente_fk' => $docente->codAcceso,
        'fechaMarcado' => null,
        'estado' => 0,
    ]);

    $this->actingAs($docente)
        ->get(route('export.asistencia.acta.pdf', $asistencia))
        ->assertOk()
        ->assertDownload('Acta_MBIF06_A_S1.pdf');

    expect(ExportController::INSTITUCION)->toBe('Universidad Nacional de Ingeniería')
        ->and(ExportController::FACULTAD)->toBe('Facultad de Ingeniería Mecánica')
        ->and(ExportController::DEPARTAMENTO)->toBe('Oficina de Estadística, Registros Académicos y Apoyo a la Enseñanza');
});

test('el export de información no incluye datos de otro docente', function () {
    $docente = crearDocenteParaExportacion('D00001006');
    $otro = crearDocenteParaExportacion('D00001007', 'OTRA PERSONA');
    DocenteDato::create(['codDocente_fk' => $otro->codAcceso, 'dni' => '87654321']);

    $respuesta = $this->actingAs($docente)
        ->get(route('export.informacion.excel'))
        ->assertOk()
        ->baseResponse;
    $libro = leerLibroExcel($respuesta);

    expect($libro->getSheetByName('Datos personales')->toArray())
        ->not->toContain(['DNI', '87654321']);
});
