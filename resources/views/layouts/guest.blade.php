<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-[Poppins] text-gray-900 antialiased">
        <div class="min-h-screen flex max-w-7xl mx-auto justify-center">
            <div class="relative flex flex-col m-6 space-y-8 bg-white shadow-2xl rounded-2xl md:flex-row md:space-y-0 w-full">
                <!-- left side -->
                <div class="relative md:w-1/2">
                    <img
                        src="{{ Vite::asset('resources/images/login-hero.webp') }}"
                        alt="img"
                        class="w-full h-full hidden md:block rounded-l-2xl object-cover"
                    />
                </div>

                <!-- right side -->
                <div class="flex flex-col justify-center p-8 md:p-14 md:w-1/2">
                    <div class="text-center mb-4 flex justify-center">
                        <a href="/" class="text-4xl font-bold text-gray-800"><img src="{{ Vite::asset('resources/images/logo.webp') }}" alt="{{ config('app.name', 'Laravel') }}" /></a>
                    </div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
