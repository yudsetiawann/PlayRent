<x-app-layout>
    <x-slot name="header">
        <x-page-header
            eyebrow="Katalog Real-Time"
            title="Katalog Unit Konsol PlayStation"
            description="Pantau ketersediaan stasiun bermain PS5, PS4, dan PS3 secara langsung."
            class="mb-0"
        >
            <x-slot name="actions">
                @auth
                    @role('pelanggan')
                        <x-button variant="primary" :href="route('customer.bookings.create')">
                            <x-icon name="plus" class="w-4 h-4" />
                            Booking Konsol Sekarang
                        </x-button>
                    @endrole
                @else
                    <x-button variant="primary" :href="route('login')">
                        Masuk untuk Booking
                    </x-button>
                @endauth
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="space-y-6" x-data="{ onlyAvailable: false }">
        <!-- Ringkasan Ketersediaan -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-stat-card label="Total Konsol" :value="$stats['total'] . ' Unit'" icon="gamepad" tone="neutral" />
            <x-stat-card label="Tersedia" :value="$stats['available']" icon="check-circle" tone="success" />
            <x-stat-card label="Sedang Main" :value="$stats['in_use']" icon="play" tone="warning" />
            <x-stat-card label="Booked" :value="$stats['booked']" icon="calendar" tone="accent" />
        </div>

        <!-- Filter Bar -->
        <div class="bg-surface border border-line rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <x-chip :href="route('catalog.units')" :active="!request('type')">Semua Konsol</x-chip>
                <x-chip :href="route('catalog.units', ['type' => 'PS5'])" :active="request('type') === 'PS5'">PlayStation 5</x-chip>
                <x-chip :href="route('catalog.units', ['type' => 'PS4'])" :active="request('type') === 'PS4'">PlayStation 4</x-chip>
                <x-chip :href="route('catalog.units', ['type' => 'PS3'])" :active="request('type') === 'PS3'">PlayStation 3</x-chip>
                <button type="button" @click="onlyAvailable = !onlyAvailable"
                    :class="onlyAvailable ? 'bg-accent text-accent-contrast border-accent' : 'bg-surface-2 text-ink border-line hover:border-accent/60'"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold border transition-all min-h-[36px]">
                    <x-icon name="check-circle" class="w-3.5 h-3.5" />
                    Hanya Tersedia
                </button>
            </div>

            <a href="{{ route('catalog.packages') }}" class="text-xs font-semibold text-accent hover:underline shrink-0">
                Lihat Skema Tarif Paket Sewa &rarr;
            </a>
        </div>

        <!-- Grid Kartu Unit (1-level cards) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($units as $unit)
                <x-card
                    variant="glow"
                    padding="none"
                    class="overflow-hidden flex flex-col justify-between"
                    x-show="!onlyAvailable || '{{ $unit->status }}' === 'available'"
                >
                    <div>
                        <!-- Header -->
                        <div class="p-5 border-b border-line flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-accent/20 text-purple-200 border border-accent/40">
                                    {{ $unit->type }}
                                </span>
                                <h3 class="type-h3 text-ink mt-2 truncate">{{ $unit->name }}</h3>
                                <p class="text-xs text-muted font-mono">Kode Stasiun: {{ $unit->code }}</p>
                            </div>
                            <x-badge :status="$unit->status" size="sm" />
                        </div>

                        <!-- Visual -->
                        <div class="px-5 py-4 bg-surface-2/60 flex items-center justify-center">
                            @if ($unit->photo_url)
                                <img src="{{ $unit->photo_url }}" alt="{{ $unit->name }} ({{ $unit->type }})" loading="lazy" width="400" height="300" class="w-full aspect-[4/3] max-h-44 object-contain rounded-md">
                            @else
                                <div class="aspect-[4/3] max-h-44 w-full flex flex-col items-center justify-center text-muted">
                                    <x-icon name="gamepad" class="w-14 h-14 opacity-60" />
                                    <span class="text-xs text-muted mt-2 font-medium">{{ $unit->type }} Gaming Station</span>
                                </div>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="px-5 py-4 text-xs text-muted leading-relaxed border-t border-line">
                            {{ $unit->description ?: 'Stasiun bermain konsol resmi dilengkapi 2 controller nirkabel dan TV LED resolusi tinggi.' }}
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        @if ($unit->status !== 'maintenance')
                            <x-button variant="primary" class="w-full" size="sm" :href="route('customer.bookings.create', ['unit_id' => $unit->id])">
                                <x-icon name="calendar" class="w-4 h-4" />
                                Booking Unit Ini
                            </x-button>
                        @else
                            <x-button variant="secondary" class="w-full" size="sm" :disabled="true">
                                Dalam Masa Perawatan
                            </x-button>
                        @endif
                    </div>
                </x-card>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="Belum ada unit konsol tersedia" description="Tidak ada unit yang cocok dengan filter saat ini.">
                        <x-button variant="secondary" size="sm" :href="route('catalog.units')">Reset Filter</x-button>
                    </x-empty-state>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
