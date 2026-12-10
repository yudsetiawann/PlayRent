<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="theme-dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PlayRent') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="theme-dark arcade-bg font-sans text-ink antialiased selection:bg-primary selection:text-primary-contrast min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10">
        <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 rounded-xl overflow-hidden border border-line bg-surface shadow-elevated pr-enter">
            <!-- Left Showcase (Desktop) -->
            <div class="hidden lg:flex lg:col-span-5 flex-col justify-between p-8 bg-surface-2 border-r border-line relative overflow-hidden">
                <div class="relative z-10">
                    <a href="/" class="inline-flex items-center gap-2.5 group">
                        <x-application-logo class="w-10 h-10 transition-transform duration-200 group-hover:scale-105" />
                        <span class="font-display text-2xl font-bold tracking-tight text-ink">Play<span class="text-primary">Rent</span></span>
                    </a>

                    <h2 class="mt-10 font-display text-3xl font-bold leading-tight text-ink">
                        Booking Ruang Main Tanpa Antre.
                    </h2>
                    <p class="mt-3 text-sm text-muted leading-relaxed">
                        Cek ketersediaan unit PS4 &amp; PS5 secara langsung, pilih paket hemat, dan pantau jadwal mainmu dari satu akun.
                    </p>
                </div>

                <!-- Pure CSS/SVG Gaming Illustration -->
                <div class="relative z-10 my-8 flex items-center justify-center">
                    <div class="w-44 h-44 rounded-full bg-gradient-to-tr from-primary/20 via-accent/20 to-transparent border border-line flex items-center justify-center shadow-glow-accent">
                        <x-icon name="gamepad" class="w-20 h-20 text-ink" />
                    </div>
                </div>

                <div class="relative z-10 flex items-center gap-3 text-xs text-muted">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Sistem aktif &bull; {{ config('app.timezone', 'Asia/Jakarta') }}</span>
                </div>
            </div>

            <!-- Right Form Column -->
            <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
                <div class="lg:hidden flex items-center justify-between mb-6">
                    <a href="/" class="inline-flex items-center gap-2.5">
                        <x-application-logo class="w-9 h-9" />
                        <span class="font-display text-xl font-bold tracking-tight text-ink">Play<span class="text-primary">Rent</span></span>
                    </a>
                </div>

                <div class="w-full max-w-md mx-auto">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
