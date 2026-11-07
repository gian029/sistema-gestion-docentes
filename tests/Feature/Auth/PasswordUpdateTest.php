<?php

use App\Models\Acceso;
use Illuminate\Support\Facades\Hash;

test('password can be updated', function () {
    $user = Acceso::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertTrue(Hash::check('new-password', $user->refresh()->clave));
});

test('correct password must be provided to update password', function () {
    $user = Acceso::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('updatePassword', 'current_password')
        ->assertRedirect('/profile');
});

test('los errores de actualización de contraseña se muestran en español', function () {
    $user = Acceso::factory()->create();

    $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => 'wrong-password',
            'password' => 'corta',
            'password_confirmation' => 'otra-distinta',
        ])
        ->assertSessionHasErrorsIn('updatePassword', [
            'current_password' => 'La contraseña actual no es correcta.',
            'password' => 'La nueva contraseña debe tener al menos 8 caracteres.',
        ]);

    $this
        ->actingAs($user)
        ->from('/profile')
        ->put('/password', [
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ])
        ->assertSessionHasErrorsIn('updatePassword', [
            'current_password' => 'Ingresa tu contraseña actual.',
            'password' => 'Ingresa una nueva contraseña.',
        ]);
});
