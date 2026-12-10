<x-app-layout>
    <x-slot name="header">
        <x-page-header
            eyebrow="Transparan &amp; Hemat"
            title="Skema Paket &amp; Tarif Rental PlayStation"
            description="Pilihan durasi bermain fleksibel dengan harga terjangkau dan ketentuan denda yang jelas."
            class="mb-0"
        >
            <x-slot name="actions">
                <x-button variant="secondary" size="sm" :href="route('catalog.units')">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Lihat Ketersediaan Unit Konsol
                </x-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($packages as $pkg)
            <x-card variant="glow" class="flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-accent/20 text-purple-200 border border-accent/40">
                            {{ $pkg->console_type_label }}
                        </span>
                        <span class="text-xs font-semibold text-muted">
                            {{ $pkg->duration_hours }} Jam Sesi
                        </span>
                    </div>

                    <h3 class="type-h2 text-ink mt-4">{{ $pkg->name }}</h3>
                    <p class="text-xs text-muted mt-1.5 leading-relaxed">
                        {{ $pkg->description ?: 'Paket bermain dengan akses penuh ke seluruh koleksi game terpasang.' }}
                    </p>

                    <div class="mt-6 pt-5 border-t border-line">
                        <p class="text-[11px] text-muted uppercase tracking-wider font-bold">Tarif Pokok Paket</p>
                        <p class="font-display text-3xl font-bold text-primary mt-1">{{ $pkg->formatted_price }}</p>
                        <p class="text-xs text-muted mt-1">Setara {{ $pkg->formatted_hourly_rate }} / jam</p>
                    </div>

                    <div class="mt-4 pt-4 border-t border-line/70 text-xs text-muted space-y-1.5">
                        <div class="flex justify-between">
                            <span>Ketentuan Denda Telat</span>
                            <span class="font-semibold text-ink">{{ $pkg->formatted_penalty }} / jam</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Toleransi Bebas Denda</span>
                            <span class="font-semibold text-emerald-400">10 Menit Pertama</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <x-button variant="primary" class="w-full" size="sm" :href="route('customer.bookings.create', ['package_id' => $pkg->id])">
                        Pilih Paket Ini &amp; Booking
                    </x-button>
                </div>
            </x-card>
        @empty
            <div class="col-span-full">
                <x-empty-state title="Belum ada paket aktif" description="Silakan hubungi kasir atau cek kembali nanti." />
            </div>
        @endforelse
    </div>
</x-app-layout>
