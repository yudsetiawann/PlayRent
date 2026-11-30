<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Katalog Unit Konsol PlayStation
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pantau ketersediaan stasiun bermain PlayStation (PS5, PS4, PS3) secara langsung (real-time).
                </p>
            </div>
            @auth
                @role('pelanggan')
                    <div>
                        <a href="{{ route('customer.bookings.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                            <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Booking Konsol Sekarang
                        </a>
                    </div>
                @endrole
            @else
                <div>
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                        Masuk untuk Booking
                    </a>
                </div>
            @endauth
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Widget Status Ketersediaan Unit -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Konsol</span>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }} Unit</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-emerald-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Siap Dimainkan (Tersedia)
                </span>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['available'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-indigo-600 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span> Sedang Bermain
                </span>
                <p class="text-2xl font-bold text-indigo-700 mt-1">{{ $stats['in_use'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-amber-600 font-medium">Dipesan (Booking)</span>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['booked'] }}</p>
            </div>
        </div>

        <!-- Filter & Navigasi Cepat -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                <a href="{{ route('catalog.units') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ !request('type') ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua Konsol
                </a>
                <a href="{{ route('catalog.units', ['type' => 'PS5']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request('type') === 'PS5' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    PlayStation 5
                </a>
                <a href="{{ route('catalog.units', ['type' => 'PS4']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request('type') === 'PS4' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    PlayStation 4
                </a>
                <a href="{{ route('catalog.units', ['type' => 'PS3']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ request('type') === 'PS3' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    PlayStation 3
                </a>
            </div>

            <div>
                <a href="{{ route('catalog.packages') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1">
                    Lihat Skema Tarif Paket Sewa →
                </a>
            </div>
        </div>

        <!-- Grid Kartu Unit Konsol -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($units as $unit)
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <!-- Header Kartu -->
                        <div class="p-5 border-b border-slate-100 flex items-start justify-between">
                            <div>
                                <span class="px-2 py-0.5 rounded text-xs font-black uppercase tracking-wider
                                    @if($unit->type === 'PS5') bg-indigo-100 text-indigo-700
                                    @elseif($unit->type === 'PS4') bg-sky-100 text-sky-700
                                    @else bg-slate-200 text-slate-700 @endif">
                                    {{ $unit->type }}
                                </span>
                                <h3 class="font-bold text-lg text-slate-900 mt-2">{{ $unit->name }}</h3>
                                <p class="text-xs text-slate-400 font-mono">Kode Stasiun: {{ $unit->code }}</p>
                            </div>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border
                                @if($unit->status === 'available') bg-emerald-50 text-emerald-700 border-emerald-200
                                @elseif($unit->status === 'in_use') bg-indigo-50 text-indigo-700 border-indigo-200
                                @elseif($unit->status === 'booked') bg-amber-50 text-amber-700 border-amber-200
                                @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                @if($unit->status === 'available')
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 me-1.5"></span>
                                @elseif($unit->status === 'in_use')
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 me-1.5 animate-ping"></span>
                                @endif
                                {{ $unit->status_label }}
                            </span>
                        </div>

                        <!-- Gambar / Ilustrasi Konsol -->
                        <div class="px-5 py-4 bg-slate-50/50 flex items-center justify-center">
                            @if($unit->photo_url)
                                <img src="{{ $unit->photo_url }}" alt="{{ $unit->name }}" class="h-36 object-contain rounded-lg">
                            @else
                                <div class="h-32 w-full flex flex-col items-center justify-center text-slate-300">
                                    <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M7 6a4 4 0 0 0-4 4v4a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4v-4a4 4 0 0 0-4-4H7zm3 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm6.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zM8.5 14.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm7 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                                    </svg>
                                    <span class="text-xs text-slate-400 mt-1 font-medium">{{ $unit->type }} Gaming Station</span>
                                </div>
                            @endif
                        </div>

                        <!-- Deskripsi -->
                        <div class="p-5 text-xs text-slate-600 leading-relaxed border-t border-slate-100">
                            {{ $unit->description ?: 'Stasiun bermain konsol PlayStation resmi dilengkapi 2 controller nirkabel original dan TV LED resolusi tinggi.' }}
                        </div>
                    </div>

                    <!-- Tombol Aksi Booking -->
                    <div class="p-5 pt-0">
                        @if($unit->status !== 'maintenance')
                            <a href="{{ route('customer.bookings.create', ['unit_id' => $unit->id]) }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-lg shadow-xs transition">
                                <svg class="w-3.5 h-3.5 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Booking Unit Ini
                            </a>
                        @else
                            <button disabled class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-slate-100 text-slate-400 font-semibold text-xs rounded-lg cursor-not-allowed">
                                Dalam Masa Perawatan
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-white p-12 rounded-xl border border-slate-200 text-center">
                    <p class="text-slate-500 text-sm">Tidak ditemukan unit konsol yang sesuai dengan filter.</p>
                </div>
            @endforelse
        </div>

        @if($units->hasPages())
            <div class="p-4 bg-white rounded-xl border border-slate-200">
                {{ $units->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
