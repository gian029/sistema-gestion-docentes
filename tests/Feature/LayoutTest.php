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

test('el menú lateral se mantiene en una sola columna en ventanas bajas', function () {
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));

    expect($layout)->toMatch('/\.sidebar \.nav\s*\{[^}]*flex-wrap:\s*nowrap[^}]*\}/s')
        ->and($layout)->toMatch('/\.sidebar \.nav\s*\{[^}]*overflow-x:\s*hidden[^}]*\}/s')
        ->and($layout)->toMatch('/\.sidebar \.nav\s*\{[^}]*overflow-y:\s*auto[^}]*\}/s');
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
        ->toMatch('/html\s*\{[^}]*font-size:\s*100%/s')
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
        ->toMatch('/body\s*\{[^}]*font-size:\s*16px/s')
        ->toMatch('/\.login-title h1\s*\{[^}]*font-size:\s*22px/s')
        ->toMatch('/\.form-input\s*\{[^}]*font-size:\s*16px/s')
        ->toMatch('/\.login-button\s*\{[^}]*font-size:\s*16px/s')
        ->toMatch('/\.login-button\s*\{[^}]*font-weight:\s*600/s')
        ->toMatch('/body\s*\{[^}]*font-variant-numeric:\s*lining-nums/s');

    expect($login)
        ->not->toContain("'Corbel'")
        ->not->toContain("'Candara'");

    expect($guest)
        ->toContain('/fonts/lora/lora-latin-var.woff2')
        ->toContain("'Lora'")
        ->toMatch('/html\s*\{[^}]*font-size:\s*100%/s')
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

test('la letra base y los textos secundarios son legibles para personas mayores', function () {
    $theme = file_get_contents(resource_path('css/custom.css'));
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
    $login = file_get_contents(resource_path('css/login.css'));

    // Base de 16 px (100 %) en lugar de 14,4 px (90 %).
    expect($theme)->toMatch('/html\s*\{[^}]*font-size:\s*100%/s')
        ->toMatch('/\.dashboard-hero-meta\s*\{[^}]*font-size:\s*0\.86rem/s')
        ->toMatch('/\.dashboard-acceso-descripcion\s*\{[^}]*font-size:\s*0\.86rem/s')
        ->toMatch('/\.badge\s*\{[^}]*font-size:\s*0\.8rem/s');

    expect($layout)
        ->toMatch('/\.sidebar \.nav-link\s*\{[^}]*font-size:\s*0\.88rem/s')
        ->toMatch('/\.top-navbar \.user-role\s*\{[^}]*font-size:\s*0\.75rem/s')
        ->toContain('width: min(200px, 68vw)')
        ->toContain('margin-left: 200px')
        ->toContain('transform: translateX(-200px)');

    expect($login)
        ->toMatch('/body\s*\{[^}]*font-size:\s*16px/s')
        ->toMatch('/\.form-input\s*\{[^}]*font-size:\s*16px/s')
        ->toContain('width: min(330px, calc(100% - 1.6rem))');
});

test('la interfaz usa el azul y celeste planos del portal institucional', function () {
    $css = file_get_contents(resource_path('css/custom.css'));
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));

    expect($css)
        ->toContain('--brand-sidebar: #0a7db5')
        ->toContain('--brand-topbar: #4ac8f5')
        ->toContain('--brand-ink: #08344d')
        ->toContain('background-color: #0a6fa3 !important')
        ->not->toContain('linear-gradient(')
        ->not->toContain('radial-gradient(')
        ->not->toContain('backdrop-filter');

    expect($css)
        ->toMatch('/\.card\s*\{[^}]*box-shadow:\s*none/s')
        ->toMatch('/\.card:hover\s*\{[^}]*box-shadow:\s*none/s');

    expect($layout)
        ->toContain('background-color: var(--brand-sidebar, #0a7db5)')
        ->toContain('background-color: var(--brand-topbar, #4ac8f5)')
        ->not->toContain('linear-gradient(')
        ->not->toContain('class="sidebar-logo-badge"')
        ->toContain('class="sidebar-section-title">General</div>')
        ->toContain('class="topbar-actions"')
        ->toContain('class="user-role"');
});

test('los colores de la barra lateral y superior mantienen contraste AA con su texto', function () {
    $luminancia = function (string $hex): float {
        $hex = ltrim($hex, '#');
        $canales = array_map(
            fn (string $par) => hexdec($par) / 255,
            str_split($hex, 2)
        );
        $lineal = array_map(
            fn (float $canal) => $canal <= 0.03928 ? $canal / 12.92 : (($canal + 0.055) / 1.055) ** 2.4,
            $canales
        );

        return 0.2126 * $lineal[0] + 0.7152 * $lineal[1] + 0.0722 * $lineal[2];
    };
    $razon = function (string $fondo, string $texto) use ($luminancia): float {
        $a = $luminancia($fondo);
        $b = $luminancia($texto);

        return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
    };

    // Texto blanco sobre el azul sólido de la barra lateral.
    expect($razon('#0a7db5', '#ffffff'))->toBeGreaterThanOrEqual(4.5)
        // Texto azul marino sobre el celeste sólido de la barra superior.
        ->and($razon('#4ac8f5', '#08344d'))->toBeGreaterThanOrEqual(4.5);
});

test('las insignias de color conservan su fondo pastel por encima de Bootstrap', function () {
    $css = file_get_contents(resource_path('css/custom.css'));

    foreach (['--teal-100', '--ok-bg', '--danger-bg', '--warn-bg', '--info-bg'] as $token) {
        expect($css)->toContain("background-color: var({$token}) !important");
    }
});

test('el panel muestra la bienvenida con engranajes y el rol de la cuenta', function () {
    $docente = Acceso::factory()->create(['rol' => 'D', 'name' => 'Ana Torres']);
    $admin = Acceso::factory()->create(['rol' => 'A', 'name' => 'Luis Pérez']);

    $this->actingAs($docente)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('class="dashboard-hero"', false)
        ->assertSee('Bienvenido al Sistema OERAAE')
        ->assertSee('Zona docente')
        ->assertSee('class="dashboard-hero-engranajes"', false)
        ->assertSee('dashboard-acceso-card h-100', false)
        ->assertDontSee('Acceso Rápido')
        ->assertSee('class="topbar-action"', false)
        ->assertSee('aria-label="Mensajes"', false)
        ->assertSee(route('mensajes.index'), false)
        ->assertSee(route('profile.edit'), false)
        ->assertSee('<span class="user-role">Docente</span>', false);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertRedirect(route('admin.docentes'));

    $this->actingAs($admin)
        ->followingRedirects()
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('<span class="user-role">Administrador</span>', false);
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

test('the top bar name wraps to two lines and the avatar uses a flat background', function () {
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));

    expect($layout)
        ->toContain('-webkit-line-clamp: 2')
        ->toContain('background-color: #d9f0fc')
        ->not->toContain('linear-gradient(135deg, var(--teal-100), var(--teal-300))')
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

test('el calendario de asistencia simplifica la cabecera de días en móvil', function () {
    $vista = file_get_contents(resource_path('views/asistencia/docente.blade.php'));

    expect($vista)
        ->toContain('const esPantallaAngosta = () => window.innerWidth <= 575.98;')
        ->toContain("{ weekday: 'narrow', day: 'numeric' }")
        ->toContain('dayHeaderFormat: formatoCabecera(),')
        ->toContain("calendar.setOption('dayHeaderFormat', formatoCabecera());")
        ->toContain('if (esAngostaAhora === eraPantallaAngosta)')
        ->toMatch('/@media \(max-width: 575\.98px\).*\.fc \.fc-col-header-cell-cushion/s');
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
