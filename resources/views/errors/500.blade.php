<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Terjadi Kesalahan Server | PlayRent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-8 text-center">
        <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-slate-900 mb-2">500</h1>
        <h2 class="text-xl font-bold text-slate-800 mb-3">Terjadi Gangguan Server</h2>
        <p class="text-sm text-slate-600 mb-6 leading-relaxed">
            Terjadi kesalahan teknis pada sistem saat memproses permintaan Anda. Silakan coba beberapa saat lagi atau hubungi staf administrator.
        </p>
        <div class="space-y-2">
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-full px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                Kembali ke Beranda
            </a>
            <a href="{{ url()->previous() }}" class="inline-flex items-center justify-center w-full px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm rounded-lg transition">
                Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>
</body>
</html>
