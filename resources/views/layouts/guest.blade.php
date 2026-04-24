@props(['bgImage' => null, 'title' => 'Bienvenue', 'subtitle' => 'Veuillez vous identifier'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ProxyGaz') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            [x-cloak] { display: none !important; }
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: #000;
            }
            .auth-bg {
                background-image: url("{{ $bgImage ?? '/storage/bg.svg' }}");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 auth-bg relative px-4">
            <!-- Overlay pour la lisibilité -->
            <div class="absolute inset-0 bg-black/60 z-0"></div>

            <!-- Logo -->
            <div class="z-10 mb-8">
                <a href="/">
                    <img src="/storage/logo.png" alt="ProxyGaz Logo" class="h-16 lg:h-20 w-auto brightness-0 invert">
                </a>
            </div>

            <!-- Form Container -->
            <div class="w-full sm:max-w-md px-6 py-8 md:px-8 md:py-10 bg-white shadow-2xl overflow-hidden rounded-3xl z-10">
                <div class="mb-8">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-black tracking-tight">
                        {{ $title }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-2 font-medium">
                        {{ $subtitle }}
                    </p>
                </div>
                
                <div class="text-black">
                    {{ $slot }}
                </div>
            </div>
            
            <!-- Footer -->
            <div class="z-10 mt-8">
                <p class="text-white/50 text-[10px] font-black uppercase tracking-widest text-center">
                    © {{ date('Y') }} ProxyGaz Bénin — Tous droits réservés
                </p>
            </div>
        </div>
    </body>
</html>
