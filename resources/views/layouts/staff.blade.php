<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PlayRent') }} - Panel Staf</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body x-data="{ sidebarOpen: false }" class="font-sans antialiased bg-canvas text-ink selection:bg-primary selection:text-primary-contrast min-h-screen flex">
        @php
            $user = auth()->user();
            $canUnits = $user->can('units.view') && Route::has('units.index');
            $canPackages = $user->can('packages.view') && Route::has('packages.index');
            $canCustomers = $user->can('customers.view') && Route::has('customers.index');
            $hasMaster = $canUnits || $canPackages || $canCustomers;

            $canUsers = $user->can('users.view') && Route::has('admin.users.index');
            $canRoles = $user->can('roles.view') && Route::has('admin.roles.index');
            $hasSettings = $canUsers || $canRoles;
        @endphp

        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/50 lg:hidden" style="display: none;"></div>

        <!-- Left Sidebar (Desktop static, Mobile drawer) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-surface border-r border-line flex flex-col transition-transform duration-200 lg:static lg:inset-auto lg:shrink-0">
            <!-- Brand -->
            <div class="h-16 px-5 border-b border-line flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <x-application-logo class="w-8 h-8" />
                    <div>
                        <span class="font-display text-lg font-bold tracking-tight text-ink">Play<span class="text-primary">Rent</span></span>
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-muted -mt-1">Staff Console</span>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-sm text-muted hover:text-ink" aria-label="Tutup sidebar">
                    <x-icon name="x" class="w-5 h-5" />
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary text-primary-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                        <x-icon name="home" class="w-4 h-4 shrink-0" />
                        <span>Dashboard</span>
                    </a>

                    @if ($user->can('rentals.view') && Route::has('rentals.index'))
                        <a href="{{ route('rentals.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('rentals.*') || request()->routeIs('payments.*') ? 'bg-primary text-primary-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                            <x-icon name="receipt" class="w-4 h-4 shrink-0" />
                            <span>Transaksi Rental</span>
                        </a>
                    @endif

                    @if ($user->can('reports.view') && Route::has('admin.reports.index'))
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-primary text-primary-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                            <x-icon name="chart" class="w-4 h-4 shrink-0" />
                            <span>Laporan</span>
                        </a>
                    @endif
                </div>

                @if ($hasMaster)
                    <div class="space-y-1">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-muted">Data Master</p>
                        @if ($canUnits)
                            <a href="{{ route('units.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('units.*') ? 'bg-accent text-accent-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                                <x-icon name="gamepad" class="w-4 h-4 shrink-0" />
                                <span>Unit Konsol</span>
                            </a>
                        @endif
                        @if ($canPackages)
                            <a href="{{ route('packages.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('packages.*') ? 'bg-accent text-accent-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                                <x-icon name="tag" class="w-4 h-4 shrink-0" />
                                <span>Paket Tarif</span>
                            </a>
                        @endif
                        @if ($canCustomers)
                            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('customers.*') ? 'bg-accent text-accent-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                                <x-icon name="users" class="w-4 h-4 shrink-0" />
                                <span>Pelanggan</span>
                            </a>
                        @endif
                    </div>
                @endif

                @if ($hasSettings)
                    <div class="space-y-1">
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-muted">Pengaturan</p>
                        @if ($canUsers)
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-accent text-accent-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                                <x-icon name="user" class="w-4 h-4 shrink-0" />
                                <span>Manajemen User</span>
                            </a>
                        @endif
                        @if ($canRoles)
                            <a href="{{ route('admin.roles.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('admin.roles.*') ? 'bg-accent text-accent-contrast shadow-sm' : 'text-ink hover:bg-surface-2' }}">
                                <x-icon name="shield" class="w-4 h-4 shrink-0" />
                                <span>Role &amp; Hak Akses</span>
                            </a>
                        @endif
                    </div>
                @endif
            </nav>

            <!-- Sidebar Footer User -->
            <div class="p-3 border-t border-line bg-surface-2">
                <div class="flex items-center justify-between gap-2 px-2 py-1.5">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-ink truncate">{{ $user->name }}</p>
                        <p class="text-[11px] font-semibold text-accent uppercase tracking-wider">{{ ucfirst($user->getRoleNames()->first() ?? 'Staf') }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="p-2 rounded-sm text-muted hover:text-red-700 hover:bg-surface transition-colors" title="Keluar" aria-label="Keluar">
                            <x-icon name="logout" class="w-4 h-4" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Topbar -->
            <header class="sticky top-0 z-30 min-h-[4rem] py-3 bg-surface/90 backdrop-blur border-b border-line px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-md border border-line bg-surface-2 text-ink min-h-[40px] min-w-[40px] flex items-center justify-center shrink-0" aria-label="Buka sidebar">
                        <x-icon name="menu" class="w-5 h-5" />
                    </button>
                    <div class="min-w-0 flex-1 py-0.5">
                        @isset($header)
                            {{ $header }}
                        @else
                            <span class="font-display text-lg font-bold text-ink">PlayRent</span>
                        @endisset
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0" x-data="{ open: false }" @click.outside="open = false">
                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-accent/10 text-accent border border-accent/25">
                        {{ ucfirst($user->getRoleNames()->first() ?? 'Staf') }}
                    </span>
                    <div class="relative">
                        <button type="button" @click="open = !open" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md bg-surface-2 border border-line text-sm font-semibold text-ink hover:border-accent/50 transition-colors min-h-[38px]">
                            <x-icon name="user" class="w-4 h-4 text-muted" />
                            <span class="hidden sm:inline max-w-[140px] truncate">{{ $user->name }}</span>
                            <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-transition class="absolute right-0 mt-2 w-44 rounded-md bg-surface border border-line shadow-elevated py-1 z-50" style="display: none;">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-ink hover:bg-surface-2">Profil Saya</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-surface-2">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <x-alert />
                {{ $slot }}
            </main>

            <footer class="border-t border-line bg-surface px-4 sm:px-6 lg:px-8 py-4 text-xs text-muted flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} <strong class="text-ink">PlayRent</strong> &mdash; Sistem Operasional Rental PlayStation.</span>
                <span>Timezone: {{ config('app.timezone', 'Asia/Jakarta') }}</span>
            </footer>
        </div>

        <x-toast />
    </body>
</html>
