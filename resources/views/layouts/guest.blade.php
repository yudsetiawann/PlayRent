<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PlayRent') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts: Outfit (Display) + Plus Jakarta Sans (Body) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:500,600,700,800|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-espresso-900 antialiased selection:bg-coral-500 selection:text-white relative min-h-screen">
        <x-game-backdrop variant="dusk" />

        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10 relative z-10">
            <div class="w-full sm:max-w-md relative pr-enter">
                <!-- Brand Header & Mascot Peek -->
                <div class="flex items-center justify-between mb-4 px-2">
                    <a href="/" class="inline-flex items-center gap-2.5 group">
                        <x-application-logo class="w-10 h-10 transition-transform duration-200 group-hover:scale-105 group-hover:-rotate-3" />
                        <div>
                            <span class="font-display text-2xl font-extrabold tracking-tight text-white">Play<span class="text-coral-400">Rent</span></span>
                            <span class="block text-[11px] font-medium text-[#FCD5B5]/80 -mt-1">Sunset Arcade Lounge</span>
                        </div>
                    </a>
                    <x-mascot mood="happy" size="sm" class="animate-float-gentle" />
                </div>

                <!-- Warm Tactile Auth Card -->
                <div class="w-full px-6 py-7 sm:px-8 bg-[#FFFDF9]/95 border border-[#E8D9C5] border-b-[4px] border-b-[#D5BC9D] shadow-warm-lg rounded-[1.75rem]">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
