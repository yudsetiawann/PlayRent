<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-display font-extrabold text-2xl text-espresso-900 leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="text-sm text-espresso-700 mt-1">
                    Selamat datang kembali di PlayRent, <strong>{{ Auth::user()->name }}</strong>.
                </p>
            </div>
            <div class="text-right text-xs text-espresso-500 hidden sm:block">
                <span class="font-semibold text-espresso-700">Waktu Sistem (Asia/Jakarta)</span><br>
                {{ now()->translatedFormat('l, d F Y - H:i:s') }} WIB
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="pr-panel p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl bg-coral-100 text-coral-700 flex items-center justify-center font-display font-extrabold text-xl uppercase shrink-0">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-espresso-900">{{ Auth::user()->name }}</h3>
                        <p class="text-sm text-espresso-500">{{ Auth::user()->email }} &bull; {{ Auth::user()->phone ?? 'Belum ada nomor HP' }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-xs text-espresso-500">Peran Aktif:</span>
                            @foreach(Auth::user()->roles as $role)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                                    @if($role->name === 'admin') bg-berry-100 text-berry-700
                                    @elseif($role->name === 'kasir') bg-honey-100 text-honey-700
                                    @else bg-sage-100 text-sage-700 @endif">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.edit') }}" class="pr-btn-secondary text-xs">
                        Kelola Profil
                    </a>
                </div>
            </div>
        </div>

        @role('admin')
            <div class="bg-berry-50 border border-berry-100 rounded-[1.5rem] p-6">
                <h4 class="font-display font-bold text-berry-700 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Akses Administrator Aktif
                </h4>
                <p class="text-sm text-espresso-700 leading-relaxed">
                    Anda memiliki hak akses penuh ke seluruh data master, manajemen user staf, role &amp; permissions, dan laporan pendapatan keuangan.
                </p>
            </div>
        @endrole

        @role('kasir')
            <div class="bg-honey-50 border border-honey-100 rounded-[1.5rem] p-6">
                <h4 class="font-display font-bold text-honey-700 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Meja Operasional Kasir
                </h4>
                <p class="text-sm text-espresso-700 leading-relaxed">
                    Siap melayani pendaftaran rental walk-in, check-in sewa konsol, perpanjangan jam rental, dan penerimaan pembayaran.
                </p>
            </div>
        @endrole

        @role('pelanggan')
            <div class="bg-sage-50 border border-sage-100 rounded-[1.5rem] p-6">
                <h4 class="font-display font-bold text-sage-700 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Portal Rental Pelanggan
                </h4>
                <p class="text-sm text-espresso-700 leading-relaxed">
                    Nikmati kemudahan melihat ketersediaan konsol PlayStation secara langsung, pesan booking jadwal sewa, dan pantau riwayat transaksi Anda.
                </p>
            </div>
        @endrole
    </div>
</x-app-layout>
