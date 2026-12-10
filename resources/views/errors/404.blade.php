<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="theme-dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan | PlayRent</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="theme-dark arcade-bg font-sans text-ink min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-surface border border-line rounded-xl shadow-elevated p-8 text-center pr-enter">
        <div class="mx-auto w-12 h-12 rounded-md bg-status-in-use-bg text-status-in-use-fg border border-status-in-use-border flex items-center justify-center mb-4">
            <x-icon name="search" class="w-6 h-6" />
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-status-in-use-bg text-status-in-use-fg border border-status-in-use-border">ERROR 404</span>
        <h1 class="type-h1 text-ink mt-4 mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-sm text-muted mb-6 leading-relaxed">
            Halaman atau data transaksi rental yang Anda tuju tidak ditemukan atau telah dipindahkan.
        </p>
        <div class="space-y-2.5">
            <x-button variant="primary" class="w-full" :href="url('/')">Kembali ke Beranda</x-button>
            <x-button variant="secondary" class="w-full" :href="url()->previous()">Kembali ke Halaman Sebelumnya</x-button>
        </div>
    </div>
</body>
</html>
