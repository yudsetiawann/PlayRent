<!DOCTYPE html>
<html lang="id" class="theme-dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PlayRent') }} - Rental PlayStation</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="theme-dark arcade-bg font-sans antialiased text-ink min-h-screen flex flex-col selection:bg-primary selection:text-primary-contrast">
    @php
        try {
            $hasUnitsTable = \Illuminate\Support\Facades\Schema::hasTable('units');
            $hasPackagesTable = \Illuminate\Support\Facades\Schema::hasTable('rental_packages');
            $availableUnits = $hasUnitsTable ? \App\Models\Unit::where('status', 'available')->count() : 0;
            $totalUnits = $hasUnitsTable ? \App\Models\Unit::count() : 0;
            $featuredPackages = $hasPackagesTable ? \App\Models\RentalPackage::where('is_active', true)->orderBy('price')->take(3)->get() : collect();
        } catch (\Throwable $e) {
            $availableUnits = 0;
            $totalUnits = 0;
            $featuredPackages = collect();
        }
    @endphp

    <!-- Sticky Navbar -->
    <header class="sticky top-0 z-40 border-b border-line bg-surface/85 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                    <x-application-logo class="w-9 h-9 transition-transform duration-200 group-hover:scale-105" />
                    <div>
                        <span class="font-display text-xl font-bold tracking-tight text-ink">Play<span class="text-primary">Rent</span></span>
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-muted -mt-1">Arcade Lounge</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-semibold">
                    <a href="{{ route('catalog.units') }}" class="text-muted hover:text-ink transition-colors">Katalog Unit</a>
                    <a href="{{ route('catalog.packages') }}" class="text-muted hover:text-ink transition-colors">Katalog Paket &amp; Tarif</a>
                </nav>

                <div class="flex items-center gap-2.5">
                    @auth
                        <x-button variant="primary" size="sm" :href="route('dashboard')">
                            Dashboard
                            <x-icon name="arrow-right" class="w-4 h-4" />
                        </x-button>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 text-sm font-semibold text-ink hover:text-primary transition-colors">
                            Masuk
                        </a>
                        <x-button variant="primary" size="sm" :href="route('register')">
                            Daftar Akun
                        </x-button>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1">
        <!-- Hero Section -->
        <section class="py-12 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-7 pr-enter">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-2 border border-line text-xs font-semibold text-ink mb-6">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>{{ $availableUnits }} dari {{ $totalUnits }} Unit Siap Dimainkan</span>
                        </div>

                        <h1 class="type-display text-ink">
                            Rental PlayStation <span class="text-primary">Modern</span>, Booking Cepat Tanpa Antre.
                        </h1>

                        <p class="mt-5 text-base sm:text-lg text-muted leading-relaxed max-w-xl">
                            Pantau unit PS5, PS4, dan PS3 yang tersedia secara langsung. Pilih paket favorit, tentukan jam mulai, dan nikmati tarif transparan dengan struk resmi.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            <x-button variant="primary" size="lg" :href="auth()->check() ? route('customer.bookings.create') : route('catalog.units')">
                                Booking Sekarang
                                <x-icon name="arrow-right" class="w-4 h-4" />
                            </x-button>
                            <x-button variant="secondary" size="lg" :href="route('catalog.packages')">
                                Lihat Paket &amp; Tarif
                            </x-button>
                        </div>
                    </div>

                    <!-- Arcade Status Summary Panel -->
                    <div class="lg:col-span-5">
                        <x-card variant="raised" padding="lg" class="border-accent/30 shadow-glow-accent">
                            <div class="flex items-center justify-between gap-4 pb-5 border-b border-line">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-accent">Live Lounge Status</p>
                                    <h2 class="type-h2 text-ink mt-1">Siap Mabar Hari Ini</h2>
                                </div>
                                <div class="w-12 h-12 rounded-md bg-primary/15 border border-primary/30 text-primary flex items-center justify-center shrink-0">
                                    <x-icon name="gamepad" class="w-6 h-6" />
                                </div>
                            </div>

                            <div class="mt-5 space-y-3">
                                <div class="flex items-center justify-between p-3.5 rounded-md bg-surface-2 border border-line">
                                    <div>
                                        <p class="text-sm font-bold text-ink">Unit Tersedia Sekarang</p>
                                        <p class="text-xs text-muted">Siap langsung dipakai atau booking</p>
                                    </div>
                                    <span class="font-display text-2xl font-bold text-emerald-400">{{ $availableUnits }}</span>
                                </div>

                                <div class="flex items-center justify-between p-3.5 rounded-md bg-surface-2 border border-line">
                                    <div>
                                        <p class="text-sm font-bold text-ink">Jam Operasional</p>
                                        <p class="text-xs text-muted">{{ config('playrent.open_hour', '09:00') }} &ndash; {{ config('playrent.close_hour', '23:00') }} WIB</p>
                                    </div>
                                    <x-icon name="clock" class="w-5 h-5 text-accent" />
                                </div>

                                <div class="flex items-center justify-between p-3.5 rounded-md bg-surface-2 border border-line">
                                    <div>
                                        <p class="text-sm font-bold text-ink">Toleransi Keterlambatan</p>
                                        <p class="text-xs text-muted">Gratis 10 menit sebelum denda per jam</p>
                                    </div>
                                    <x-badge status="available" label="10 Mnt" size="sm" />
                                </div>
                            </div>
                        </x-card>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Rates -->
        @if ($featuredPackages->isNotEmpty())
            <section class="py-12 border-t border-line/70">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-primary">Tarif Unggulan</p>
                            <h2 class="type-h1 text-ink mt-1">Paket Hemat Pilihan</h2>
                        </div>
                        <a href="{{ route('catalog.packages') }}" class="text-sm font-semibold text-accent hover:underline">
                            Semua Paket &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($featuredPackages as $pkg)
                            <x-card variant="glow" class="flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-accent/20 text-purple-200 border border-accent/40">
                                            {{ $pkg->console_type_label }}
                                        </span>
                                        <span class="text-xs font-semibold text-muted">{{ $pkg->duration_hours }} Jam</span>
                                    </div>
                                    <h3 class="type-h3 text-ink mt-4">{{ $pkg->name }}</h3>
                                    <p class="mt-3 font-display text-3xl font-bold text-primary">{{ $pkg->formatted_price }}</p>
                                    <p class="mt-1 text-xs text-muted">Denda telat {{ $pkg->formatted_penalty }}/jam (toleransi 10 menit)</p>
                                </div>
                                <div class="mt-6">
                                    <x-button variant="secondary" class="w-full" :href="auth()->check() ? route('customer.bookings.create', ['package_id' => $pkg->id]) : route('register')">
                                        Pilih Paket
                                    </x-button>
                                </div>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- 3-Step How It Works -->
        <section class="py-12 border-t border-line/70 bg-surface/30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <p class="text-xs font-bold uppercase tracking-wider text-accent">Cara Kerja</p>
                    <h2 class="type-h1 text-ink mt-1">3 Langkah Langsung Main</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <x-card>
                        <span class="inline-flex w-9 h-9 rounded-full bg-primary text-primary-contrast font-display font-bold items-center justify-center">1</span>
                        <h3 class="type-h3 text-ink mt-4">Pilih Unit &amp; Paket</h3>
                        <p class="mt-2 text-sm text-muted">Cek status konsol PS4/PS5 yang kosong dan pilih durasi bermain sesuai kebutuhanmu.</p>
                    </x-card>
                    <x-card>
                        <span class="inline-flex w-9 h-9 rounded-full bg-accent text-accent-contrast font-display font-bold items-center justify-center">2</span>
                        <h3 class="type-h3 text-ink mt-4">Tentukan Jam Mulai</h3>
                        <p class="mt-2 text-sm text-muted">Booking untuk sekarang atau jadwalkan nanti. Estimasi total dan jam selesai langsung terlihat.</p>
                    </x-card>
                    <x-card>
                        <span class="inline-flex w-9 h-9 rounded-full bg-surface-2 border border-line text-ink font-display font-bold items-center justify-center">3</span>
                        <h3 class="type-h3 text-ink mt-4">Datang &amp; Mulai Sesi</h3>
                        <p class="mt-2 text-sm text-muted">Tunjukkan kode transaksi ke kasir, bayar transparan, dan dapatkan struk resmi.</p>
                    </x-card>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-line bg-surface/80 py-6 text-xs text-muted">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <x-application-logo class="w-5 h-5" />
                <span>&copy; {{ date('Y') }} <strong class="font-display text-ink">PlayRent</strong> &mdash; Rental PlayStation.</span>
            </div>
            <span>Aturan denda transparan: toleransi 10 menit pertama, lalu tarif per jam.</span>
        </div>
    </footer>
</body>
</html>
