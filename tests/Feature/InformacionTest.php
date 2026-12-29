<?php

use App\Models\Acceso;
use App\Models\Docente;

function crearAccesoDocente(string $codigo, string $nombres = 'Ana'): Acceso
{
    $acceso = Acceso::factory()->create([
        'codAcceso' => $codigo,
        'rol' => 'D',
        'perfil' => 'D',
    ]);

    Docente::create([
        'codDocente_fk' => $acceso->codAcceso,
        'apePaterno' => 'Torres',
        'apeMaterno' => 'Ramos',
        'nombres' => $nombres,
    ]);

    return $acceso;
}

test('cada docente guarda y recibe su propia foto', function () {
    $docenteA = crearAccesoDocente('D00000001', 'Ana');
    $docenteB = crearAccesoDocente('D00000002', 'Bruno');
    $foto = 'data:image/jpeg;base64,'.base64_encode('foto-de-ana');

    $this
        ->actingAs($docenteA)
        ->putJson('/api/informacion/foto', ['foto' => $foto])
        ->assertOk()
        ->assertJsonPath('message', 'Foto guardada correctamente.');

    $this->assertDatabaseHas('docente_datos', [
        'codDocente_fk' => 'D00000001',
        'foto' => $foto,
    ]);

    $this
        ->actingAs($docenteA)
        ->getJson('/api/informacion')
        ->assertOk()
        ->assertJsonPath('datosPersonales.foto', $foto);

    // Regresión: la foto de un docente no debe aparecer en la cuenta de otro.
    $this
        ->actingAs($docenteB)
        ->getJson('/api/informacion')
        ->assertOk()
        ->assertJsonPath('datosPersonales.foto', null);
});

test('datos personales mal formados devuelven 422 y no un error 500', function () {
    $docente = crearAccesoDocente('D00000005');

    $this->actingAs($docente)
        ->putJson('/api/informacion/datos', [
            'lugarNacimiento' => 'Lima',
            'vehiculo' => 'Auto',
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['lugarNacimiento', 'vehiculo']);
});

test('el correo admite más de 225 caracteres y rechaza longitudes excesivas', function () {
    $docente = crearAccesoDocente('D00000006');
    $correoLargo = str_repeat('a', 60).'@'.str_repeat('b', 62).'.'.str_repeat('c', 62).'.'.str_repeat('d', 37).'.com';

    expect(strlen($correoLargo))->toBe(228);

    $this->actingAs($docente)
        ->putJson('/api/informacion/datos', ['email' => $correoLargo])
        ->assertOk();

    $this->actingAs($docente)
        ->putJson('/api/informacion/datos', ['email' => str_repeat('a', 300).'@example.com'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

test('la foto debe ser una imagen válida', function () {
    $docente = crearAccesoDocente('D00000003');

    $this
        ->actingAs($docente)
        ->putJson('/api/informacion/foto', ['foto' => 'texto plano'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('foto');
});

test('el botón Guardar va después de las exportaciones y la foto ya no usa localStorage', function () {
    $docente = crearAccesoDocente('D00000004');

    $this
        ->actingAs($docente)
        ->get('/informacion/docente')
        ->assertOk()
        ->assertSee('id="btnGuardar"', false)
        ->assertSee('fa-save', false)
        ->assertSeeInOrder(['Generar PDF', 'Excel', 'Guardar'])
        ->assertDontSee('btnActualizar', false)
        ->assertDontSee('localStorage', false);
});
