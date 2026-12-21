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
            background-color: var(--surface, #f4f6f8);
            color: var(--text, #172b3a);
        }

        /* Barra lateral: azul sólido, sin degradados ni vidrio */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: min(200px, 68vw);
            height: 100vh;
            background-color: var(--brand-sidebar, #0a7db5);
            color: #fff;
            z-index: 1000;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-right: 1px solid #086b9c;
        }

        body.sidebar-collapsed .sidebar {
            transform: translateX(-200px);
        }

        .sidebar .logo {
            position: relative;
            padding: 1.1rem 0.75rem 0.9rem;
            text-align: center;
            flex-shrink: 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
        }

        .sidebar-logo-image {
            display: block;
            width: 40px;
            height: 40px;
            object-fit: contain;
            margin: 0 auto 0.45rem;
        }

        .sidebar .logo h4 {
            margin: 0;
            font-weight: 700;
            color: #fff;
            font-size: 1.12rem;
            letter-spacing: 0.01em;
        }

        .sidebar .logo small {
            display: block;
            margin-top: 0.15rem;
            color: #e3f4fc;
            font-size: 0.75rem;
        }

        .sidebar .nav {
            flex: 1 1 auto;
            min-height: 0;
            flex-wrap: nowrap;
            overflow-x: hidden;
            overflow-y: auto;
            padding: 0.45rem 0.35rem 1rem;
            gap: 0;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.4) transparent;
        }

        .sidebar .nav::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar .nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.4);
        }

        .sidebar .nav-item {
            width: 100%;
        }

        .sidebar .nav-link {
            color: #fff;
            padding: 0.5rem 0.45rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 0.25rem;
            border-left: 3px solid transparent;
            font-size: 0.88rem;
            line-height: 1.25;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background-color: var(--brand-sidebar-hover, #086b9c);
        }

        .sidebar .nav-link.active {
            color: #fff;
            background-color: var(--brand-sidebar-active, #065d88);
            border-left-color: #fff;
        }

        .sidebar .nav-link:focus-visible,
        .sidebar-footer .nav-link:focus-visible {
            outline: 2px solid #fff;
            outline-offset: -2px;
        }

        .sidebar .nav-link i {
            width: 16px;
            flex: 0 0 16px;
            font-size: 0.9rem;
            text-align: center;
        }

        .sidebar .nav-link span:not(.badge) {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar .nav-link .badge {
            flex: 0 0 auto;
        }

        .sidebar .nav-link .badge.bg-danger {
            background-color: #c62828 !important;
            border-color: #c62828;
            color: #fff !important;
        }

        .sidebar-section-title {
            padding: 0.55rem 0.7rem 0.2rem;
            color: #d6eefb;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .sidebar-footer {
            flex-shrink: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.22);
            padding: 0.45rem 0.5rem;
        }

        .sidebar-footer form {
            margin: 0;
        }

        .sidebar-footer .nav-link {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.45rem;
            border: none;
            border-left: 3px solid transparent;
            border-radius: 0.25rem;
            background: transparent;
            color: #fff;
            font-size: 0.88rem;
            font-weight: 600;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-footer .nav-link:hover {
            background-color: var(--brand-sidebar-hover, #086b9c);
            color: #fff;
        }

        .sidebar-footer .nav-link i {
            width: 16px;
            flex: 0 0 16px;
            font-size: 0.9rem;
            text-align: center;
        }

        /* Botón de cierre del sidebar: visible en todas las pantallas */
        .sidebar-close {
            position: absolute;
            top: 0.45rem;
            right: 0.45rem;
            width: 26px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            border-radius: 0.25rem;
            color: #fff;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .sidebar-close:hover,
        .sidebar-close:focus-visible {
            color: #fff;
            background-color: var(--brand-sidebar-hover, #086b9c);
        }

        .sidebar-close:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 1px;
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

        /* Barra superior: celeste sólido con texto azul marino (AA) */
        .top-navbar {
            background-color: var(--brand-topbar, #4ac8f5);
            padding: 0.55rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            position: sticky;
            top: 0;
            z-index: 999;
            min-height: 3.3rem;
            border-bottom: 1px solid #27aae1;
            color: var(--brand-ink, #08344d);
        }

        .top-navbar .user-info {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            min-width: 0;
        }

        .top-navbar .user-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            min-width: 0;
        }

        .top-navbar .user-name {
            font-weight: 600;
            color: #08344d;
            max-width: 224px;
            line-height: 1.2;
            text-align: right;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            overflow-wrap: anywhere;
        }

        .top-navbar .user-role {
            color: #08344d;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: right;
            white-space: nowrap;
        }

        .top-navbar .user-avatar {
            width: 32px;
            height: 32px;
            flex: 0 0 auto;
            border-radius: 50%;
            background-color: #d9f0fc;
            color: #08344d;
            border: 1px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.15rem;
        }

        .topbar-action {
            position: relative;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.3rem;
            color: #08344d;
            background: transparent;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .topbar-action:hover,
        .topbar-action:focus-visible {
            background-color: rgba(255, 255, 255, 0.38);
            color: #08344d;
        }

        .topbar-action .topbar-badge {
            position: absolute;
            top: 1px;
            right: 0;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border-radius: 999px;
            background: #c62828;
            color: #fff;
            border: 1px solid #ffffff;
            font-size: 0.68rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        /* Content Area */
        .content-wrapper {
            padding: 1.25rem 1.5rem;
        }

        @media (max-width: 575.98px) {
            .content-wrapper {
                padding: 1rem;
            }

            .top-navbar {
                padding: 0.55rem 0.85rem;
            }

            .top-navbar .user-meta,
            .top-navbar .user-name {
                display: none;
            }

            .top-navbar .user-info {
                gap: 0;
            }
        }

        /* Mobile Toggle */
        .sidebar-toggle {
            background: transparent;
            border: none;
            font-size: 1.15rem;
            color: #08344d;
            cursor: pointer;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 0.3rem;
            transition: background-color 0.15s, transform 0.15s ease;
        }

        .sidebar-toggle:hover {
            background-color: rgba(255, 255, 255, 0.38);
        }

        .sidebar-toggle:active {
            transform: scale(0.9);
        }

        .sidebar-toggle:focus-visible {
            outline: 2px solid #08344d;
            outline-offset: 1px;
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
            .sidebar,
            .main-content,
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
            background-color: rgba(6, 47, 71, 0.55);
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
    <nav class="sidebar" id="sidebar" aria-label="Menú principal">
        <div class="logo">
            <img class="sidebar-logo-image" src="{{ asset('images/uni-logo-blanco.png') }}" alt="Escudo de la Universidad Nacional de Ingeniería" width="40" height="40">
            <h4>Sistema OERAAE</h4>
            <small>Módulo Docentes</small>
            <button type="button" class="sidebar-close" id="sidebarClose" title="Ocultar menú" aria-label="Ocultar menú">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>

        <div class="sidebar-section-title">General</div>

        <ul class="nav flex-column">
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
            <button class="sidebar-toggle" id="sidebarToggle" title="Panel lateral" aria-label="Mostrar u ocultar el menú">
                <i class="fas fa-bars"></i>
            </button>

            <div class="ms-auto d-flex align-items-center gap-2">
                <div class="topbar-actions">
                    <a href="{{ route('mensajes.index') }}"
                       class="topbar-action"
                       title="Mensajes"
                       aria-label="Mensajes{{ $mensajesNoLeidos > 0 ? ' ('.$mensajesNoLeidos.' sin leer)' : '' }}">
                        <i class="fas fa-envelope"></i>
                        @if ($mensajesNoLeidos > 0)
                            <span class="topbar-badge" aria-hidden="true">{{ $mensajesNoLeidos }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="topbar-action"
                       title="Mi Cuenta"
                       aria-label="Mi Cuenta">
                        <i class="fas fa-user-cog"></i>
                    </a>
                </div>

                <div class="user-info">
                    <div class="user-meta">
                        <span class="user-name" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</span>
                        <span class="user-role">{{ Auth::user()->esAdmin() ? 'Administrador' : 'Docente' }}</span>
                    </div>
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
