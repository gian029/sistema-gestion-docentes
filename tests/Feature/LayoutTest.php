<?php

use App\Models\Acceso;

test('sidebar includes close button on authenticated pages', function () {
    $user = Acceso::factory()->create();

    $this
        ->actingAs($user)
        ->get('/profile')
        ->assertOk()
        ->assertSee('id="sidebarClose"', false)
        ->assertSee('aria-label="Ocultar menú"', false)
        ->assertSee('fa-chevron-left', false);
});

test('admin sidebar labels the accounts section as Docentes', function () {
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this
        ->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('<span>Docentes</span>', false)
        ->assertSee('fa-users-cog', false)
        ->assertDontSee('Usuarios / Docentes');
});

test('global theme grows icons and labels on hover', function () {
    $css = file_get_contents(resource_path('css/custom.css'));

    expect($css)
        ->toContain('.sidebar .nav-link:hover i')
        ->toContain('scale(1.22)')
        ->toContain('.sidebar .nav-link:hover span')
        ->toContain('scale(var(--ui-grow-text))')
        ->toContain('.btn:hover i')
        ->toContain('.card:hover i.fa-2x')
        ->toContain('prefers-reduced-motion');
});

test('theme uses self-hosted Lora for all text', function () {
    $theme = file_get_contents(resource_path('css/custom.css'));
    $login = file_get_contents(resource_path('css/login.css'));
    $guest = file_get_contents(resource_path('views/layouts/guest.blade.php'));
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));

    expect($theme)
        ->toContain("--font-body: 'Lora'")
        ->toContain("--font-heading: 'Lora'")
        ->toMatch('/html\s*\{[^}]*font-size:\s*90%/s')
        ->toContain('font-family: var(--font-body)')
        ->toContain('font-family: var(--font-heading)')
        ->toMatch('/body\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/body\s*\{[^}]*font-variant-numeric:\s*lining-nums/s')
        ->toMatch('/button,\s*input,\s*optgroup,\s*select,\s*textarea\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/\.form-control,\s*\.form-select\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/h1, h2, h3, h4, h5, h6,\s*\.h1[^{]*\{[^}]*font-weight:\s*700/s')
        ->toMatch('/\.btn\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/\.form-label\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/\.table thead th\s*\{[^}]*font-weight:\s*700/s')
        ->toMatch('/\.badge\s*\{[^}]*font-weight:\s*600/s')
        ->toContain('@font-face')
        ->toContain('font-display: swap');

    expect($theme)
        ->not->toContain("'Corbel'")
        ->not->toContain("'Candara'")
        ->not->toContain('fonts.googleapis.com')
        ->not->toContain('fonts.gstatic.com');

    expect($login)
        ->toContain("'Lora'")
        ->toContain('font-family: inherit')
        ->toContain('@font-face')
        ->toMatch('/body\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/body\s*\{[^}]*font-size:\s*14\.4px/s')
        ->toMatch('/\.login-title h1\s*\{[^}]*font-size:\s*20px/s')
        ->toMatch('/\.form-input\s*\{[^}]*font-size:\s*14\.4px/s')
        ->toMatch('/\.login-button\s*\{[^}]*font-size:\s*14\.4px/s')
        ->toMatch('/\.login-button\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/body\s*\{[^}]*font-variant-numeric:\s*lining-nums/s');

    expect($login)
        ->not->toContain("'Corbel'")
        ->not->toContain("'Candara'");

    expect($guest)
        ->toContain('/fonts/lora/lora-latin-var.woff2')
        ->toContain("'Lora'")
        ->toMatch('/html\s*\{[^}]*font-size:\s*90%/s')
        ->toMatch('/html,\s*body,\s*button,\s*input,\s*select,\s*textarea\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/label\.font-medium\s*\{[^}]*font-weight:\s*600/s')
        ->toContain('@font-face')
        ->not->toContain('fonts.bunny.net')
        ->not->toContain('figtree')
        ->not->toContain('Figtree');

    expect($layout)
        ->toContain("var(--font-body, 'Lora', Georgia, serif)")
        ->toMatch('/\.sidebar \.logo h4\s*\{[^}]*font-weight:\s*700/s')
        ->toMatch('/\.top-navbar \.user-name\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/\.top-navbar \.user-avatar\s*\{[^}]*font-weight:\s*600/s');

    expect(public_path('fonts/lora/lora-latin-var.woff2'))->toBeFile();
    expect(public_path('fonts/lora/OFL.txt'))->toBeFile();
});

test('login page preloads the Lora font', function () {
    $this
        ->get('/login')
        ->assertOk()
        ->assertSee('rel="preload"', false)
        ->assertSee('/fonts/lora/lora-latin-var.woff2', false);
});

test('the login card stays vertically centered on short windows', function () {
    $login = file_get_contents(resource_path('css/login.css'));

    expect($login)
        ->toMatch('/\.login-page\s*\{[^}]*align-items:\s*center/s')
        ->not->toContain('max-height: 700px')
        ->not->toContain('align-items: flex-start');
});

test('el layout sirve Bootstrap, AlertifyJS, FullCalendar y Font Awesome desde el proyecto, sin CDN externos', function () {
    $docente = Acceso::factory()->create(['rol' => 'D']);

    $this->actingAs($docente)
        ->get('/profile')
        ->assertOk()
        ->assertSee('vendor/bootstrap/bootstrap.min.css', false)
        ->assertSee('vendor/bootstrap/bootstrap.bundle.min.js', false)
        ->assertSee('vendor/alertifyjs/alertify.min.js', false)
        ->assertSee('vendor/fontawesome/css/all.min.css', false)
        ->assertDontSee('cdn.jsdelivr.net', false)
        ->assertDontSee('cdnjs.cloudflare.com', false);

    $this->get(route('asistencia.docente'))
        ->assertOk()
        ->assertSee('vendor/fullcalendar/index.global.min.js', false)
        ->assertSee('vendor/fullcalendar/locales/es.global.min.js', false)
        ->assertDontSee('cdn.jsdelivr.net', false)
        ->assertDontSee('cdnjs.cloudflare.com', false);
});

test('the top bar shows the full name and two initials in the avatar', function () {
    $user = Acceso::factory()->create(['name' => 'Ana Torres']);

    $this
        ->actingAs($user)
        ->get('/profile')
        ->assertOk()
        ->assertSee('title="Ana Torres">Ana Torres</span>', false)
        ->assertSee('aria-label="Cuenta de Ana Torres"', false)
        ->assertSee('role="img">AT</div>', false);
});

test('the interface is scaled to 80 percent of its previous default size', function () {
    $theme = file_get_contents(resource_path('css/custom.css'));
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
    $login = file_get_contents(resource_path('css/login.css'));

    expect($theme)->toMatch('/html\s*\{[^}]*font-size:\s*90%/s');

    expect($layout)
        ->toContain('width: min(200px, 68vw)')
        ->toContain('margin-left: 200px')
        ->toContain('transform: translateX(-200px)');

    expect($login)
        ->toMatch('/body\s*\{[^}]*font-size:\s*14\.4px/s')
        ->toContain('width: min(304px, calc(100% - 1.6rem))');
});

test('el panel del docente no duplica la tarjeta de perfil ni muestra textos de prueba', function () {
    $docente = Acceso::factory()->create(['rol' => 'D']);

    $this
        ->actingAs($docente)
        ->get('/dashboard')
        ->assertOk()
        ->assertDontSee('Nuevo icono')
        ->assertSee('Perfil, clave y seguridad');
});

test('los botones primarios conservan su color de texto original', function () {
    $theme = file_get_contents(resource_path('css/custom.css'));

    expect($theme)
        ->toContain('--bs-btn-color: #08344d')
        ->not->toContain('#52b933');
});

test('el escudo institucional reemplaza la marca genérica en la aplicación y bienvenida', function () {
    $docente = Acceso::factory()->create(['rol' => 'D']);
    $logo = public_path('images/uni-logo.png');
    $componente = file_get_contents(resource_path('views/components/application-logo.blade.php'));
    $bienvenida = view('welcome')->render();

    expect(is_file($logo))->toBeTrue()
        ->and(getimagesize($logo)[0])->toBe(600)
        ->and(getimagesize($logo)[1])->toBe(600)
        ->and($componente)->toContain("asset('images/uni-logo.png')")
        ->and($componente)->toContain('alt="Escudo de la Universidad Nacional de Ingeniería"')
        ->and($bienvenida)->toContain('images/uni-logo.png')
        ->and($bienvenida)->not->toContain('Laravel Logo');

    $this->actingAs($docente)
        ->get('/profile')
        ->assertOk()
        ->assertSee('src="'.asset('images/uni-logo-blanco.png').'"', false)
        ->assertSee('alt="Escudo de la Universidad Nacional de Ingeniería"', false);
});

test('el logo lateral va sin fondo blanco y el favicon usa el escudo de la UNI', function () {
    $docente = Acceso::factory()->create(['rol' => 'D']);
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
    $blanco = public_path('images/uni-logo-blanco.png');
    $favicon = public_path('favicon.ico');

    preg_match('/\.sidebar-logo-image\s*\{([^}]*)\}/', $layout, $coincidencia);
    $css = $coincidencia[1] ?? '';

    expect($css)->not->toContain('background')
        ->and($css)->not->toContain('padding')
        ->and($layout)->toContain("asset('images/uni-logo-blanco.png')")
        ->and(is_file($blanco))->toBeTrue();

    $imagen = imagecreatefrompng($blanco);
    $esquina = imagecolorsforindex($imagen, imagecolorat($imagen, 0, 0));
    expect($esquina['alpha'])->toBe(127);

    $contenidoFavicon = file_get_contents($favicon);
    expect(is_file($favicon))->toBeTrue()
        ->and(strlen($contenidoFavicon))->toBeGreaterThan(1000)
        ->and(substr($contenidoFavicon, 0, 4))->toBe("\x00\x00\x01\x00");

    // El PNG incrustado en el .ico no debe traer fondo blanco
    $icono = imagecreatefromstring(substr($contenidoFavicon, 22));
    $esquinaIcono = imagecolorsforindex($icono, imagecolorat($icono, 0, 0));
    expect($esquinaIcono['alpha'])->toBe(127);

    $this->actingAs($docente)
        ->get('/profile')
        ->assertOk()
        ->assertSee('rel="icon"', false)
        ->assertSee('href="'.asset('images/uni-logo-blanco.png').'"', false)
        ->assertSee('src="'.asset('images/uni-logo-blanco.png').'"', false);

    expect(view('welcome')->render())->toContain('rel="icon"');
});

test('the top bar name wraps to two lines and the avatar uses the theme gradient', function () {
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));

    expect($layout)
        ->toContain('-webkit-line-clamp: 2')
        ->toContain('linear-gradient(135deg, var(--teal-100), var(--teal-300))')
        ->toContain('max-width: 224px')
        ->toContain('width: 32px')
        ->toContain('height: 32px');
});

test('la pestaña del navegador muestra el nombre de la sección', function () {
    $docente = Acceso::factory()->create(['rol' => 'D']);
    $admin = Acceso::factory()->create(['rol' => 'A']);

    $this->actingAs($docente)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('<title>Panel de Control</title>', false);

    $this->get(route('horario.docente'))
        ->assertOk()
        ->assertSee('<title>Horario Docente</title>', false);

    $this->get(route('asistencia.docente'))
        ->assertOk()
        ->assertSee('<title>Asistencia Docente</title>', false);

    $this->get(route('informacion.docente'))
        ->assertOk()
        ->assertSee('<title>Información Docente</title>', false);

    $this->actingAs($admin)
        ->get(route('admin.docentes'))
        ->assertOk()
        ->assertSee('<title>Docentes</title>', false);

    expect(view('welcome')->render())->toContain('<title>Sistema OERAAE</title>');
});

test('las URLs usan el dominio público cuando la petición llega del túnel local', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
        ->withHeaders([
            'X-Forwarded-Host' => 'demo-tunel.trycloudflare.com',
            'X-Forwarded-Proto' => 'https',
        ])
        ->get('/')
        ->assertRedirect('https://demo-tunel.trycloudflare.com/login');
});
