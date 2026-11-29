<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Selamat datang kembali di Sistem Informasi Rental PlayStation, <strong>{{ Auth::user()->name }}</strong>.
                </p>
            </div>
            <div class="text-right text-xs text-slate-500">
                <span class="font-medium text-slate-700">Waktu Sistem (Asia/Jakarta):</span><br>
                {{ now()->translatedFormat('l, d F Y - H:i:s') }} WIB
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Kartu Ringkasan Akun -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xl uppercase shrink-0">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ Auth::user()->name }}</h3>
                        <p class="text-sm text-slate-500">{{ Auth::user()->email }} &bull; {{ Auth::user()->phone ?? 'Belum ada nomor HP' }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-xs text-slate-500">Peran Aktif:</span>
                            @foreach(Auth::user()->roles as $role)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold
                                    @if($role->name === 'admin') bg-purple-100 text-purple-800 border border-purple-200
                                    @elseif($role->name === 'kasir') bg-blue-100 text-blue-800 border border-blue-200
                                    @else bg-emerald-100 text-emerald-800 border border-emerald-200 @endif">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                        Kelola Profil
                    </a>
                </div>
            </div>
        </div>

        <!-- Panel Berdasarkan Role -->
        @role('admin')
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-6">
                <h4 class="font-bold text-indigo-950 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Akses Administrator Aktif
                </h4>
                <p class="text-sm text-indigo-900 leading-relaxed">
                    Anda memiliki hak akses penuh ke seluruh data master, manajemen user staf, role & permissions, dan laporan pendapatan keuangan.
                </p>
            </div>
        @endrole

        @role('kasir')
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-6">
                <h4 class="font-bold text-blue-950 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Meja Operasional Kasir
                </h4>
                <p class="text-sm text-blue-900 leading-relaxed">
                    Siap melayani pendaftaran rental walk-in, check-in sewa konsol, perpanjangan jam rental, dan penerimaan pembayaran.
                </p>
            </div>
        @endrole

        @role('pelanggan')
            <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-6">
                <h4 class="font-bold text-emerald-950 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Portal Rental Pelanggan
                </h4>
                <p class="text-sm text-emerald-900 leading-relaxed">
                    Nikmati kemudahan melihat ketersediaan konsol PlayStation secara langsung, pesan booking jadwal sewa, dan pantau riwayat transaksi Anda.
                </p>
            </div>
        @endrole
    </div>
</x-app-layout>
