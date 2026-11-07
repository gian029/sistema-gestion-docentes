<?php

use App\Models\Acceso;
use App\Models\Docente;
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

test('un nombre sin coma también completa los campos obligatorios de docentes', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->post('/admin/docentes', [
            'codAcceso' => 'D00000021',
            'name' => 'Gianfranco Oré',
            'email' => 'gianfranco.ore@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('admin.docentes'));

    $docente = Docente::where('codDocente_fk', 'D00000021')->first();

    expect($docente)->not->toBeNull()
        ->and($docente->apePaterno)->not->toBe('')
        ->and($docente->apeMaterno)->not->toBe('')
        ->and($docente->nombres)->not->toBe('');
});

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
