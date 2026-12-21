<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Sistema OERAAE</title>
        <link rel="icon" type="image/png" href="{{ asset('images/uni-logo-blanco.png') }}">

        <!-- Lora (todo el texto): autoalojada, sin CDN -->
        <link rel="preload" href="/fonts/lora/lora-latin-var.woff2" as="font" type="font/woff2" crossorigin>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            @font-face {
                font-family: 'Lora';
                font-style: normal;
                font-weight: 400 700;
                font-display: swap;
                src: url('/fonts/lora/lora-latin-var.woff2') format('woff2');
            }

            html {
                /* 100 % = 16 px: letra base legible para todas las edades */
                font-size: 100%;
            }

            html,
            body,
            button,
            input,
            select,
            textarea {
                font-family: 'Lora', Georgia, 'Times New Roman', serif;
                font-weight: 600;
                font-variant-numeric: lining-nums;
            }

            label {
                font-weight: 600;
            }

            /* Tailwind fija 500 con .font-medium; las etiquetas suben a 600 */
            label.font-medium {
                font-weight: 600;
            }
        </style>
    </head>
    <body class="text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 object-contain" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
