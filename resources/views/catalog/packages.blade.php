<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Skema Paket & Tarif Rental PlayStation
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Pilihan durasi bermain fleksibel dengan harga terjangkau dan ketentuan denda yang transparan.
                </p>
            </div>
            <div>
                <a href="{{ route('catalog.units') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-xs rounded-lg transition">
                    ← Lihat Ketersediaan Unit Konsol
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Grid Kartu Paket Tarif -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($packages as $pkg)
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden flex flex-col justify-between hover:border-indigo-300 hover:shadow-md transition">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded text-xs font-black uppercase
                                @if($pkg->console_type === 'PS5') bg-indigo-100 text-indigo-700
                                @elseif($pkg->console_type === 'PS4') bg-sky-100 text-sky-700
                                @elseif($pkg->console_type === 'PS3') bg-slate-200 text-slate-700
                                @else bg-amber-100 text-amber-800 @endif">
                                {{ $pkg->console_type_label }}
                            </span>
                            <span class="text-xs font-bold text-slate-400">
                                {{ $pkg->duration_hours }} Jam Sesi
                            </span>
                        </div>

                        <h3 class="font-bold text-lg text-slate-900 mt-3">{{ $pkg->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            {{ $pkg->description ?: 'Paket bermain santai dengan akses penuh ke seluruh koleksi game terpasang.' }}
                        </p>

                        <div class="mt-6 pt-5 border-t border-slate-100">
                            <div class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Tarif Pokok Paket</div>
                            <div class="text-3xl font-black text-slate-900 mt-1">
                                {{ $pkg->formatted_price }}
                            </div>
                            <div class="text-xs text-slate-500 mt-1">
                                Setara {{ $pkg->formatted_hourly_rate }} / jam
                            </div>
                        </div>

                        <div class="mt-4 p-3 bg-slate-50 rounded-lg border border-slate-100 text-2xs text-slate-500 space-y-1">
                            <div class="flex justify-between">
                                <span>Ketentuan Denda Telat:</span>
                                <span class="font-bold text-slate-700">{{ $pkg->formatted_penalty }} / jam</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Toleransi Bebas Denda:</span>
                                <span class="font-bold text-emerald-600">10 Menit Pertama</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('customer.bookings.create', ['package_id' => $pkg->id]) }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs rounded-lg shadow-xs transition">
                            Pilih Paket Ini & Booking
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
