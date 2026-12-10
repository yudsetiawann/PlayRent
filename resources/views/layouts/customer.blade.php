<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="theme-dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PlayRent') }} - Rental PlayStation</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="theme-dark arcade-bg font-sans antialiased text-ink selection:bg-primary selection:text-primary-contrast min-h-screen flex flex-col">
        <!-- Sticky Blur Top Navbar -->
        <nav x-data="{ open: false, userMenu: false }" class="sticky top-0 z-40 border-b border-line bg-surface/85 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Brand -->
                    <div class="flex items-center gap-6 lg:gap-8">
                        <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                            <x-application-logo class="w-9 h-9 transition-transform duration-200 group-hover:scale-105" />
                            <span class="font-display text-xl font-bold tracking-tight text-ink">Play<span class="text-primary">Rent</span></span>
                        </a>

                        <!-- Desktop Nav -->
                        <div class="hidden lg:flex items-center gap-1.5">
                            @auth
                                <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold transition-colors whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink hover:bg-surface-2/60' }}">
                                    Dashboard
                                </a>
                                @role('pelanggan')
                                    @if (Route::has('catalog.units'))
                                        <a href="{{ route('catalog.units') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold transition-colors whitespace-nowrap {{ request()->routeIs('catalog.*') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink hover:bg-surface-2/60' }}">
                                            Katalog Unit &amp; Tarif
                                        </a>
                                    @endif
                                    @if (Route::has('customer.bookings.create'))
                                        <a href="{{ route('customer.bookings.create') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold transition-colors whitespace-nowrap {{ request()->routeIs('customer.bookings.create') ? 'bg-primary text-primary-contrast' : 'text-muted hover:text-ink hover:bg-surface-2/60' }}">
                                            Booking Rental
                                        </a>
                                    @endif
                                    @if (Route::has('customer.bookings.index'))
                                        <a href="{{ route('customer.bookings.index') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold transition-colors whitespace-nowrap {{ request()->routeIs('customer.bookings.index') || request()->routeIs('customer.bookings.show') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink hover:bg-surface-2/60' }}">
                                            Riwayat Sewa Saya
                                        </a>
                                    @endif
                                @endrole
                            @else
                                @if (Route::has('catalog.units'))
                                    <a href="{{ route('catalog.units') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold transition-colors whitespace-nowrap {{ request()->routeIs('catalog.units') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink hover:bg-surface-2/60' }}">
                                        Katalog Unit
                                    </a>
                                @endif
                                @if (Route::has('catalog.packages'))
                                    <a href="{{ route('catalog.packages') }}" class="px-3.5 py-2 rounded-md text-sm font-semibold transition-colors whitespace-nowrap {{ request()->routeIs('catalog.packages') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink hover:bg-surface-2/60' }}">
                                        Katalog Paket &amp; Tarif
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <!-- Desktop Right -->
                    <div class="hidden lg:flex items-center gap-3">
                        @auth
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-accent/20 text-purple-200 border border-accent/40">
                                {{ ucfirst(auth()->user()->getRoleNames()->first() ?? 'Pelanggan') }}
                            </span>

                            <div class="relative" @click.outside="userMenu = false">
                                <button type="button" @click="userMenu = !userMenu" class="inline-flex items-center gap-2 px-3 py-2 rounded-md bg-surface-2 border border-line text-sm font-semibold text-ink hover:border-accent/60 transition-colors min-h-[40px]">
                                    <x-icon name="user" class="w-4 h-4 text-muted" />
                                    <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>

                                <div x-show="userMenu" x-transition class="absolute right-0 mt-2 w-48 rounded-md bg-surface border border-line shadow-elevated py-1 z-50" style="display: none;">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-ink hover:bg-surface-2">Profil Saya</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-surface-2">
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}" class="px-4 py-2 rounded-md text-sm font-semibold text-ink hover:bg-surface-2 transition-colors">
                                    Masuk
                                </a>
                            @endif
                            @if (Route::has('register'))
                                <x-button variant="primary" size="sm" :href="route('register')">
                                    Daftar Akun
                                </x-button>
                            @endif
                        @endauth
                    </div>

                    <!-- Mobile Hamburger -->
                    <button type="button" @click="open = !open" class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-md text-ink bg-surface-2 border border-line min-h-[44px] min-w-[44px]" aria-label="Buka menu navigasi" :aria-expanded="open.toString()">
                        <x-icon x-show="!open" name="menu" class="w-5 h-5" />
                        <x-icon x-show="open" name="x" class="w-5 h-5" style="display: none;" />
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div x-show="open" x-transition class="lg:hidden border-t border-line bg-surface px-4 py-4 space-y-2" style="display: none;">
                @auth
                    <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 rounded-md text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink' }}">
                        Dashboard
                    </a>
                    @role('pelanggan')
                        @if (Route::has('catalog.units'))
                            <a href="{{ route('catalog.units') }}" class="block px-3.5 py-2.5 rounded-md text-sm font-semibold {{ request()->routeIs('catalog.*') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink' }}">
                                Katalog Unit &amp; Tarif
                            </a>
                        @endif
                        @if (Route::has('customer.bookings.create'))
                            <a href="{{ route('customer.bookings.create') }}" class="block px-3.5 py-2.5 rounded-md text-sm font-semibold {{ request()->routeIs('customer.bookings.create') ? 'bg-primary text-primary-contrast' : 'text-muted hover:text-ink' }}">
                                Booking Rental
                            </a>
                        @endif
                        @if (Route::has('customer.bookings.index'))
                            <a href="{{ route('customer.bookings.index') }}" class="block px-3.5 py-2.5 rounded-md text-sm font-semibold {{ request()->routeIs('customer.bookings.index') || request()->routeIs('customer.bookings.show') ? 'bg-surface-2 text-ink border border-line' : 'text-muted hover:text-ink' }}">
                                Riwayat Sewa Saya
                            </a>
                        @endif
                    @endrole
                    <div class="pt-3 mt-3 border-t border-line flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-muted">{{ ucfirst(auth()->user()->getRoleNames()->first() ?? 'Pelanggan') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('profile.edit') }}" class="px-3 py-1.5 rounded-sm bg-surface-2 border border-line text-xs font-semibold text-ink">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-sm bg-red-900/40 border border-red-700/50 text-xs font-semibold text-red-200">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    @if (Route::has('catalog.units'))
                        <a href="{{ route('catalog.units') }}" class="block px-3.5 py-2.5 rounded-md text-sm font-semibold text-ink hover:bg-surface-2">Katalog Unit</a>
                    @endif
                    @if (Route::has('catalog.packages'))
                        <a href="{{ route('catalog.packages') }}" class="block px-3.5 py-2.5 rounded-md text-sm font-semibold text-ink hover:bg-surface-2">Katalog Paket &amp; Tarif</a>
                    @endif
                    <div class="pt-3 border-t border-line flex gap-2">
                        @if (Route::has('login'))
                            <x-button variant="secondary" class="flex-1" :href="route('login')">Masuk</x-button>
                        @endif
                        @if (Route::has('register'))
                            <x-button variant="primary" class="flex-1" :href="route('register')">Daftar Akun</x-button>
                        @endif
                    </div>
                @endauth
            </div>
        </nav>

        @isset($header)
            <header class="border-b border-line/70 bg-surface/40">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-1 py-6 sm:py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-alert />
                {{ $slot }}
            </div>
        </main>

        <footer class="border-t border-line bg-surface/70 py-5 text-xs text-muted">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <x-application-logo class="w-5 h-5" />
                    <span>&copy; {{ date('Y') }} <strong class="font-display text-ink">PlayRent</strong> &mdash; Arcade &amp; Console Rental.</span>
                </div>
                <span>Main nyaman, tarif transparan, booking tanpa antre.</span>
            </div>
        </footer>

        <x-toast />
    </body>
</html>
