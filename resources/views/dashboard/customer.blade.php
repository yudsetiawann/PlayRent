<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <x-mascot mood="happy" size="sm" class="hidden sm:block shrink-0" />
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-0.5 rounded-full text-xs font-bold bg-sage-100 text-sage-700 border border-sage-100">
                            Pelanggan Setia
                        </span>
                        <span class="text-xs font-mono font-bold text-espresso-500">
                            ID: {{ $customer->code }}
                        </span>
                    </div>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight mt-1">
                        Halo, {{ Auth::user()->name }}!
                    </h2>
                    <p class="text-sm text-espresso-700">
                        Siap lanjut main? Pantau sesi aktif dan booking konsol favoritmu di sini.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('customer.bookings.create') }}" class="pr-btn-primary text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4" />
                    </svg>
                    Booking Rental Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Banner Sesi Aktif Bermain / Booking Menunggu Waktu Main -->
        @if($myActiveRentals->isNotEmpty())
            <div class="space-y-3 pr-enter">
                <h3 class="font-display text-sm font-bold text-espresso-800 uppercase tracking-wider">Sesi Rental Aktif Anda</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($myActiveRentals as $activeRental)
                        <div class="p-5 rounded-[1.5rem] border shadow-warm-md {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'bg-gradient-to-br from-[#2B1B22] to-[#4A282B] text-white border-[#5E3538]' : 'bg-honey-50 text-espresso-900 border-honey-100 border-b-[3px] border-b-[#E8C57B]' }}">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-0.5 text-xs font-extrabold rounded-full {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'bg-coral-500 text-white' : 'bg-honey-100 text-honey-700' }}">
                                    {{ $activeRental->status_label }}
                                </span>
                                <span class="text-xs font-mono font-bold opacity-80">{{ $activeRental->rental_code }}</span>
                            </div>

                            <div class="mt-3">
                                <h4 class="font-display text-xl font-bold {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'text-white' : 'text-espresso-900' }}">
                                    {{ $activeRental->unit->name }} ({{ $activeRental->unit->type }})
                                </h4>
                                <p class="text-xs mt-0.5 {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'text-[#FCD5B5]' : 'text-espresso-700' }}">
                                    Paket: <strong class="font-semibold">{{ $activeRental->package->name }}</strong> &bull; Durasi: {{ $activeRental->package->duration_hours }} Jam
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-t {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'border-white/15' : 'border-honey-100' }} flex items-center justify-between">
                                <div class="text-xs">
                                    <span class="block opacity-75">Jadwal Selesai</span>
                                    <strong class="font-display text-sm font-bold">{{ $activeRental->planned_end_time->translatedFormat('H:i') }} WIB</strong>
                                </div>
                                <a href="{{ route('customer.bookings.show', $activeRental) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'bg-[#FFFDF9] text-espresso-900 hover:bg-[#FFF2E0]' : 'bg-coral-500 text-white hover:bg-coral-600' }}">
                                    Lihat Rincian &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Statistik Bermain Pelanggan (Asymmetric rhythm) -->
        <div class="grid grid-cols-2 lg:grid-cols-12 gap-4 pr-enter pr-enter-1">
            <div class="lg:col-span-3 pr-card-tactile p-5">
                <span class="text-xs text-espresso-500 font-bold uppercase tracking-wider">Total Pesanan</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-espresso-900 mt-1.5">{{ $totalBookings }} <span class="text-sm font-semibold text-espresso-500">Kali</span></p>
                <span class="text-xs text-espresso-500 mt-1 block">Seluruh riwayat rental</span>
            </div>
            <div class="lg:col-span-3 pr-card-tactile p-5">
                <span class="text-xs text-sage-700 font-bold uppercase tracking-wider">Selesai Main</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-sage-700 mt-1.5">{{ $completedBookings }} <span class="text-sm font-semibold text-sage-600">Sesi</span></p>
                <span class="text-xs text-espresso-500 mt-1 block">Tuntas tanpa kendala</span>
            </div>
            <div class="lg:col-span-3 pr-card-tactile p-5">
                <span class="text-xs text-coral-600 font-bold uppercase tracking-wider">Estimasi Waktu Main</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-coral-600 mt-1.5">{{ $totalHoursPlayed }} <span class="text-sm font-semibold text-coral-400">Jam</span></p>
                <span class="text-xs text-espresso-500 mt-1 block">Estimasi total durasi</span>
            </div>
            <div class="col-span-2 lg:col-span-3 bg-[#FFF6EA] p-5 rounded-[1.35rem] border border-[#E4D1B9] border-b-[3px] border-b-[#D5BC9D] shadow-warm-sm">
                <span class="text-xs text-espresso-700 font-bold uppercase tracking-wider">Total Pengeluaran</span>
                <p class="font-display text-2xl font-extrabold text-espresso-900 mt-1.5">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                <span class="text-xs text-espresso-500 mt-1 block">Status pembayaran lunas</span>
            </div>
        </div>

        <!-- Dua Kolom: 3 Riwayat Rental Terakhir & Rekomendasi Paket Hemat -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- 3 Riwayat Rental Terakhir (7 cols) -->
            <div class="lg:col-span-7 pr-panel overflow-hidden pr-enter pr-enter-2">
                <div class="p-5 border-b border-[#EFE2D0] flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-espresso-900">Riwayat Rental Terakhir</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">3 aktivitas penyewaan PlayStation Anda sebelumnya.</p>
                    </div>
                    <a href="{{ route('customer.bookings.index') }}" class="text-xs font-bold text-coral-600 hover:text-coral-700">
                        Semua Riwayat &rarr;
                    </a>
                </div>
                <div class="divide-y divide-[#F2E6D7]">
                    @forelse($recentBookings as $rental)
                        <div class="p-4 flex items-center justify-between hover:bg-[#FFF6EA]/70 transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-coral-600">{{ $rental->rental_code }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </div>
                                <p class="text-xs text-espresso-900 font-bold mt-1">
                                    {{ $rental->unit->name }} &bull; <span class="font-normal text-espresso-700">{{ $rental->package->name }}</span>
                                </p>
                                <span class="text-[11px] text-espresso-500">{{ $rental->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="text-right">
                                <span class="font-display font-extrabold text-sm text-espresso-900 block">{{ $rental->formatted_total_amount }}</span>
                                <a href="{{ route('customer.bookings.show', $rental) }}" class="text-xs font-bold text-coral-600 hover:underline">
                                    Rincian &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center flex flex-col items-center gap-2">
                            <x-mascot mood="chill" size="md" />
                            <p class="text-xs text-espresso-700 font-medium max-w-xs">
                                Belum ada riwayat sewa nih. Yuk pilih konsol favorit dan mulai sesi pertamamu!
                            </p>
                            <a href="{{ route('customer.bookings.create') }}" class="mt-2 pr-btn-primary text-xs py-2">
                                Buat Booking Pertama
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Rekomendasi Paket Hemat Terpopuler (5 cols) -->
            <div class="lg:col-span-5 pr-panel overflow-hidden pr-enter pr-enter-3">
                <div class="p-5 border-b border-[#EFE2D0] flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-espresso-900">Rekomendasi Paket Hemat</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">Durasi dan tarif paling sering dipilih.</p>
                    </div>
                    <a href="{{ route('catalog.packages') }}" class="text-xs font-bold text-coral-600 hover:text-coral-700">
                        Semua Tarif &rarr;
                    </a>
                </div>
                <div class="divide-y divide-[#F2E6D7]">
                    @foreach($recommendedPackages as $pkg)
                        <div class="p-4 flex items-center justify-between hover:bg-[#FFF6EA]/70 transition">
                            <div>
                                <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full {{ $pkg->console_type_badge_class }}">
                                    {{ $pkg->console_type_label }}
                                </span>
                                <h4 class="font-bold text-sm text-espresso-900 mt-1.5">{{ $pkg->name }}</h4>
                                <p class="text-xs text-espresso-500">Durasi: {{ $pkg->duration_hours }} Jam &bull; Denda: Rp {{ number_format($pkg->overdue_penalty_per_hour, 0, ',', '.') }}/jam</p>
                            </div>
                            <div class="text-right">
                                <span class="font-display font-extrabold text-sm text-espresso-900 block">{{ $pkg->formatted_price }}</span>
                                <a href="{{ route('customer.bookings.create', ['package_id' => $pkg->id]) }}" class="mt-1.5 inline-flex items-center px-3 py-1 bg-coral-50 hover:bg-coral-500 text-coral-600 hover:text-white border border-coral-200 font-bold text-xs rounded-xl transition">
                                    Booking &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
