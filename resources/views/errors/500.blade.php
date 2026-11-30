<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Terjadi Kesalahan Server | PlayRent</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:600,700,800|plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-espresso-900 min-h-screen flex items-center justify-center p-4 relative">
    <x-game-backdrop variant="dusk" />
    <div class="max-w-md w-full bg-[#FFFDF9]/95 border border-[#E8D9C5] border-b-[4px] border-b-[#D5BC9D] rounded-[1.75rem] shadow-warm-lg p-8 text-center relative z-10 pr-enter">
        <div class="flex justify-center mb-4">
            <x-mascot mood="chill" size="lg" class="animate-float-gentle" />
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-coral-100 text-coral-700">ERROR 500</span>
        <h1 class="font-display text-2xl font-extrabold text-espresso-900 mt-3 mb-2">Terjadi Gangguan Server</h1>
        <p class="text-sm text-espresso-700 mb-6 leading-relaxed">
            Terjadi kesalahan teknis pada sistem saat memproses permintaan Anda. Silakan coba beberapa saat lagi.
        </p>
        <div class="space-y-2.5">
            <a href="{{ url('/') }}" class="pr-btn-primary w-full">
                Kembali ke Beranda
            </a>
            <a href="{{ url()->previous() }}" class="pr-btn-secondary w-full">
                Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>
</body>
</html>
