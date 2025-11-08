<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                /* ... vos règles précédentes ... */
                background-image: url('{{ asset('images/Fond.png') }}');
                background-repeat: no-repeat;
                background-size: cover;
                background-position: center;
                
                /* VSuccess/ Règle garantie pour laisser de l'espace sur mobile */
                padding-left: 1rem; /* 16px de marge à gauche */
                padding-right: 1rem; /* 16px de marge à droite */
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 **px-4**">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="**max-w-sm mx-auto** sm:max-w-md mt-6 px-6 py-8 
                bg-white/20 backdrop-blur-sm 
                shadow-xl hover:shadow-2xl hover:bg-white/30 transition-all duration-300 
                sm:rounded-2xl">
                
                {{ $slot }}
            </div>
        </div>
    </body>
</html>