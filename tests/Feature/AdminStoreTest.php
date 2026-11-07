<?php

use App\Models\Acceso;
use Illuminate\Support\Facades\Hash;

test('crear un docente guarda la cuenta de acceso y su ficha en docentes', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->post('/admin/docentes', [
            'codAcceso' => 'D00000020',
            'name' => 'PEREZ QUISPE, JUAN LUIS',
            'email' => 'juan.quispe@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.docentes'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('acceso', [
        'codAcceso' => 'D00000020',
        'name' => 'PEREZ QUISPE, JUAN LUIS',
        'email' => 'juan.quispe@test.com',
        'rol' => 'D',
        'perfil' => 'D',
        'activo' => 1,
    ]);

    // Regresión: antes solo se creaba la cuenta en 'acceso' y el docente
    // no existía en 'docentes', por eso no aparecía en la interfaz.
    $this->assertDatabaseHas('docentes', [
        'codDocente_fk' => 'D00000020',
        'apePaterno' => 'PEREZ',
        'apeMaterno' => 'QUISPE',
        'nombres' => 'JUAN LUIS',
        'email' => 'juan.quispe@test.com',
    ]);

    expect(Hash::check('password123', Acceso::find('D00000020')->clave))->toBeTrue();

    $this
        ->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('PEREZ QUISPE, JUAN LUIS');
});

test('un nombre en minúsculas se guarda en mayúsculas en acceso y docentes', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->post('/admin/docentes', [
            'codAcceso' => 'D00000021',
            'name' => 'perez   quispe,  juan luis',
            'email' => 'juan.quispe@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.docentes'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('acceso', [
        'codAcceso' => 'D00000021',
        'name' => 'PEREZ QUISPE, JUAN LUIS',
    ]);

    $this->assertDatabaseHas('docentes', [
        'codDocente_fk' => 'D00000021',
        'apePaterno' => 'PEREZ',
        'apeMaterno' => 'QUISPE',
        'nombres' => 'JUAN LUIS',
    ]);
});

test('un apellido compuesto se reparte entre paterno y materno', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->post('/admin/docentes', [
            'codAcceso' => 'D00000022',
            'name' => 'de la cruz gomez, juan manuel',
            'email' => 'juan.cruz@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.docentes'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('acceso', ['name' => 'DE LA CRUZ GOMEZ, JUAN MANUEL']);

    $this->assertDatabaseHas('docentes', [
        'codDocente_fk' => 'D00000022',
        'apePaterno' => 'DE LA CRUZ',
        'apeMaterno' => 'GOMEZ',
        'nombres' => 'JUAN MANUEL',
    ]);
});

test('un nombre con formato inválido se rechaza sin crear filas', function (string $nombre, string $codigo) {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->from('/admin')
        ->post('/admin/docentes', [
            'codAcceso' => $codigo,
            'name' => $nombre,
            'email' => 'invalido.'.strtolower($codigo).'@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect('/admin')
        ->assertSessionHasErrors([
            'name' => 'Usa el formato APELLIDO1 APELLIDO2, NOMBRES. Ejemplo: QUISPE ROJAS, MARÍA ELENA.',
        ]);

    $this->assertDatabaseMissing('acceso', ['codAcceso' => $codigo]);
    $this->assertDatabaseMissing('docentes', ['codDocente_fk' => $codigo]);

    // El mensaje del formato debe verse en el panel, dentro del modal reabierto.
    $this
        ->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Usa el formato APELLIDO1 APELLIDO2, NOMBRES.');
})->with([
    'sin coma' => ['PEREZ QUISPE JUAN LUIS', 'D00000030'],
    'un solo apellido' => ['PEREZ, JUAN LUIS', 'D00000031'],
    'con números' => ['PEREZ2 QUISPE, JUAN LUIS', 'D00000032'],
    'sin nombres' => ['PEREZ QUISPE,', 'D00000033'],
]);

test('un correo repetido se rechaza y el motivo queda visible en el panel', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);
    Acceso::factory()->create(['rol' => 'D', 'email' => 'repetido@test.com']);

    $this
        ->actingAs($admin)
        ->from('/admin')
        ->post('/admin/docentes', [
            'codAcceso' => 'D00000040',
            'name' => 'INTENTO FALLIDO, PRUEBA',
            'email' => 'repetido@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect('/admin')
        ->assertSessionHasErrors('email');

    $this->assertDatabaseMissing('acceso', ['codAcceso' => 'D00000040']);
    $this->assertDatabaseMissing('docentes', ['codDocente_fk' => 'D00000040']);

    // Antes el error quedaba escondido dentro del modal cerrado. Ahora debe
    // verse el aviso y el modal debe abrirse solo al recargar la página.
    $this
        ->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('No se pudo crear la cuenta de docente')
        ->assertSee('bootstrap.Modal.getOrCreateInstance(modalCreacion)', false);
});

test('un código repetido o una contraseña corta se rechazan sin crear filas', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);
    Acceso::factory()->create(['rol' => 'D', 'codAcceso' => 'D00000041']);

    // Se envía en minúsculas para comprobar que se normaliza antes de validar.
    $this
        ->actingAs($admin)
        ->post('/admin/docentes', [
            'codAcceso' => 'd00000041',
            'name' => 'OTRO NOMBRE, PRUEBA',
            'email' => 'codigo.repetido@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHasErrors('codAcceso');

    $this
        ->actingAs($admin)
        ->post('/admin/docentes', [
            'codAcceso' => 'D00000042',
            'name' => 'CLAVE CORTA, PRUEBA',
            'email' => 'clave.corta@test.com',
            'password' => 'corta',
            'password_confirmation' => 'corta',
        ])
        ->assertSessionHasErrors('password');

    $this->assertDatabaseMissing('acceso', ['codAcceso' => 'D00000042']);
    $this->assertDatabaseMissing('docentes', ['codDocente_fk' => 'D00000042']);
});
