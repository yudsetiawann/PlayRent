<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PlayRent') }} - Rental PlayStation</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts: Outfit + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:500,600,700,800|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-white min-h-screen flex flex-col selection:bg-coral-500 selection:text-white relative">
    <x-game-backdrop variant="dusk" />

    <!-- Navbar Header -->
    <header class="sticky top-0 z-50 border-b border-white/10 bg-[#1E141B]/75 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <x-application-logo class="w-9 h-9 transition-transform duration-200 group-hover:-rotate-3 group-hover:scale-105" />
                    <div class="leading-none">
                        <span class="font-display text-xl font-extrabold tracking-tight text-white">Play<span class="text-coral-400">Rent</span></span>
                        <span class="block text-[10px] font-medium text-[#FCD5B5]/75 tracking-wide">ARCADE LOUNGE</span>
                    </div>
                </a>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-semibold">
                    <a href="{{ route('catalog.units') }}" class="text-[#F7EDE0]/85 hover:text-coral-400 transition">Katalog Konsol</a>
                    <a href="{{ route('catalog.packages') }}" class="text-[#F7EDE0]/85 hover:text-coral-400 transition">Paket Tarif Sewa</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="pr-btn-primary text-xs py-2 px-4">
                            Ke Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-2 text-sm font-semibold text-[#F7EDE0] hover:text-white transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="pr-btn-primary text-xs py-2 px-4">
                            Daftar Pelanggan
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Asymmetric Hero Section -->
    <main class="flex-grow relative z-10">
        <section class="pt-12 pb-16 sm:pt-20 sm:pb-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                    <!-- Left Column: Editorial Headline (7 cols) -->
                    <div class="lg:col-span-7 text-left pr-enter">
                        <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#3A2128]/90 border border-coral-400/40 text-[#FFD2A6] text-xs font-semibold mb-6">
                            <span class="w-2 h-2 rounded-full bg-sage-100 animate-pulse"></span>
                            Ruang Main Hangat &bull; Booking Real-Time
                        </div>

                        <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight text-white leading-[1.08]">
                            Main PlayStation Lebih
                            <span class="text-[#FFB37B]">Santai, Cepat</span>
                            &amp; Tanpa Antre.
                        </h1>

                        <p class="mt-5 text-base sm:text-lg text-[#F7EDE0]/85 leading-relaxed max-w-xl">
                            Cek unit PS5, PS4, hingga PS3 yang lagi kosong langsung dari rumah. Pilih jam main, kunci kursi favoritmu, dan nikmati tarif transparan dengan struk resmi.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="{{ route('catalog.units') }}" class="pr-btn-primary text-sm px-6 py-3.5">
                                Lihat Katalog Konsol
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                            <a href="{{ route('catalog.packages') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-[#FFFDF9]/12 hover:bg-[#FFFDF9]/20 text-[#FFF8EE] font-semibold text-sm border border-[#FCD5B5]/30 transition">
                                Cek Daftar Paket &amp; Tarif
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Cozy Lounge Card with Mascot (5 cols) -->
                    <div class="lg:col-span-5 pr-enter pr-enter-2">
                        <div class="relative bg-[#FFFDF9] text-espresso-900 rounded-[2rem] p-6 sm:p-7 border border-[#E8D9C5] border-b-[5px] border-b-[#D5BC9D] shadow-warm-lg lg:rotate-1">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-coral-100 text-coral-700">
                                        Lounge Ready
                                    </span>
                                    <h2 class="font-display text-2xl font-extrabold text-espresso-900 mt-2.5">
                                        Siap Mabar Sore Ini?
                                    </h2>
                                    <p class="text-xs text-espresso-700 mt-1 leading-relaxed">
                                        Semua konsol dirawat rutin dengan TV 4K HDR &amp; DualSense responsif.
                                    </p>
                                </div>
                                <x-mascot mood="happy" size="md" class="shrink-0 animate-float-gentle -mt-2" />
                            </div>

                            <!-- Mini Station Preview Rows -->
                            <div class="mt-5 space-y-2.5">
                                <div class="flex items-center justify-between p-3 rounded-2xl bg-[#FFF6EA] border border-[#EAD8C3]">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-xl bg-coral-500 text-white font-display font-bold text-xs flex items-center justify-center">PS5</span>
                                        <div>
                                            <div class="text-xs font-bold text-espresso-900">PlayStation 5 Pro &amp; Disc</div>
                                            <div class="text-[11px] text-espresso-500">4K 120Hz &bull; DualSense Edge</div>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sage-100 text-sage-700">Tersedia</span>
                                </div>

                                <div class="flex items-center justify-between p-3 rounded-2xl bg-[#FFF6EA] border border-[#EAD8C3]">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-xl bg-espresso-800 text-cream-100 font-display font-bold text-xs flex items-center justify-center">PS4</span>
                                        <div>
                                            <div class="text-xs font-bold text-espresso-900">PlayStation 4 Pro Lounge</div>
                                            <div class="text-[11px] text-espresso-500">Koleksi game bola &amp; co-op</div>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-honey-100 text-honey-700">Favorit</span>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#EFE2D0] flex items-center justify-between text-xs text-espresso-700">
                                <span>Toleransi telat 10 menit</span>
                                <a href="{{ route('catalog.units') }}" class="font-bold text-coral-600 hover:text-coral-700">
                                    Cek Status Unit &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Asymmetric Bento Features -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-12 gap-6 pr-enter pr-enter-3">
                    <div class="md:col-span-5 bg-[#FFFDF9]/95 text-espresso-900 rounded-[1.75rem] rounded-tl-[2.75rem] p-6 sm:p-7 border border-[#E8D9C5] border-b-[4px] border-b-[#D5BC9D] shadow-warm-md">
                        <div class="w-11 h-11 rounded-2xl bg-coral-100 text-coral-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-xl font-bold text-espresso-900 mb-2">Konsol PlayStation Lengkap</h3>
                        <p class="text-sm text-espresso-700 leading-relaxed">
                            Pilihan konsol PS5 Pro, PS5 Disc, PS4 Pro, hingga PS3 Super Slim lengkap dengan controller DualSense dan TV 4K HDR.
                        </p>
                    </div>

                    <div class="md:col-span-4 bg-[#FFF6EA]/95 text-espresso-900 rounded-[1.5rem] p-6 border border-[#E8D9C5] border-b-[4px] border-b-[#D5BC9D] shadow-warm-md">
                        <div class="w-11 h-11 rounded-2xl bg-honey-100 text-honey-700 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-espresso-900 mb-2">Reservasi Online Anti-Bentrok</h3>
                        <p class="text-sm text-espresso-700 leading-relaxed">
                            Pesan stasiun bermain dari rumah dengan jadwal pasti. Sistem otomatis mencegah bentrok jadwal bermain.
                        </p>
                    </div>

                    <div class="md:col-span-3 bg-[#EFFAF5]/95 text-espresso-900 rounded-[1.75rem] rounded-br-[2.75rem] p-6 border border-[#C6E8D6] border-b-[4px] border-b-[#A8D9BF] shadow-warm-md">
                        <div class="w-11 h-11 rounded-2xl bg-sage-100 text-sage-700 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-espresso-900 mb-2">Tarif Jelas &amp; Struk PDF</h3>
                        <p class="text-sm text-espresso-700 leading-relaxed">
                            Kalkulasi denda otomatis dengan 10 menit grace period, bayar tunai/QRIS, dan bukti struk resmi.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-white/10 bg-[#1D1217]/90 py-5 text-center text-xs text-[#FCD5B5]/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} <strong class="text-white font-display">PlayRent</strong> &mdash; Sistem Informasi Rental PlayStation.
        </div>
    </footer>
</body>
</html>
