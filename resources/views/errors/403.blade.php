<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | PlayRent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-8 text-center">
        <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold text-slate-900 mb-2">403</h1>
        <h2 class="text-xl font-bold text-slate-800 mb-3">Akses Ditolak (Forbidden)</h2>
        <p class="text-sm text-slate-600 mb-6 leading-relaxed">
            {{ $exception->getMessage() ?: 'Maaf, Anda tidak memiliki izin atau hak akses (permission) yang memadai untuk membuka halaman atau menjalankan tindakan ini.' }}
        </p>
        <div class="space-y-2">
            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center w-full px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow-sm transition">
                Kembali ke Dashboard
            </a>
            <a href="{{ url()->previous() }}" class="inline-flex items-center justify-center w-full px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm rounded-lg transition">
                Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>
</body>
</html>
