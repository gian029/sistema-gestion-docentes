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

test('layout loads AlertifyJS from the build path of the CDN', function () {
    $user = Acceso::factory()->create();

    $this
        ->actingAs($user)
        ->get('/profile')
        ->assertOk()
        ->assertSee('alertifyjs@1.14.0/build/alertify.min.js', false)
        ->assertDontSee('alertifyjs@1.14.0/alertify.min.js', false);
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

test('the top bar name wraps to two lines and the avatar uses the theme gradient', function () {
    $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));

    expect($layout)
        ->toContain('-webkit-line-clamp: 2')
        ->toContain('linear-gradient(135deg, var(--teal-100), var(--teal-300))')
        ->toContain('max-width: 224px')
        ->toContain('width: 32px')
        ->toContain('height: 32px');
});
