<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan | PlayRent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-8 text-center">
        <div class="w-20 h-20 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-slate-900 mb-2">404</h1>
        <h2 class="text-xl font-bold text-slate-800 mb-3">Halaman Tidak Ditemukan</h2>
        <p class="text-sm text-slate-600 mb-6 leading-relaxed">
            Halaman atau data yang Anda cari tidak tersedia, telah dihapus, atau tautan yang dimasukkan keliru.
        </p>
        <div class="space-y-2">
            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center w-full px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                Kembali ke Dashboard
            </a>
            <a href="{{ url('/') }}" class="inline-flex items-center justify-center w-full px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm rounded-lg transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
