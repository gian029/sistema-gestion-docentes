<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión</title>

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


                <div class="remember">
                    <label>
                        <input
                            type="checkbox"
                            name="remember"
                        >

                        Recordarme
                    </label>
                </div>


                <button
                    type="submit"
                    class="login-button"
                >
                    Iniciar sesión
                </button>


                @if (Route::has('password.request'))
                    <a
                        class="forgot-password"
                        href="{{ route('password.request') }}"
                    >
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif

            </form>

        </div>

    </div>

    <script>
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