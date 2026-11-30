<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PlayRent') }} - Rental PlayStation</title>

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts: Outfit (Display) + Plus Jakarta Sans (Body) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:500,600,700,800|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-espresso-900 selection:bg-coral-500 selection:text-white relative min-h-screen">
        <x-game-backdrop variant="light" />

        <div class="min-h-screen flex flex-col relative z-10">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="pt-6 pb-2">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="bg-[#FFFDF9]/90 border border-[#E8D9C5] rounded-[1.5rem] px-6 py-5 shadow-warm-sm pr-enter">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1 py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <x-alert />
                    {{ $slot }}
                </div>
            </main>

            <!-- Footer -->
            <footer class="mt-8 border-t border-[#E8D9C5]/80 bg-[#FFF8EE]/85 py-5 text-xs text-espresso-700">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <x-application-logo class="w-5 h-5" />
                        <span>&copy; {{ date('Y') }} <strong class="font-display text-espresso-900">PlayRent</strong> — Lounge &amp; Rental PlayStation.</span>
                    </div>
                    <span class="text-espresso-500">
                        Main nyaman, tarif transparan, booking tanpa antre &bull;
                        <a href="https://commons.wikimedia.org" target="_blank" rel="noopener noreferrer" class="underline hover:text-coral-600" title="Foto konsol PlayStation dari Wikimedia Commons (CC0 / CC BY / CC BY-SA)">Atribusi Foto Konsol</a>
                    </span>
                </div>
            </footer>
        </div>
    </body>
</html>
