<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Katalog Unit Konsol PlayStation
                </h2>
                <p class="text-sm text-espresso-700 mt-1">
                    Pantau ketersediaan stasiun bermain PS5, PS4, dan PS3 secara langsung (real-time).
                </p>
            </div>
            @auth
                @role('pelanggan')
                    <div>
                        <a href="{{ route('customer.bookings.create') }}" class="pr-btn-primary text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                            </svg>
                            Booking Konsol Sekarang
                        </a>
                    </div>
                @endrole
            @else
                <div>
                    <a href="{{ route('login') }}" class="pr-btn-primary text-sm">
                        Masuk untuk Booking
                    </a>
                </div>
            @endauth
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Widget Status Ketersediaan Unit -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pr-enter">
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-espresso-500 font-bold uppercase tracking-wider">Total Konsol</span>
                <p class="font-display text-2xl font-extrabold text-espresso-900 mt-1">{{ $stats['total'] }} Unit</p>
            </div>
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-sage-700 font-bold uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-sage-600"></span> Tersedia
                </span>
                <p class="font-display text-2xl font-extrabold text-sage-700 mt-1">{{ $stats['available'] }}</p>
            </div>
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-coral-600 font-bold uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-coral-500 animate-pulse"></span> Sedang Main
                </span>
                <p class="font-display text-2xl font-extrabold text-coral-600 mt-1">{{ $stats['in_use'] }}</p>
            </div>
            <div class="pr-card-tactile p-4">
                <span class="text-xs text-honey-700 font-bold uppercase tracking-wider">Dipesan</span>
                <p class="font-display text-2xl font-extrabold text-honey-700 mt-1">{{ $stats['booked'] }}</p>
            </div>
        </div>

        <!-- Filter & Navigasi Cepat -->
        <div class="pr-panel p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 pr-enter pr-enter-1">
            <div class="flex items-center gap-2 overflow-x-auto">
                <a href="{{ route('catalog.units') }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ !request('type') ? 'bg-coral-500 text-white shadow-warm-sm' : 'bg-[#FFF6EA] text-espresso-700 hover:bg-[#F7E8D4]' }}">
                    Semua Konsol
                </a>
                <a href="{{ route('catalog.units', ['type' => 'PS5']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ request('type') === 'PS5' ? 'bg-coral-500 text-white shadow-warm-sm' : 'bg-[#FFF6EA] text-espresso-700 hover:bg-[#F7E8D4]' }}">
                    PlayStation 5
                </a>
                <a href="{{ route('catalog.units', ['type' => 'PS4']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ request('type') === 'PS4' ? 'bg-coral-500 text-white shadow-warm-sm' : 'bg-[#FFF6EA] text-espresso-700 hover:bg-[#F7E8D4]' }}">
                    PlayStation 4
                </a>
                <a href="{{ route('catalog.units', ['type' => 'PS3']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ request('type') === 'PS3' ? 'bg-coral-500 text-white shadow-warm-sm' : 'bg-[#FFF6EA] text-espresso-700 hover:bg-[#F7E8D4]' }}">
                    PlayStation 3
                </a>
            </div>

            <div>
                <a href="{{ route('catalog.packages') }}" class="text-xs font-bold text-coral-600 hover:text-coral-700 transition flex items-center gap-1">
                    Lihat Skema Tarif Paket Sewa &rarr;
                </a>
            </div>
        </div>

        <!-- Grid Kartu Unit Konsol -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pr-enter pr-enter-2">
            @forelse ($units as $unit)
                <div class="pr-card-tactile pr-card-hover overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-5 border-b border-[#EFE2D0] flex items-start justify-between">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase tracking-wider
                                    @if($unit->type === 'PS5') bg-coral-100 text-coral-700
                                    @elseif($unit->type === 'PS4') bg-honey-100 text-honey-700
                                    @else bg-[#EFE2D0] text-espresso-700 @endif">
                                    {{ $unit->type }}
                                </span>
                                <h3 class="font-display font-bold text-lg text-espresso-900 mt-2">{{ $unit->name }}</h3>
                                <p class="text-xs text-espresso-500 font-mono">Kode Stasiun: {{ $unit->code }}</p>
                            </div>

                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border
                                @if($unit->status === 'available') bg-sage-50 text-sage-700 border-sage-100
                                @elseif($unit->status === 'in_use') bg-coral-50 text-coral-700 border-coral-200
                                @elseif($unit->status === 'booked') bg-honey-50 text-honey-700 border-honey-100
                                @else bg-[#FCECEC] text-[#9E241B] border-[#F5CACA] @endif">
                                @if($unit->status === 'available')
                                    <span class="w-1.5 h-1.5 rounded-full bg-sage-600 me-1.5"></span>
                                @elseif($unit->status === 'in_use')
                                    <span class="w-1.5 h-1.5 rounded-full bg-coral-500 me-1.5 animate-ping"></span>
                                @endif
                                {{ $unit->status_label }}
                            </span>
                        </div>

                        <div class="px-5 py-4 bg-[#FFF8EE]/80 flex items-center justify-center">
                            @if($unit->photo_url)
                                <div class="w-full aspect-[4/3] max-h-44 flex items-center justify-center overflow-hidden rounded-xl bg-white/70 border border-[#EFE2D0] p-2">
                                    <img src="{{ $unit->photo_url }}" alt="{{ $unit->name }} ({{ $unit->type }})" loading="lazy" width="400" height="300" class="w-full h-full object-contain">
                                </div>
                            @else
                                <div class="aspect-[4/3] max-h-44 w-full flex flex-col items-center justify-center text-[#D5BC9D]">
                                    <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M7 6a4 4 0 0 0-4 4v4a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4v-4a4 4 0 0 0-4-4H7zm3 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm6.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zM8.5 14.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm7 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                                    </svg>
                                    <span class="text-xs text-espresso-500 mt-1 font-medium">{{ $unit->type }} Gaming Station</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 text-xs text-espresso-700 leading-relaxed border-t border-[#EFE2D0]">
                            {{ $unit->description ?: 'Stasiun bermain konsol PlayStation resmi dilengkapi 2 controller nirkabel original dan TV LED resolusi tinggi.' }}
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        @if($unit->status !== 'maintenance')
                            <a href="{{ route('customer.bookings.create', ['unit_id' => $unit->id]) }}" class="pr-btn-primary w-full text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Booking Unit Ini
                            </a>
                        @else
                            <button disabled class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-[#F2E6D7] text-espresso-500 font-semibold text-xs rounded-xl cursor-not-allowed">
                                Dalam Masa Perawatan
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 pr-panel p-12 text-center flex flex-col items-center gap-3">
                    <x-mascot mood="search" size="md" />
                    <p class="text-espresso-700 text-sm font-medium">Tidak ditemukan unit konsol yang sesuai dengan filter.</p>
                </div>
            @endforelse
        </div>

        @if($units->hasPages())
            <div class="p-4 pr-panel">
                {{ $units->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
