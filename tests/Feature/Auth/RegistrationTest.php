<?php

use App\Models\Acceso;

test('el registro público está cerrado', function () {
    $this->get('/register')->assertNotFound();
});

test('no se puede crear una cuenta desde el registro público', function () {
    $this->post('/register', [
        'name' => 'Cuenta no autorizada',
        'email' => 'no-autorizado@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertNotFound();

    expect(Acceso::where('email', 'no-autorizado@example.com')->exists())->toBeFalse();
});

test('no existe ninguna ruta de registro publicada', function () {
    $rutas = collect(app('router')->getRoutes()->getRoutes())
        ->map(fn ($ruta) => $ruta->getName());

    expect($rutas->filter())->not->toContain('register')
        ->and($rutas->filter())->not->toContain('auth.register');
});
