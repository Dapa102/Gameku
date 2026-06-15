<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GameKu') }} - Game Portal</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center bg-surface px-4">
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <a href="/" class="text-4xl font-bold gradient-text">GameKu</a>
                    <p class="text-gray-400 mt-2">Portal Game Seru</p>
                </div>

                <div class="glass rounded-2xl p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>