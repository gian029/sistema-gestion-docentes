<?php

use App\Models\Acceso;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = Acceso::factory()->create();

    $response = $this->post('/login', [
        'codAcceso' => $user->codAcceso,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = Acceso::factory()->create();

    $this->post('/login', [
        'codAcceso' => $user->codAcceso,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('una cuenta desactivada recibe el error genérico y suma intentos al limite', function () {
    $user = Acceso::factory()->create([
        'codAcceso' => 'D00008001',
        'activo' => false,
    ]);

    $this->post('/login', [
        'codAcceso' => $user->codAcceso,
        'password' => 'password',
    ])->assertSessionHasErrors(['codAcceso' => trans('auth.failed')]);

    $this->assertGuest();

    for ($intento = 0; $intento < 4; $intento++) {
        $this->post('/login', [
            'codAcceso' => $user->codAcceso,
            'password' => 'password',
        ]);
    }

    $llave = Str::transliterate(Str::lower($user->codAcceso).'|127.0.0.1');

    expect(RateLimiter::attempts($llave))->toBeGreaterThanOrEqual(5);
});

test('users can logout', function () {
    $user = Acceso::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
