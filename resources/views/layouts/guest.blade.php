<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MUDEP') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Couleurs MUDEP (bannière + logo du site) -->
        <style>
            :root {
                --mudep-orange: #F7941D;
                --mudep-orange-hover: #e58519;
                --mudep-green: #39B54A;
                --mudep-brown: #5C4033;
                --mudep-brown-light: #7D5A4A;
                --mudep-bg-light: #FEF9F5;
            }
            .mudep-login-page {
                min-height: 100vh;
                background: linear-gradient(135deg, #F7941D 0%, #39B54A 100%);
                color: #5C4033;
            }
            .mudep-login-page .mudep-logo-text {
                color: #fff;
                font-weight: 800;
                text-shadow: 0 1px 2px rgba(0,0,0,0.15);
            }
            .mudep-login-page .mudep-logo-sub {
                color: rgba(255,255,255,0.95);
                font-size: 0.875rem;
            }
            .mudep-login-page .mudep-card {
                background: #fff;
                border-radius: 1rem;
                box-shadow: 0 25px 50px -12px rgba(0,0,0,0.2);
                border-top: 4px solid var(--mudep-orange);
            }
            .mudep-login-page .mudep-card h1 { color: var(--mudep-brown); }
            .mudep-login-page .mudep-card p.text-muted { color: var(--mudep-brown-light); }
            .mudep-login-page .mudep-card button[type="submit"] {
                background: var(--mudep-orange) !important;
                border-color: var(--mudep-orange) !important;
            }
            .mudep-login-page .mudep-card button[type="submit"]:hover {
                background: var(--mudep-orange-hover) !important;
            }
            .mudep-login-page .mudep-card a:not([class*="underline"]) {
                color: var(--mudep-orange) !important;
            }
            .mudep-login-page .mudep-card a:hover { color: var(--mudep-green) !important; }
            .mudep-login-page .mudep-card input:focus {
                border-color: var(--mudep-orange);
                ring-color: var(--mudep-orange);
            }
            .mudep-login-page .mudep-card input[type="checkbox"]:focus {
                --tw-ring-color: var(--mudep-orange);
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased mudep-login-page">
        <div class="min-h-screen flex flex-col sm:justify-center items-center py-8 sm:py-0 px-4">
            <div class="mb-6 text-center">
                <a href="/" class="inline-block no-underline">
                    <div class="mudep-logo-text text-3xl tracking-wide">MUDEP</div>
                    <div class="mudep-logo-sub mt-1">
                        Mutuelle pour le Développement de Pliké-Totokro
                    </div>
                </a>
            </div>

            <div class="mudep-card w-full sm:max-w-md px-6 py-6">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
