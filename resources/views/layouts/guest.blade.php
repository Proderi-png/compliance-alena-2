<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="emerald">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @livewireStyles
        @filamentStyles
        @vite(['resources/css/app.css'])
    </head>
    <body>
        <div class="font-sans antialiased bg-gray-100">
            <!-- Navbar -->
            @include('layouts.navbar-guest')
            <!-- Content main -->
            <main>
                <!-- Slot main -->
                {{ $slot }}
            </main>
        </div>

        @stack('script')

        @filamentScripts
        @livewireScripts
        @vite(['resources/js/app.js'])
        <script src="https://kit.fontawesome.com/049e213d27.js" crossorigin="anonymous"></script>
    </body>
</html>
