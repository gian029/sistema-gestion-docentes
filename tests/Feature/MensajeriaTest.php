<?php

use App\Http\Requests\StoreMensajeRequest;
use App\Models\Acceso;
use App\Models\Mensaje;
use App\Models\MensajeAdjunto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

function crearCuentaMensaje(string $codigo, string $rol = 'D', bool $activo = true, string $nombre = 'Cuenta de prueba'): Acceso
{
    return Acceso::factory()->create([
        'codAcceso' => $codigo,
        'rol' => $rol,
        'perfil' => $rol,
        'activo' => $activo,
        'name' => $nombre,
    ]);
}

test('un invitado no puede entrar a la mensajería', function () {
    $this->get(route('mensajes.index'))->assertRedirect(route('login'));
});

test('una cuenta puede enviar un mensaje con adjuntos a otra', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente Docente');
    $destinatario = crearCuentaMensaje('A00000001', 'A', true, 'Destinatario Admin');

    $respuesta = $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => $destinatario->codAcceso,
        'asunto' => 'Consulta de horario',
        'cuerpo' => "Hola:\n\n¿Puedes revisar el horario?",
        'adjuntos' => [UploadedFile::fake()->image('captura.png', 20, 20)],
    ]);

    $mensaje = Mensaje::firstOrFail();

    $respuesta->assertRedirect(route('mensajes.show', $mensaje));

    $this->assertDatabaseHas('mensajes', [
        'codRemitente_fk' => 'D00000001',
        'codDestinatario_fk' => 'A00000001',
        'asunto' => 'Consulta de horario',
        'leido_en' => null,
    ]);

    $adjunto = MensajeAdjunto::firstOrFail();

    expect($adjunto->nombre_original)->toBe('captura.png')
        ->and($adjunto->peso)->toBeGreaterThan(0);

    Storage::disk('local')->assertExists($adjunto->ruta);

    $this->actingAs($destinatario)
        ->get(route('mensajes.index'))
        ->assertOk()
        ->assertSee('Consulta de horario')
        ->assertSee('Nuevo');

    $this->actingAs($remitente)
        ->get(route('mensajes.index', ['bandeja' => 'enviados']))
        ->assertOk()
        ->assertSee('Consulta de horario')
        ->assertSee('Mensajes');
});

test('cualquier rol activo puede enviar mensajes', function () {
    $usuario = crearCuentaMensaje('U00000001', 'U', true, 'Usuario Alumno');
    $docente = crearCuentaMensaje('D00000002', 'D', true, 'Docente Destino');

    $this->actingAs($usuario)->post(route('mensajes.store'), [
        'destinatario' => $docente->codAcceso,
        'asunto' => 'Mensaje de alumno',
        'cuerpo' => 'Contenido del mensaje.',
    ])->assertRedirect();

    expect(Mensaje::count())->toBe(1)
        ->and(Mensaje::first()->codRemitente_fk)->toBe('U00000001');
});

test('el asunto es opcional', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatarios' => [$destinatario->codAcceso],
        'cuerpo' => 'Mensaje sin asunto.',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $mensaje = Mensaje::firstOrFail();

    expect($mensaje->asunto)->toBeNull();

    $this->actingAs($destinatario)
        ->get(route('mensajes.show', $mensaje))
        ->assertOk()
        ->assertSee('(Sin asunto)');
});

test('un mensaje puede enviarse a varios destinatarios', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatarioA = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario A');
    $destinatarioB = crearCuentaMensaje('U00000003', 'U', true, 'Destinatario B');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatarios' => [$destinatarioA->codAcceso, $destinatarioB->codAcceso],
        'asunto' => 'Mensaje grupal',
        'cuerpo' => 'Contenido para ambos.',
        'adjuntos' => [UploadedFile::fake()->image('grupal.png', 10, 10)],
    ])->assertRedirect();

    $mensaje = Mensaje::firstOrFail();

    expect($mensaje->destinatarios()->count())->toBe(2);

    $this->actingAs($destinatarioA)
        ->get(route('mensajes.show', $mensaje))
        ->assertOk();

    expect($mensaje->destinatarios()->where('codDestinatario_fk', $destinatarioA->codAcceso)->first()->leido_en)->not->toBeNull()
        ->and($mensaje->destinatarios()->where('codDestinatario_fk', $destinatarioB->codAcceso)->first()->leido_en)->toBeNull();

    $adjunto = $mensaje->adjuntos()->firstOrFail();

    $this->actingAs($destinatarioB)
        ->get(route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]))
        ->assertDownload('grupal.png');
});

test('rechaza destinatarios repetidos con un error de validación', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatarios' => [$destinatario->codAcceso, $destinatario->codAcceso],
        'asunto' => 'Duplicado',
        'cuerpo' => 'No debe guardarse.',
    ])->assertInvalid('destinatarios.1');

    expect(Mensaje::count())->toBe(0);
});

test('el buscador devuelve cuentas activas limitadas y excluye la cuenta actual', function () {
    $actual = crearCuentaMensaje('D00000001', 'D', true, 'Cuenta Actual');

    for ($i = 2; $i <= 13; $i++) {
        crearCuentaMensaje('D000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT), 'D', true, 'Cuenta Buscada '.$i);
    }

    crearCuentaMensaje('D00000020', 'D', false, 'Cuenta Buscada Inactiva');

    $respuesta = $this->actingAs($actual)
        ->getJson(route('mensajes.destinatarios.buscar', ['q' => 'Cuenta Buscada']));

    $respuesta->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('ocultos', 2);

    expect(collect($respuesta->json('data'))->pluck('codigo'))->not->toContain($actual->codAcceso);
});

test('cada destinatario puede eliminar el mensaje solo de su propia bandeja', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatarioA = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario A');
    $destinatarioB = crearCuentaMensaje('U00000003', 'U', true, 'Destinatario B');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatarios' => [$destinatarioA->codAcceso, $destinatarioB->codAcceso],
        'asunto' => 'Mensaje eliminable',
        'cuerpo' => 'Cada bandeja tiene su propio estado.',
    ])->assertRedirect();

    $mensaje = Mensaje::firstOrFail();

    $this->actingAs($destinatarioA)
        ->delete(route('mensajes.destroy', $mensaje))
        ->assertRedirect(route('mensajes.index'));

    expect($mensaje->destinatarios()->where('codDestinatario_fk', $destinatarioA->codAcceso)->value('borrado_en'))->not->toBeNull()
        ->and($mensaje->destinatarios()->where('codDestinatario_fk', $destinatarioB->codAcceso)->value('borrado_en'))->toBeNull();

    $this->actingAs($destinatarioB)
        ->get(route('mensajes.index'))
        ->assertSee('Mensaje eliminable');
});

test('el remitente no puede abrir ni descargar un mensaje que eliminó de enviados', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatarios' => [$destinatario->codAcceso],
        'asunto' => 'Mensaje eliminado',
        'cuerpo' => 'No debe volver a abrirse desde la URL.',
        'adjuntos' => [UploadedFile::fake()->image('oculto.png', 10, 10)],
    ])->assertRedirect();

    $mensaje = Mensaje::firstOrFail();
    $adjunto = $mensaje->adjuntos()->firstOrFail();

    $this->actingAs($remitente)
        ->delete(route('mensajes.destroy', $mensaje))
        ->assertRedirect();

    $this->actingAs($remitente)
        ->get(route('mensajes.show', $mensaje))
        ->assertNotFound();

    $this->actingAs($remitente)
        ->get(route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]))
        ->assertNotFound();
});

test('el destinatario no puede abrir ni descargar un mensaje que eliminó de recibidos', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatarios' => [$destinatario->codAcceso],
        'asunto' => 'Mensaje recibido eliminado',
        'cuerpo' => 'No debe volver a abrirse desde la URL.',
        'adjuntos' => [UploadedFile::fake()->image('recibido.png', 10, 10)],
    ])->assertRedirect();

    $mensaje = Mensaje::firstOrFail();
    $adjunto = $mensaje->adjuntos()->firstOrFail();

    $this->actingAs($destinatario)
        ->delete(route('mensajes.destroy', $mensaje))
        ->assertRedirect();

    $this->actingAs($destinatario)
        ->get(route('mensajes.show', $mensaje))
        ->assertNotFound();

    $this->actingAs($destinatario)
        ->get(route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]))
        ->assertNotFound();
});

test('el destinatario marca el mensaje como leído y el remitente no', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000003', 'D', true, 'Destinatario');

    $mensaje = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $destinatario->codAcceso,
        'asunto' => 'Mensaje pendiente',
        'cuerpo' => 'Contenido del mensaje.',
    ]);

    $this->actingAs($destinatario)
        ->get(route('mensajes.show', $mensaje))
        ->assertOk()
        ->assertSee('Mensaje pendiente')
        ->assertSee('Contenido del mensaje.');

    expect($mensaje->refresh()->leido_en)->not->toBeNull();

    $otro = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $destinatario->codAcceso,
        'asunto' => 'Sin abrir',
        'cuerpo' => 'Todavía no lo abrió el destinatario.',
    ]);

    $this->actingAs($remitente)
        ->get(route('mensajes.show', $otro))
        ->assertOk()
        ->assertSee('Sin abrir');

    expect($otro->refresh()->leido_en)->toBeNull();
});

test('no se puede enviar un mensaje a uno mismo', function () {
    $cuenta = crearCuentaMensaje('D00000001', 'D', true, 'Mismo Usuario');

    $this->actingAs($cuenta)->post(route('mensajes.store'), [
        'destinatario' => $cuenta->codAcceso,
        'asunto' => 'Autoenvío',
        'cuerpo' => 'No debería guardarse.',
    ])->assertInvalid([
        'destinatario' => 'No puedes enviarte un mensaje a ti mismo.',
    ]);

    expect(Mensaje::count())->toBe(0);
});

test('el autoenvío se rechaza aunque el código venga en minúsculas', function () {
    $cuenta = crearCuentaMensaje('D00000001', 'D', true, 'Mismo Usuario');

    $this->actingAs($cuenta)->post(route('mensajes.store'), [
        'destinatario' => 'd00000001',
        'asunto' => 'Autoenvío en minúsculas',
        'cuerpo' => 'No debería guardarse.',
    ])->assertInvalid([
        'destinatario' => 'No puedes enviarte un mensaje a ti mismo.',
    ]);

    expect(Mensaje::count())->toBe(0);
});

test('un destinatario escrito en minúsculas se guarda en su forma canónica', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => 'd00000002',
        'asunto' => 'Código en minúsculas',
        'cuerpo' => 'El destinatario debe poder abrirlo.',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $mensaje = Mensaje::firstOrFail();

    expect($mensaje->codDestinatario_fk)->toBe('D00000002');

    $this->actingAs($destinatario)
        ->get(route('mensajes.show', $mensaje))
        ->assertOk()
        ->assertSee('Código en minúsculas');
});

test('una cuenta desactivada con sesión abierta no puede usar la mensajería', function () {
    $inactiva = crearCuentaMensaje('D00000005', 'D', false, 'Cuenta Inactiva');

    $this->actingAs($inactiva)
        ->get(route('mensajes.index'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('codAcceso');

    $this->assertGuest();
});

test('una cuenta desactivada no puede enviar, ver ni descargar mensajes', function () {
    Storage::fake('local');

    $inactiva = crearCuentaMensaje('D00000005', 'D', false, 'Cuenta Inactiva');
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');

    $ruta = UploadedFile::fake()->image('privado.png', 10, 10)->store('mensajes', 'local');

    $mensaje = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $inactiva->codAcceso,
        'asunto' => 'Mensaje para una cuenta desactivada',
        'cuerpo' => 'No debería poder abrirlo con la sesión abierta.',
    ]);

    $adjunto = $mensaje->adjuntos()->create([
        'nombre_original' => 'privado.png',
        'ruta' => $ruta,
        'peso' => 1024,
        'tipo' => 'image/png',
    ]);

    $this->actingAs($inactiva)->post(route('mensajes.store'), [
        'destinatario' => $remitente->codAcceso,
        'asunto' => 'Envío bloqueado',
        'cuerpo' => 'No debería guardarse.',
    ])->assertRedirect(route('login'));

    $this->actingAs($inactiva)
        ->get(route('mensajes.show', $mensaje))
        ->assertRedirect(route('login'));

    $this->actingAs($inactiva)
        ->get(route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]))
        ->assertRedirect(route('login'));

    expect(Mensaje::count())->toBe(1);
});

test('el destinatario normalizado sigue seleccionado si la validación falla', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => 'd00000002',
        'asunto' => 'Asunto opcional',
        'cuerpo' => '',
    ])->assertInvalid([
        'cuerpo' => 'Escribe el mensaje.',
    ]);

    $this->get(route('mensajes.create'))
        ->assertOk()
        ->assertSee('data-seleccionados=', false);
});

test('rechaza destinatarios inexistentes o desactivados', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $inactivo = crearCuentaMensaje('D00000004', 'D', false, 'Cuenta Inactiva');

    $datos = [
        'asunto' => 'Prueba',
        'cuerpo' => 'Contenido.',
    ];

    $this->actingAs($remitente)->post(route('mensajes.store'), $datos + [
        'destinatario' => $inactivo->codAcceso,
    ])->assertInvalid([
        'destinatario' => 'El destinatario no existe o está desactivado.',
    ]);

    $this->actingAs($remitente)->post(route('mensajes.store'), $datos + [
        'destinatario' => 'D99999999',
    ])->assertInvalid([
        'destinatario' => 'El destinatario no existe o está desactivado.',
    ]);

    expect(Mensaje::count())->toBe(0);
});

test('rechaza más de cinco adjuntos', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $archivos = [];

    for ($i = 1; $i <= 6; $i++) {
        $archivos[] = UploadedFile::fake()->image("foto{$i}.jpg", 10, 10);
    }

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => $destinatario->codAcceso,
        'asunto' => 'Demasiados archivos',
        'cuerpo' => 'Contenido.',
        'adjuntos' => $archivos,
    ])->assertInvalid([
        'adjuntos' => 'Puedes adjuntar como máximo 5 archivos.',
    ]);

    expect(Mensaje::count())->toBe(0);
});

test('rechaza un archivo de más de cinco megas', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => $destinatario->codAcceso,
        'asunto' => 'Archivo grande',
        'cuerpo' => 'Contenido.',
        'adjuntos' => [UploadedFile::fake()->create('grande.jpg', 5121, 'image/jpeg')],
    ])->assertInvalid([
        'adjuntos.0' => 'Cada archivo debe pesar como máximo 5 MB.',
    ]);

    expect(Mensaje::count())->toBe(0);
});

test('rechaza archivos que no sean jpg, jpeg o png', function () {
    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => $destinatario->codAcceso,
        'asunto' => 'Documento',
        'cuerpo' => 'Contenido.',
        'adjuntos' => [UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf')],
    ])->assertInvalid([
        'adjuntos.0' => 'Solo se permiten imágenes JPG, JPEG o PNG.',
    ]);

    expect(Mensaje::count())->toBe(0);
});

test('la regla del peso total rechaza más de veinticinco megas', function () {
    $archivos = collect(range(1, 5))
        ->map(fn ($i) => UploadedFile::fake()->create("foto{$i}.jpg", 6000, 'image/jpeg'))
        ->all();

    $validador = Validator::make(
        ['adjuntos' => $archivos],
        ['adjuntos' => [StoreMensajeRequest::reglaPesoTotal()]],
    );

    expect($validador->fails())->toBeTrue()
        ->and($validador->errors()->first('adjuntos'))->toContain('25 MB');
});

test('acepta cinco archivos de cinco megas exactos', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $archivos = collect(range(1, 5))
        ->map(fn ($i) => UploadedFile::fake()->create("foto{$i}.jpg", 5120, 'image/jpeg'))
        ->all();

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => $destinatario->codAcceso,
        'asunto' => 'Peso máximo permitido',
        'cuerpo' => 'Contenido.',
        'adjuntos' => $archivos,
    ])->assertRedirect()->assertSessionHasNoErrors();

    expect(MensajeAdjunto::count())->toBe(5)
        ->and(Mensaje::count())->toBe(1);
});

test('un tercero no puede ver ni descargar un mensaje ajeno', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');
    $tercero = crearCuentaMensaje('U00000003', 'U', true, 'Tercero');

    $ruta = UploadedFile::fake()->image('comprobante.png', 10, 10)->store('mensajes', 'local');

    $mensaje = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $destinatario->codAcceso,
        'asunto' => 'Mensaje privado',
        'cuerpo' => 'Solo para el destinatario.',
    ]);

    $adjunto = $mensaje->adjuntos()->create([
        'nombre_original' => 'comprobante.png',
        'ruta' => $ruta,
        'peso' => 1024,
        'tipo' => 'image/png',
    ]);

    $this->actingAs($tercero)
        ->get(route('mensajes.show', $mensaje))
        ->assertNotFound();

    $this->actingAs($tercero)
        ->get(route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]))
        ->assertNotFound();

    $this->actingAs($remitente)
        ->get(route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]))
        ->assertDownload('comprobante.png');

    $this->actingAs($destinatario)
        ->get(route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]))
        ->assertDownload('comprobante.png');
});

test('no se puede descargar un adjunto que pertenece a otro mensaje', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $mensajeA = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $destinatario->codAcceso,
        'asunto' => 'Mensaje A',
        'cuerpo' => 'Sin adjuntos.',
    ]);

    $mensajeB = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $destinatario->codAcceso,
        'asunto' => 'Mensaje B',
        'cuerpo' => 'Con un adjunto.',
    ]);

    $adjuntoB = $mensajeB->adjuntos()->create([
        'nombre_original' => 'ajeno.png',
        'ruta' => UploadedFile::fake()->image('ajeno.png', 10, 10)->store('mensajes', 'local'),
        'peso' => 1024,
        'tipo' => 'image/png',
    ]);

    $this->actingAs($remitente)
        ->get(route('mensajes.adjuntos.descargar', [$mensajeA, $adjuntoB]))
        ->assertNotFound();
});

test('un nombre de archivo largo se guarda truncado a 255 caracteres', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');
    $nombreLargo = str_repeat('a', 300).'.jpg';

    $this->actingAs($remitente)->post(route('mensajes.store'), [
        'destinatario' => $destinatario->codAcceso,
        'asunto' => 'Nombre largo',
        'cuerpo' => 'El nombre del archivo debe caber en la columna.',
        'adjuntos' => [UploadedFile::fake()->create($nombreLargo, 10, 'image/jpeg')],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $adjunto = MensajeAdjunto::firstOrFail();

    expect(mb_strlen($adjunto->nombre_original))->toBe(255)
        ->and(str_ends_with($adjunto->nombre_original, '.jpg'))->toBeTrue()
        ->and(substr_count($adjunto->nombre_original, 'a'))->toBe(251);
});

test('al eliminar una cuenta se borran solo sus mensajes y archivos adjuntos', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');
    $otroA = crearCuentaMensaje('D00000003', 'D', true, 'Otro A');
    $otroB = crearCuentaMensaje('D00000004', 'D', true, 'Otro B');

    $rutaPropia = UploadedFile::fake()->image('foto.jpg', 10, 10)->store('mensajes', 'local');

    $mensaje = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $destinatario->codAcceso,
        'asunto' => 'Mensaje con adjunto',
        'cuerpo' => 'El archivo no debe quedar huérfano.',
    ]);

    $mensaje->adjuntos()->create([
        'nombre_original' => 'foto.jpg',
        'ruta' => $rutaPropia,
        'peso' => 1024,
        'tipo' => 'image/jpeg',
    ]);

    $rutaAjena = UploadedFile::fake()->image('ajena.jpg', 10, 10)->store('mensajes', 'local');

    $mensajeAjeno = Mensaje::create([
        'codRemitente_fk' => $otroA->codAcceso,
        'codDestinatario_fk' => $otroB->codAcceso,
        'asunto' => 'Conversación ajena',
        'cuerpo' => 'Este archivo debe sobrevivir.',
    ]);

    $mensajeAjeno->adjuntos()->create([
        'nombre_original' => 'ajena.jpg',
        'ruta' => $rutaAjena,
        'peso' => 1024,
        'tipo' => 'image/jpeg',
    ]);

    Storage::disk('local')->assertExists([$rutaPropia, $rutaAjena]);

    $remitente->delete();

    Storage::disk('local')->assertMissing($rutaPropia);
    Storage::disk('local')->assertExists($rutaAjena);
    expect(Mensaje::count())->toBe(1)
        ->and(MensajeAdjunto::count())->toBe(1);
});

test('al eliminar el destinatario también se borran sus archivos adjuntos', function () {
    Storage::fake('local');

    $remitente = crearCuentaMensaje('D00000001', 'D', true, 'Remitente');
    $destinatario = crearCuentaMensaje('D00000002', 'D', true, 'Destinatario');

    $ruta = UploadedFile::fake()->image('recibida.png', 10, 10)->store('mensajes', 'local');

    $mensaje = Mensaje::create([
        'codRemitente_fk' => $remitente->codAcceso,
        'codDestinatario_fk' => $destinatario->codAcceso,
        'asunto' => 'Mensaje recibido',
        'cuerpo' => 'El archivo se borra con el destinatario.',
    ]);

    $mensaje->adjuntos()->create([
        'nombre_original' => 'recibida.png',
        'ruta' => $ruta,
        'peso' => 1024,
        'tipo' => 'image/png',
    ]);

    $destinatario->delete();

    Storage::disk('local')->assertMissing($ruta);
    expect(Mensaje::count())->toBe(0)
        ->and(MensajeAdjunto::count())->toBe(0);
});
