<?php

use App\Enums\EstadoSolicitud;
use App\Enums\TipoSolicitud;
use App\Models\Acceso;
use App\Models\Alumno;
use App\Models\AlumnoDato;
use App\Models\AsistenciaDocente;
use App\Models\AuditoriaAsistenciaAlumno;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Matricula;
use App\Models\PlanEstudios;
use App\Models\SolicitudAsistenciaAlumno;
use Illuminate\Http\UploadedFile;

function prepararSesionParaImportarSolicitudes(string $codDocente = 'D00009001', string $codAlumno = 'U00009001'): array
{
    $docente = Acceso::factory()->create([
        'codAcceso' => $codDocente,
        'rol' => 'D',
        'perfil' => 'D',
    ]);

    Docente::create([
        'codDocente_fk' => $codDocente,
        'apePaterno' => 'TORRES',
        'apeMaterno' => 'RAMOS',
        'nombres' => 'ANA',
    ]);

    $horario = Horario::create([
        'codCurso' => 'MBIF01',
        'nomCurso' => 'BIOLOGÍA CELULAR',
        'secCurso' => 'A',
        'codAula' => 'AULA-1',
        'codDocente' => (int) preg_replace('/\D/', '', $codDocente),
        'docente' => 'TORRES RAMOS, ANA',
        'teopra' => 'T',
        'hora' => '09-11',
        'dia' => 'LU',
        'semestre' => 20261,
    ]);

    $asistencia = AsistenciaDocente::create([
        'idHorario_fk' => $horario->id,
        'codDocente_fk' => $codDocente,
        'fechaMarcado' => '2026-03-09',
        'horEntrada' => '09:00:00',
        'horSalida' => '11:00:00',
        'estado' => 0,
    ]);

    PlanEstudios::create([
        'codCurso' => 'MBIF01',
        'nomCurso' => 'BIOLOGÍA CELULAR',
    ]);

    Acceso::factory()->create([
        'codAcceso' => $codAlumno,
        'rol' => 'U',
        'perfil' => 'U',
    ]);

    Alumno::create([
        'codAlumno_fk' => $codAlumno,
        'especialidad' => 'MB',
        'apePaterno' => 'PEREZ',
        'apeMaterno' => 'GOMEZ',
        'nombres' => 'LUIS',
        'usuSistema' => 'test',
    ]);

    Matricula::create([
        'codAlumno_fk' => $codAlumno,
        'codCurso' => 'MBIF01',
        'secCurso' => 'A',
        'fecIngreso' => '2026-03-01',
        'semestre' => '20261',
    ]);

    return [$docente, $asistencia, $codAlumno];
}

function archivoCsvDeSolicitudes(array $filas): UploadedFile
{
    $contenido = "CODIGO,TIPO,MOTIVO,DESCRIPCION,FECHA,ESTADO\n".implode("\n", $filas)."\n";

    return UploadedFile::fake()->createWithContent('solicitudes.csv', $contenido);
}

test('la importación no permite aprobar ni rechazar solicitudes desde el Excel', function () {
    [$docente, $asistencia, $codAlumno] = prepararSesionParaImportarSolicitudes();

    $this->actingAs($docente)
        ->postJson(route('asistencia.solicitudes.importar', $asistencia), [
            'archivo' => archivoCsvDeSolicitudes([
                "{$codAlumno},INASISTENCIA,Descanso médico,Certificado,09/03/2026,APROBADA",
                "{$codAlumno},TARDANZA,Tráfico,Llegó tarde,09/03/2026,PENDIENTE",
            ]),
        ])
        ->assertOk()
        ->assertJsonPath('insertadas', 1)
        ->assertJsonPath('ignoradas', 1);

    $solicitud = SolicitudAsistenciaAlumno::sole();

    expect($solicitud->tipo)->toBe(TipoSolicitud::TARDANZA)
        ->and($solicitud->estado)->toBe(EstadoSolicitud::PENDIENTE)
        ->and($solicitud->resuelto_por)->toBeNull()
        ->and($solicitud->fecha_resolucion)->toBeNull()
        ->and(AlumnoDato::count())->toBe(0)
        ->and(AuditoriaAsistenciaAlumno::count())->toBe(0);
});

test('reimportar una solicitud aprobada conserva su estado y solo actualiza los datos', function () {
    [$docente, $asistencia, $codAlumno] = prepararSesionParaImportarSolicitudes('D00009002', 'U00009002');

    $solicitud = SolicitudAsistenciaAlumno::create([
        'id_asistencia_fk' => $asistencia->id,
        'codAlumno_fk' => $codAlumno,
        'tipo' => TipoSolicitud::INASISTENCIA,
        'motivo' => 'Motivo anterior',
        'fecha_solicitud' => '2026-03-09',
        'estado' => EstadoSolicitud::APROBADA,
        'resuelto_por' => $docente->codAcceso,
        'fecha_resolucion' => now(),
    ]);

    $this->actingAs($docente)
        ->postJson(route('asistencia.solicitudes.importar', $asistencia), [
            'archivo' => archivoCsvDeSolicitudes([
                "{$codAlumno},INASISTENCIA,Motivo actualizado,Reimportada,09/03/2026,PENDIENTE",
            ]),
        ])
        ->assertOk()
        ->assertJsonPath('actualizadas', 1)
        ->assertJsonPath('ignoradas', 0);

    $solicitud->refresh();

    expect($solicitud->estado)->toBe(EstadoSolicitud::APROBADA)
        ->and($solicitud->motivo)->toBe('Motivo actualizado')
        ->and($solicitud->resuelto_por)->toBe($docente->codAcceso);
});
