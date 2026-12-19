<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistema OERAAE')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/uni-logo-blanco.png') }}">

    <!-- Lora (todo el texto): precarga del archivo variable -->
    <link rel="preload" href="/fonts/lora/lora-latin-var.woff2" as="font" type="font/woff2" crossorigin>

    <!-- Font Awesome 6 (servido localmente: no depende de CDN) -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">

    <!-- Bootstrap 5.3.8 CSS (servido localmente: no depende de CDN) -->
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">

    <!-- AlertifyJS 1.14.0 CSS (local) -->
    <link rel="stylesheet" href="{{ asset('vendor/alertifyjs/alertify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/alertifyjs/themes/default.min.css') }}">

    <!-- Paleta institucional (sobrescribe Bootstrap; debe ir despues) -->
    @vite(['resources/css/custom.css'])

    @stack('styles')

    <style>
        body {
            font-family: var(--font-body, 'Lora', Georgia, serif);
            background-color: #f7f5ef;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: min(200px, 68vw);
            height: 100vh;
            background-color: #053047;
            color: #fff;
            z-index: 1000;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        body.sidebar-collapsed .sidebar {
            transform: translateX(-200px);
        }

        .sidebar .logo {
            position: relative;
            padding: 1.5rem;
            text-align: center;
            flex-shrink: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo-image {
            display: block;
            width: 48px;
            height: 48px;
            object-fit: contain;
            margin: 0 auto .5rem;
        }

        .sidebar .logo h4 {
            margin: 0;
            font-weight: 700;
            color: #fff;
        }

        .sidebar .logo small {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
        }

        .sidebar .nav {
            flex: 1 1 auto;
            overflow-y: auto;
            padding-bottom: 1rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 0.875rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: #4ab5df;
        }

        .sidebar .nav-link i {
            width: 16px;
            text-align: center;
        }

        .sidebar-footer {
            flex-shrink: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1rem;
        }

        /* Botón de cierre del sidebar: visible en todas las pantallas */
        .sidebar-close {
            position: absolute;
            top: 0.6rem;
            right: 0.6rem;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: none;
            border-radius: 50%;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
        }

        .sidebar-close:hover,
        .sidebar-close:focus-visible {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-close i {
            transition: transform 0.2s ease;
        }

        .sidebar-close:hover i,
        .sidebar-close:focus-visible i {
            transform: translateX(-3px);
        }

        /* Main Content */
        .main-content {
            margin-left: 200px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        body.sidebar-collapsed .main-content {
            margin-left: 0;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: #fff;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .top-navbar .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }

        .top-navbar .user-name {
            font-weight: 600;
            color: #333;
            max-width: 224px;
            line-height: 1.2;
            text-align: right;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            overflow-wrap: anywhere;
        }

        .top-navbar .user-avatar {
            width: 32px;
            height: 32px;
            flex: 0 0 auto;
            border-radius: 50%;
            background-image: linear-gradient(135deg, var(--teal-100), var(--teal-300));
            color: var(--teal-900);
            border: 1px solid var(--teal-300);
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.02em;
        }

        /* Content Area */
        .content-wrapper {
            padding: 1.5rem;
        }

        @media (max-width: 575.98px) {
            .content-wrapper {
                padding: 1rem;
            }

            .top-navbar .user-name {
                display: none;
            }
        }

        /* Mobile Toggle */
        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #333;
            cursor: pointer;
            padding: 0.25rem 0.4rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s, color 0.2s, transform 0.15s ease;
        }

        .sidebar-toggle:hover {
            background-color: rgba(0, 0, 0, 0.06);
        }

        .sidebar-toggle:active {
            transform: scale(0.88);
        }

        .sidebar-toggle:focus-visible {
            outline: 2px solid #4ab5df;
            outline-offset: 2px;
        }

        /* Pequeño giro + rebote al pulsar la hamburguesa (la clase la agrega el JS) */
        @keyframes toggle-pop {
            0% {
                transform: scale(1) rotate(0deg);
            }
            45% {
                transform: scale(0.85) rotate(-90deg);
            }
            100% {
                transform: scale(1) rotate(0deg);
            }
        }

        .sidebar-toggle.is-animating {
            animation: toggle-pop 0.3s ease;
        }

        /* Respeta la preferencia del sistema de reducir movimiento */
        @media (prefers-reduced-motion: reduce) {
            .sidebar-toggle,
            .sidebar-close i {
                transition: none;
            }

            .sidebar-toggle.is-animating {
                animation: none;
            }
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }

            body:not(.sidebar-collapsed) .sidebar {
                transform: translateX(0);
                box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                margin-left: 0;
            }

            body.sidebar-collapsed .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="logo">
            <img class="sidebar-logo-image" src="{{ asset('images/uni-logo-blanco.png') }}" alt="Escudo de la Universidad Nacional de Ingeniería" width="48" height="48">
            <h4>Sistema OERAAE</h4>
            <small><i class="fas fa-chalkboard-teacher me-1"></i>Módulo Docentes</small>
            <button type="button" class="sidebar-close" id="sidebarClose" title="Ocultar menú" aria-label="Ocultar menú">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>

        <ul class="nav flex-column mt-3">
            @php
                $mensajesNoLeidos = auth()->user()->mensajesNoLeidos()->count();
            @endphp
            @if (auth()->user()->esAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.docentes') ? 'active' : '' }}" href="{{ route('admin.docentes') }}">
                        <i class="fas fa-users-cog"></i>
                        <span>Docentes</span>
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Panel</span>
                    </a>
                </li>
                @if (auth()->user()->esDocente())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('horario.docente') ? 'active' : '' }}" href="{{ route('horario.docente') }}">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Horario Docente</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('asistencia.docente') ? 'active' : '' }}" href="{{ route('asistencia.docente') }}">
                            <i class="fas fa-check-double"></i>
                            <span>Asistencia Docente</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('informacion.docente') ? 'active' : '' }}" href="{{ route('informacion.docente') }}">
                            <i class="fas fa-info-circle"></i>
                            <span>Información Docente</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user-cog"></i>
                        <span>Mi Cuenta</span>
                    </a>
                </li>
            @endif
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('mensajes.*') ? 'active' : '' }}" href="{{ route('mensajes.index') }}">
                    <i class="fas fa-envelope"></i>
                    <span>Mensajes</span>
                    @if ($mensajesNoLeidos > 0)
                        <span class="badge bg-danger rounded-pill ms-auto" title="{{ $mensajesNoLeidos }} sin leer">{{ $mensajesNoLeidos }}</span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link text-start w-100 border-0 bg-transparent">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        @php
            // Iniciales para el avatar: dos primeras palabras del nombre.
            $partesNombre = preg_split('/[\s,]+/u', trim((string) Auth::user()->name), -1, PREG_SPLIT_NO_EMPTY);
            $iniciales = mb_strtoupper(mb_substr($partesNombre[0] ?? '', 0, 1).mb_substr($partesNombre[1] ?? '', 0, 1));
        @endphp

        <!-- Top Navbar -->
        <header class="top-navbar">
            <button class="sidebar-toggle" id="sidebarToggle" title="Panel lateral">
                <i class="fas fa-bars"></i>
            </button>

            <div class="ms-auto">
                <div class="user-info">
                    <span class="text-muted user-name" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</span>
                    <div class="user-avatar" title="{{ Auth::user()->name }}" aria-label="Cuenta de {{ Auth::user()->name }}" role="img">{{ $iniciales }}</div>
                </div>
            </div>
        </header>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5.3.8 JS -->
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>

    <!-- AlertifyJS 1.14.0 -->
    <script src="{{ asset('vendor/alertifyjs/alertify.min.js') }}"></script>

    <script>
        // Sidebar Toggle: colapsa/expande en todas las resoluciones.
        // El cierre también está disponible con la flecha dentro del sidebar
        // y, en pantallas pequeñas, con el overlay de fondo.
        const sidebarEl = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarClose = document.getElementById('sidebarClose');
        const isSmallScreen = () => window.innerWidth <= 991.98;

        function restaurarSidebarSegunPantalla() {
            if (isSmallScreen()) {
                document.body.classList.add('sidebar-collapsed');
                sidebarOverlay.classList.remove('show');
            } else {
                document.body.classList.remove('sidebar-collapsed');
                sidebarOverlay.classList.remove('show');
            }
        }

        function abrirSidebar() {
            if (isSmallScreen()) {
                document.body.classList.remove('sidebar-collapsed');
                sidebarOverlay.classList.add('show');
            } else {
                document.body.classList.remove('sidebar-collapsed');
                sidebarOverlay.classList.remove('show');
            }
        }

        function cerrarSidebar() {
            document.body.classList.add('sidebar-collapsed');
            sidebarOverlay.classList.remove('show');
        }

        // En pantallas grandes el sidebar arranca visible; en pequeñas, cerrado.
        restaurarSidebarSegunPantalla();

        // Pequeña animación de la hamburguesa en cada clic (giro + rebote).
        function animarToggleSidebar() {
            sidebarToggle.classList.remove('is-animating');
            // Forzar recálculo para reiniciar la animación si se pulsa seguido.
            void sidebarToggle.offsetWidth;
            sidebarToggle.classList.add('is-animating');
        }

        sidebarToggle.addEventListener('animationend', function() {
            sidebarToggle.classList.remove('is-animating');
        });

        sidebarToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            animarToggleSidebar();
            if (document.body.classList.contains('sidebar-collapsed')) {
                abrirSidebar();
            } else {
                cerrarSidebar();
            }
        });

        sidebarOverlay.addEventListener('click', function() {
            cerrarSidebar();
        });

        sidebarClose.addEventListener('click', function(e) {
            e.stopPropagation();
            cerrarSidebar();
        });

        // Cerrar el sidebar desde un enlace del menú en pantallas pequeñas.
        document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (isSmallScreen()) {
                    cerrarSidebar();
                }
            });
        });

        // Mantener coherencia al cambiar el tamaño de la ventana.
        window.addEventListener('resize', restaurarSidebarSegunPantalla);

        // Fix 419 al pulsar "atrás": si el navegador restaura la página
        // desde bfcache, se recarga para regenerar el token CSRF de la sesión.
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
            restaurarSidebarSegunPantalla();
        });

        // Token CSRF global para las peticiones fetch().
        window.csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '';

        // Codifica datos antes de insertarlos con innerHTML. Evita XSS
        // (inyección de código en el navegador) cuando el valor viene de la
        // base de datos o de una petición.
        window.escaparHtml = function (valor) {
            return String(valor ?? '').replace(/[&<>"']/g, function (caracter) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[caracter];
            });
        };

        window.correoSeguro = function (valor) {
            const correo = String(valor ?? '').trim();

            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo) ? correo : '';
        };

        // Confirmación segura: usa Alertify si está disponible; si falla, confirm() nativo.
        window.confirmarAccion = function(titulo, mensaje, si, no) {
            var textoPlano = String(mensaje).replace(/<[^>]+>/g, '');
            if (typeof alertify !== 'undefined') {
                try {
                    alertify.confirm(titulo, mensaje, si, no);
                    return;
                } catch (err) {
                    console.error('Alertify falló, usando confirm()', err);
                }
            }
            if (window.confirm(textoPlano + ' ¿Deseas continuar?')) {
                si();
            } else if (typeof no === 'function') {
                no();
            }
        };
    </script>

    @stack('scripts')
</body>
</html>
