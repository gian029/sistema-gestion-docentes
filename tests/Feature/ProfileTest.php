<?php

use App\Models\Acceso;

test('profile page is displayed', function () {
    $user = Acceso::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = Acceso::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('un docente ve su nombre bloqueado y no puede modificarlo', function () {
    $docente = Acceso::factory()->create([
        'rol' => 'D',
        'name' => 'TORRES FLORES, ANA LUCIA',
    ]);

    $this
        ->actingAs($docente)
        ->get('/profile')
        ->assertOk()
        ->assertSee('TORRES FLORES, ANA LUCIA')
        ->assertSee('Solo el administrador puede modificar este nombre.')
        ->assertSee('readonly', false);

    // Aunque se manipule la petición, el servidor ignora el nombre del docente.
    $this
        ->actingAs($docente)
        ->patch('/profile', [
            'name' => 'NOMBRE CAMBIADO, POR DOCENTE',
            'email' => 'ana.torres@test.com',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $docente->refresh();

    expect($docente->name)->toBe('TORRES FLORES, ANA LUCIA')
        ->and($docente->email)->toBe('ana.torres@test.com');
});

test('un administrador sí puede modificar su propio nombre', function () {
    $admin = Acceso::factory()->create(['rol' => 'A', 'name' => 'ADMIN ANTIGUO']);

    $this
        ->actingAs($admin)
        ->patch('/profile', [
            'name' => 'ADMIN NUEVO',
            'email' => $admin->email,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    expect($admin->refresh()->name)->toBe('ADMIN NUEVO');
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = Acceso::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = Acceso::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = Acceso::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
