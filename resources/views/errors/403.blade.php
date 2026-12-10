<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="theme-dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak | PlayRent</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="theme-dark arcade-bg font-sans text-ink min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-surface border border-line rounded-xl shadow-elevated p-8 text-center pr-enter">
        <div class="mx-auto w-12 h-12 rounded-md bg-status-maintenance-bg text-status-maintenance-fg border border-status-maintenance-border flex items-center justify-center mb-4">
            <x-icon name="shield" class="w-6 h-6" />
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-status-maintenance-bg text-status-maintenance-fg border border-status-maintenance-border">ERROR 403</span>
        <h1 class="type-h1 text-ink mt-4 mb-2">Akses Ditolak (Forbidden)</h1>
        <p class="text-sm text-muted mb-6 leading-relaxed">
            {{ $exception->getMessage() ?: 'Maaf, Anda tidak memiliki izin yang memadai untuk membuka halaman atau menjalankan tindakan ini.' }}
        </p>
        <div class="space-y-2.5">
            <x-button variant="primary" class="w-full" :href="url('/dashboard')">Kembali ke Dashboard</x-button>
            <x-button variant="secondary" class="w-full" :href="url()->previous()">Kembali ke Halaman Sebelumnya</x-button>
        </div>
    </div>
</body>
</html>
