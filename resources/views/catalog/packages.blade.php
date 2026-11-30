<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Skema Paket &amp; Tarif Rental PlayStation
                </h2>
                <p class="text-sm text-espresso-700 mt-1">
                    Pilihan durasi bermain fleksibel dengan harga terjangkau dan ketentuan denda yang transparan.
                </p>
            </div>
            <div>
                <a href="{{ route('catalog.units') }}" class="pr-btn-secondary text-xs">
                    &larr; Lihat Ketersediaan Unit Konsol
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pr-enter">
            @foreach ($packages as $pkg)
                <div class="pr-card-tactile pr-card-hover overflow-hidden flex flex-col justify-between">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold uppercase
                                @if($pkg->console_type === 'PS5') bg-coral-100 text-coral-700
                                @elseif($pkg->console_type === 'PS4') bg-honey-100 text-honey-700
                                @elseif($pkg->console_type === 'PS3') bg-[#EFE2D0] text-espresso-700
                                @else bg-sage-100 text-sage-700 @endif">
                                {{ $pkg->console_type_label }}
                            </span>
                            <span class="text-xs font-bold text-espresso-500">
                                {{ $pkg->duration_hours }} Jam Sesi
                            </span>
                        </div>

                        <h3 class="font-display font-bold text-xl text-espresso-900 mt-3">{{ $pkg->name }}</h3>
                        <p class="text-xs text-espresso-700 mt-1 leading-relaxed">
                            {{ $pkg->description ?: 'Paket bermain santai dengan akses penuh ke seluruh koleksi game terpasang.' }}
                        </p>

                        <div class="mt-6 pt-5 border-t border-[#EFE2D0]">
                            <div class="text-[11px] text-espresso-500 uppercase tracking-wider font-bold">Tarif Pokok Paket</div>
                            <div class="font-display text-3xl font-extrabold text-espresso-900 mt-1">
                                {{ $pkg->formatted_price }}
                            </div>
                            <div class="text-xs text-espresso-500 mt-1">
                                Setara {{ $pkg->formatted_hourly_rate }} / jam
                            </div>
                        </div>

                        <div class="mt-4 p-3.5 bg-[#FFF6EA] rounded-2xl border border-[#EAD8C3] text-xs text-espresso-700 space-y-1.5">
                            <div class="flex justify-between">
                                <span>Ketentuan Denda Telat</span>
                                <span class="font-bold text-espresso-900">{{ $pkg->formatted_penalty }} / jam</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Toleransi Bebas Denda</span>
                                <span class="font-bold text-sage-700">10 Menit Pertama</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 pt-0">
                        <a href="{{ route('customer.bookings.create', ['package_id' => $pkg->id]) }}" class="pr-btn-primary w-full text-xs">
                            Pilih Paket Ini &amp; Booking
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
