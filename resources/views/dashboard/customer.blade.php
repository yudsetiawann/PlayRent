<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Pelanggan Setia
                    </span>
                    <span class="text-xs font-mono font-semibold text-slate-500">
                        ID: {{ $customer->code }}
                    </span>
                </div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight mt-1">
                    Halo, {{ Auth::user()->name }}!
                </h2>
                <p class="text-sm text-slate-500">
                    Selamat datang di portal rental PlayStation PlayRent. Pantau sesi bermain aktif dan booking konsol favorit Anda.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('customer.bookings.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Booking Rental Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Banner Sesi Aktif Bermain / Booking Menunggu Waktu Main (Jika Ada) -->
        @if($myActiveRentals->isNotEmpty())
            <div class="space-y-3">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Sesi Rental Aktif Anda</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($myActiveRentals as $activeRental)
                        <div class="p-5 rounded-2xl border shadow-xs {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'bg-indigo-900 text-white border-indigo-800' : 'bg-amber-50 text-slate-800 border-amber-200' }}">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 text-xs font-extrabold rounded-full {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'bg-indigo-700 text-indigo-100' : 'bg-amber-200 text-amber-900' }}">
                                    {{ $activeRental->status_label }}
                                </span>
                                <span class="text-xs font-mono font-bold opacity-80">{{ $activeRental->rental_code }}</span>
                            </div>

                            <div class="mt-3">
                                <h4 class="text-lg font-bold {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'text-white' : 'text-slate-900' }}">
                                    {{ $activeRental->unit->name }} ({{ $activeRental->unit->type }})
                                </h4>
                                <p class="text-xs mt-0.5 {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'text-indigo-200' : 'text-slate-600' }}">
                                    Paket: <strong class="font-semibold">{{ $activeRental->package->name }}</strong> &bull; Durasi: {{ $activeRental->package->duration_hours }} Jam
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-t {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'border-indigo-800' : 'border-amber-200' }} flex items-center justify-between">
                                <div class="text-xs">
                                    <span class="block opacity-75">Jadwal Selesai:</span>
                                    <strong class="font-bold">{{ $activeRental->planned_end_time->translatedFormat('H:i') }} WIB</strong>
                                </div>
                                <a href="{{ route('customer.bookings.show', $activeRental) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $activeRental->status === \App\Models\Rental::STATUS_IN_PROGRESS ? 'bg-white text-indigo-900 hover:bg-indigo-50' : 'bg-amber-600 text-white hover:bg-amber-700' }}">
                                    Lihat Rincian &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- 4 Kartu Statistik Bermain Pelanggan -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Pesanan</span>
                <p class="text-2xl font-black text-slate-800 mt-1">{{ $totalBookings }} Kali</p>
                <span class="text-2xs text-slate-400 mt-1 block">Seluruh riwayat rental</span>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-emerald-600 font-medium">Selesai Dimainkan</span>
                <p class="text-2xl font-black text-emerald-700 mt-1">{{ $completedBookings }} Sesi</p>
                <span class="text-2xs text-slate-400 mt-1 block">Tanpa kendala</span>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-indigo-600 font-medium">Estimasi Waktu Main</span>
                <p class="text-2xl font-black text-indigo-700 mt-1">{{ $totalHoursPlayed }} Jam</p>
                <span class="text-2xs text-slate-400 mt-1 block">Total jam pemakaian</span>
            </div>
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                <span class="text-xs text-slate-500 font-medium">Total Pengeluaran</span>
                <p class="text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                <span class="text-2xs text-slate-400 mt-1 block">Status lunas</span>
            </div>
        </div>

        <!-- Dua Kolom: 3 Riwayat Rental Terakhir & Rekomendasi Paket Hemat -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 3 Riwayat Rental Terakhir -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Riwayat Rental Terakhir</h3>
                        <p class="text-xs text-slate-500 mt-0.5">3 aktivitas penyewaan PlayStation Anda sebelumnya.</p>
                    </div>
                    <a href="{{ route('customer.bookings.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Semua Riwayat &rarr;
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentBookings as $rental)
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-xs text-indigo-600">{{ $rental->rental_code }}</span>
                                    <span class="px-2 py-0.5 rounded text-2xs font-semibold border {{ $rental->status_badge_class }}">
                                        {{ $rental->status_label }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-800 font-semibold mt-1">
                                    {{ $rental->unit->name }} &bull; <span class="font-normal text-slate-500">{{ $rental->package->name }}</span>
                                </p>
                                <span class="text-2xs text-slate-400">{{ $rental->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-xs text-slate-900 block">{{ $rental->formatted_total_amount }}</span>
                                <a href="{{ route('customer.bookings.show', $rental) }}" class="text-2xs font-bold text-indigo-600 hover:underline">
                                    Rincian →
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">
                            Anda belum pernah melakukan sewa. Ayo buat booking rental konsol pertama Anda!
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Rekomendasi Paket Hemat Terpopuler -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-base text-slate-900">Rekomendasi Paket Hemat</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Skema durasi dan tarif bermain paling favorit.</p>
                    </div>
                    <a href="{{ route('catalog.packages') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                        Katalog Tarif &rarr;
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($recommendedPackages as $pkg)
                        <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                            <div>
                                <span class="px-2 py-0.5 text-2xs font-bold rounded {{ $pkg->console_type_badge_class }}">
                                    {{ $pkg->console_type_label }}
                                </span>
                                <h4 class="font-bold text-sm text-slate-900 mt-1">{{ $pkg->name }}</h4>
                                <p class="text-xs text-slate-500">Durasi: {{ $pkg->duration_hours }} Jam &bull; Denda: Rp {{ number_format($pkg->overdue_penalty_per_hour, 0, ',', '.') }}/jam</p>
                            </div>
                            <div class="text-right">
                                <span class="font-black text-sm text-slate-900 block">{{ $pkg->formatted_price }}</span>
                                <a href="{{ route('customer.bookings.create', ['package_id' => $pkg->id]) }}" class="mt-1 inline-flex items-center px-2.5 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-2xs rounded transition">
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
