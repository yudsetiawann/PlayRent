<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PlayRent') }} - Rental PlayStation Modern</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-900 text-slate-100 min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">
    <!-- Navbar Header -->
    <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/30 group-hover:bg-indigo-500 transition">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 6a4 4 0 0 0-4 4v4a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4v-4a4 4 0 0 0-4-4H7zm3 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm6.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zM8.5 14.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm7 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-white">Play<span class="text-indigo-400">Rent</span></span>
                </a>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center space-x-6 text-sm font-medium">
                    <a href="{{ route('catalog.units') }}" class="text-slate-300 hover:text-white transition">Katalog Konsol</a>
                    <a href="{{ route('catalog.packages') }}" class="text-slate-300 hover:text-white transition">Paket Tarif Sewa</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                            Ke Dashboard
                            <svg class="w-4 h-4 ms-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                            Daftar Pelanggan
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-grow">
        <section class="relative py-16 sm:py-24 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-3xl mx-auto">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-950/80 border border-indigo-700/50 text-indigo-300 text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Sistem Informasi Rental PlayStation Terintegrasi
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                        Main PlayStation Jadi Lebih <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-sky-400">Mudah, Praktis & Real-Time</span>
                    </h1>

                    <p class="mt-6 text-lg sm:text-xl text-slate-300 leading-relaxed">
                        Pantau ketersediaan konsol PlayStation 5, PS4, dan PS3 secara langsung. Nikmati kemudahan booking online tanpa antre dengan tarif transparan dan struk resmi.
                    </p>

                    <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ route('catalog.units') }}" class="px-6 py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-base rounded-xl shadow-lg shadow-indigo-600/30 transition transform hover:-translate-y-0.5">
                            Lihat Katalog Konsol
                        </a>
                        <a href="{{ route('catalog.packages') }}" class="px-6 py-3.5 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-base rounded-xl border border-slate-700 transition">
                            Cek Daftar Paket & Tarif
                        </a>
                    </div>
                </div>

                <!-- 3 Fitur Utama -->
                <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6 backdrop-blur-sm">
                        <div class="w-12 h-12 rounded-xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Konsol PlayStation Lengkap</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Pilihan konsol PS5 Pro, PS5 Disc, PS4 Pro, hingga PS3 Super Slim lengkap dengan controller DualSense dan TV 4K HDR.
                        </p>
                    </div>

                    <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6 backdrop-blur-sm">
                        <div class="w-12 h-12 rounded-xl bg-sky-600/20 text-sky-400 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Reservasi & Booking Online</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Pesan stasiun bermain dari rumah dengan jadwal pasti. Sistem otomatis mencegah bentrok jadwal bermain antar pengguna.
                        </p>
                    </div>

                    <div class="bg-slate-800/60 border border-slate-700/60 rounded-2xl p-6 backdrop-blur-sm">
                        <div class="w-12 h-12 rounded-xl bg-emerald-600/20 text-emerald-400 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Tarif Transparan & Struk Resmi</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Kalkulasi denda otomatis dengan toleransi 10 menit (*grace period*), pembayaran tunai/QRIS, serta bukti cetak struk kasir PDF.
                        </p>
                    </div>
                </div>

                <!-- Kotak Kredensial Demo Uji Sidang -->
                <div class="mt-16 bg-slate-800/90 border border-slate-700 rounded-2xl p-6 sm:p-8 max-w-4xl mx-auto shadow-xl">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                        <h2 class="text-lg font-bold text-white">Akun Pengujian Demo (Penilaian UAS)</h2>
                    </div>
                    <p class="text-sm text-slate-400 mb-6">
                        Gunakan akun demo berikut untuk mencoba ketiga hak akses (Role-Based Access Control) yang berbeda di PlayRent:
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-slate-900/80 p-4 rounded-xl border border-slate-700">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-900/60 text-purple-300 border border-purple-700/50">ADMINISTRATOR</span>
                            <p class="text-xs text-slate-400 mt-2">Email:</p>
                            <p class="text-sm font-mono text-white font-semibold">admin@playrent.test</p>
                            <p class="text-xs text-slate-400 mt-2">Kata Sandi:</p>
                            <p class="text-sm font-mono text-indigo-400 font-semibold">password</p>
                        </div>

                        <div class="bg-slate-900/80 p-4 rounded-xl border border-slate-700">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-900/60 text-blue-300 border border-blue-700/50">KASIR MEJA</span>
                            <p class="text-xs text-slate-400 mt-2">Email:</p>
                            <p class="text-sm font-mono text-white font-semibold">kasir@playrent.test</p>
                            <p class="text-xs text-slate-400 mt-2">Kata Sandi:</p>
                            <p class="text-sm font-mono text-indigo-400 font-semibold">password</p>
                        </div>

                        <div class="bg-slate-900/80 p-4 rounded-xl border border-slate-700">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-900/60 text-emerald-300 border border-emerald-700/50">PELANGGAN</span>
                            <p class="text-xs text-slate-400 mt-2">Email:</p>
                            <p class="text-sm font-mono text-white font-semibold">pelanggan@playrent.test</p>
                            <p class="text-xs text-slate-400 mt-2">Kata Sandi:</p>
                            <p class="text-sm font-mono text-indigo-400 font-semibold">password</p>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                            Masuk ke Halaman Login Sekarang
                            <svg class="w-4 h-4 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-900 py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            &copy; 2026 <strong>PlayRent</strong> &mdash; Sistem Informasi Rental PlayStation. Seluruh hak cipta dilindungi.
        </div>
    </footer>
</body>
</html>
