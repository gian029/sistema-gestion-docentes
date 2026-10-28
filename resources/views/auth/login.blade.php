<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión</title>

    <!-- Lora (todo el texto): precarga del archivo variable -->
    <link rel="preload" href="/fonts/lora/lora-latin-var.woff2" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/login.css'])
</head>

<body>

    <div class="login-page">

        <div class="login-card">

            <div class="login-title">
                <h1>Sistema de Entrenamiento</h1>
                <p>Inicia sesión para continuar</p>
            </div>

            @if (session('status'))
                <p>
                    {{ session('status') }}
                </p>
            @endif

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="form-group">
                    <label for="codAcceso">
                        Código de acceso
                    </label>

                    <input
                        id="codAcceso"
                        class="form-input"
                        type="text"
                        name="codAcceso"
                        value="{{ old('codAcceso') }}"
                        required
                        autofocus
                        autocomplete="username"
                        maxlength="9"
                    >

                    @error('codAcceso')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="password">
                        Contraseña
                    </label>

                    <input
                        id="password"
                        class="form-input"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <button
                    type="submit"
                    class="login-button"
                >
                    Iniciar sesión
                </button>


                <div class="recovery">
                    <button
                        type="button"
                        class="forgot-password"
                        id="recoveryToggle"
                        aria-expanded="false"
                        aria-controls="recoveryHelp"
                    >
                        ¿Olvidaste tu contraseña?
                    </button>

                    <div class="recovery-help" id="recoveryHelp" hidden>
                        <p class="recovery-help-title">
                            Recuperación asistida por el administrador
                        </p>

                        <ol>
                            <li>Comunícate con el administrador del sistema.</li>
                            <li>Él restablecerá tu contraseña y te indicará una nueva.</li>
                            <li>
                                Ingresa con esa contraseña y cámbiala en
                                <strong>Mi Cuenta → Actualizar Contraseña</strong>.
                            </li>
                        </ol>
                    </div>
                </div>

            </form>

        </div>

    </div>

    <script>
        // Muestra u oculta las instrucciones de recuperación de contraseña.
        const recoveryToggle = document.getElementById('recoveryToggle');
        const recoveryHelp = document.getElementById('recoveryHelp');

        if (recoveryToggle && recoveryHelp) {
            recoveryToggle.addEventListener('click', function() {
                const expanded = this.getAttribute('aria-expanded') === 'true';

                this.setAttribute('aria-expanded', String(!expanded));
                recoveryHelp.hidden = expanded;
            });
        }

        // Fix 419 al pulsar "atrás": si la página se restaura desde la caché,
        // se recarga para regenerar el token CSRF de la sesión.
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

</body>

</html>