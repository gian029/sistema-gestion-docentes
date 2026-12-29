<?php

function contenidoVista(string $ruta): string
{
    return file_get_contents(resource_path('views/'.$ruta));
}

test('las vistas antiguas escapan los datos antes de usar innerHTML', function () {
    $layout = contenidoVista('layouts/app.blade.php');
    $horario = contenidoVista('horario/docente.blade.php');
    $asistencia = contenidoVista('asistencia/docente.blade.php');
    $informacion = contenidoVista('informacion/docente.blade.php');
    $admin = contenidoVista('admin/docentes.blade.php');

    expect($layout)->toContain('window.escaparHtml')
        ->and($layout)->toContain('window.correoSeguro')
        ->and($horario)->toContain('correoSeguro(alumno.email)')
        ->and($asistencia)->toContain('escaparHtml(s.motivo)')
        ->and($informacion)->toContain('escaparHtml(d.nombreVia)')
        ->and($informacion)->toContain('escaparHtml(f.nombre)')
        ->and($admin)->toContain('escaparHtml(btnToggle.dataset.nombre)');
});

test('las vistas antiguas no vuelven a concatenar datos sin escapar en innerHTML', function () {
    $horario = contenidoVista('horario/docente.blade.php');
    $asistencia = contenidoVista('asistencia/docente.blade.php');
    $informacion = contenidoVista('informacion/docente.blade.php');
    $admin = contenidoVista('admin/docentes.blade.php');

    expect($horario)->not->toContain("'mailto:' + alumno.email")
        ->and($horario)->toContain('correoSeguro(alumno.email)')
        ->and($asistencia)->not->toContain("title=\"' + s.motivo + '\"")
        ->and($informacion)->not->toContain("'<td>' + d.nombreVia + '</td>'")
        ->and($informacion)->not->toContain("'<td>' + f.nombre + '</td>'")
        ->and($admin)->not->toContain("'<strong>' + btnToggle.dataset.nombre + '</strong>'");
});

test('el escape global protege los caracteres usados en HTML y atributos', function () {
    $layout = contenidoVista('layouts/app.blade.php');

    expect($layout)->toContain("replace(/[&<>\"']/g")
        ->and($layout)->toContain('&amp;')
        ->and($layout)->toContain('&lt;')
        ->and($layout)->toContain('&gt;')
        ->and($layout)->toContain('&quot;')
        ->and($layout)->toContain('&#039;')
        ->and($layout)->toContain('^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$');
});

test('los json con datos personales salen de la carpeta publica y la depuracion viene apagada', function () {
    foreach (['alumnos.json', 'asistencia.json', 'horarios.json', 'informacion.json'] as $archivo) {
        expect(public_path('json/'.$archivo))->not->toBeFile()
            ->and(database_path('seeders/data/'.$archivo))->toBeFile();
    }

    expect(file_get_contents(base_path('.env.example')))->toContain('APP_DEBUG=false');
});

test('el titulo de feriado y los catalogos ubigeo se sanean', function () {
    $asistencia = contenidoVista('asistencia/docente.blade.php');
    $informacion = contenidoVista('informacion/docente.blade.php');

    expect($asistencia)->toContain("setAttribute('title', String(info.event.title ?? '').replace(/<[^>]*>/g, ''))")
        ->and($informacion)->toContain("'<option value=\"' + escaparHtml(depto) + '\">' + escaparHtml(depto) + '</option>'")
        ->and($informacion)->toContain("'<option value=\"' + escaparHtml(prov) + '\">' + escaparHtml(prov) + '</option>'")
        ->and($informacion)->toContain("'<option value=\"' + escaparHtml(dist) + '\">' + escaparHtml(dist) + '</option>'");
});
