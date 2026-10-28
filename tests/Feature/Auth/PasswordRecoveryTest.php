<?php

use App\Models\Acceso;
use Illuminate\Support\Facades\Hash;

test('login explains that password recovery is handled by the administrator', function () {
    $response = $this->get('/login');

    $response
        ->assertOk()
        ->assertSee('¿Olvidaste tu contraseña?')
        ->assertSee('Comunícate con el administrador del sistema')
        ->assertSee('Mi Cuenta → Actualizar Contraseña')
        ->assertDontSee('/forgot-password');
});

test('self-service password reset routes are disabled', function () {
    $this->get('/forgot-password')->assertNotFound();

    $this->post('/forgot-password', [
        'email' => 'docente@example.com',
    ])->assertNotFound();

    $this->get('/reset-password/token-de-prueba')->assertNotFound();

    $this->post('/reset-password', [
        'token' => 'token-de-prueba',
        'email' => 'docente@example.com',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ])->assertNotFound();
});

test('administrator sees instructions to share the temporary password', function () {
    $admin = Acceso::factory()->create(['rol' => 'A', 'perfil' => 'A']);
    Acceso::factory()->create(['rol' => 'D', 'perfil' => 'D']);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Comunica esta contraseña al docente')
        ->assertSee('Mi Cuenta → Actualizar Contraseña');
});

test('administrator resets a teacher password and the teacher changes it after login', function () {
    $admin = Acceso::factory()->create(['rol' => 'A', 'perfil' => 'A']);
    $teacher = Acceso::factory()->create([
        'codAcceso' => 'D00000001',
        'rol' => 'D',
        'perfil' => 'D',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.docentes.reset', $teacher), [
            'password' => 'temporal-123',
            'password_confirmation' => 'temporal-123',
        ])
        ->assertRedirect(route('admin.docentes'));

    expect(Hash::check('temporal-123', $teacher->refresh()->clave))->toBeTrue();

    // El docente ingresa con la contraseña temporal que le indicó el administrador.
    $this->post('/logout');
    $this->post('/login', [
        'codAcceso' => $teacher->codAcceso,
        'password' => 'temporal-123',
    ])->assertRedirect(route('dashboard', absolute: false));

    // Y la cambia desde "Mi Cuenta".
    $this->put('/password', [
        'current_password' => 'temporal-123',
        'password' => 'personal-456',
        'password_confirmation' => 'personal-456',
    ])->assertSessionHasNoErrors();

    $this->post('/logout');
    $this->post('/login', [
        'codAcceso' => $teacher->codAcceso,
        'password' => 'personal-456',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect(Hash::check('personal-456', $teacher->refresh()->clave))->toBeTrue();
});
