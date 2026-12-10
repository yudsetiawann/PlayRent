<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Sewa Konsol Baru (Kasir Walk-in)</span>
    </x-slot>

    <div class="space-y-6" x-data="{
        startImmediately: '{{ old('start_immediately', '1') }}',
        packages: {{ Js::from($packages) }},
        selectedUnitId: '{{ old('unit_id', $selectedUnitId ?? '') }}',
        selectedPackageId: '{{ old('package_id', $selectedPackageId ?? '') }}',
        discount: {{ old('discount', 0) }},
        get currentPackage() {
            return this.packages.find(p => p.id == this.selectedPackageId) || null;
        },
        get packagePrice() {
            return this.currentPackage ? parseFloat(this.currentPackage.price) : 0;
        },
        get total() {
            let disc = parseFloat(this.discount) || 0;
            return Math.max(0, this.packagePrice - disc);
        },
        formatRupiah(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        }
    }">
        <x-page-header
            eyebrow="Transaksi Walk-in"
            title="Sewa Konsol Baru (Kasir Walk-in)"
            description="Daftarkan sesi bermain rental PlayStation untuk pelanggan di outlet kasir."
        >
            <x-slot name="actions">
                <x-button variant="secondary" size="sm" :href="route('rentals.index')">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali
                </x-button>
            </x-slot>
        </x-page-header>

        <form method="POST" action="{{ route('rentals.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf

            <div class="lg:col-span-8 space-y-6">
                <!-- Pelanggan -->
                <x-card>
                    <div class="flex items-center justify-between mb-2">
                        <x-label for="customer_id" value="Pilih Pelanggan" :required="true" class="mb-0" />
                        <a href="{{ route('customers.create') }}" class="text-xs font-bold text-primary hover:underline">
                            + Pelanggan Baru Walk-in
                        </a>
                    </div>
                    <x-select id="customer_id" name="customer_id" required>
                        <option value="">-- Pilih Pelanggan Terdaftar --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $selectedCustomerId ?? '') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->code }}) — {{ $customer->phone }}
                            </option>
                        @endforeach
                    </x-select>
                    <x-input-error :messages="$errors->get('customer_id')" />
                </x-card>

                <!-- Unit Konsol via Choice Cards -->
                <x-card>
                    <x-label value="Pilih Unit Konsol PlayStation" :required="true" />
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2">
                        @foreach ($units as $unit)
                            <x-choice-card
                                name="unit_id"
                                :value="$unit->id"
                                :checked="old('unit_id', $selectedUnitId ?? '') == $unit->id"
                                x-model="selectedUnitId"
                            >
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-[11px] font-bold uppercase text-accent">{{ $unit->type }}</span>
                                    <x-badge :status="$unit->status" size="sm" />
                                </div>
                                <p class="font-display font-bold text-sm text-ink">{{ $unit->name }}</p>
                                <p class="text-xs text-muted font-mono">{{ $unit->code }}</p>
                            </x-choice-card>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('unit_id')" />
                </x-card>

                <!-- Paket Tarif via Choice Cards -->
                <x-card>
                    <x-label value="Pilih Paket Tarif Sewa" :required="true" />
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2">
                        @foreach ($packages as $pkg)
                            <x-choice-card
                                name="package_id"
                                :value="$pkg->id"
                                :checked="old('package_id', $selectedPackageId ?? '') == $pkg->id"
                                x-model="selectedPackageId"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase text-accent">{{ $pkg->console_type_label }}</span>
                                    <span class="text-xs text-muted font-semibold">{{ $pkg->duration_hours }} Jam</span>
                                </div>
                                <p class="font-display font-bold text-sm text-ink mt-1">{{ $pkg->name }}</p>
                                <p class="font-display font-bold text-base text-primary mt-0.5">{{ $pkg->formatted_price }}</p>
                            </x-choice-card>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('package_id')" />
                </x-card>

                <!-- Waktu Mulai & Diskon -->
                <x-card class="space-y-5">
                    <div>
                        <x-label value="Opsi Waktu Mulai Bermain" :required="true" />
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2">
                            <label class="flex items-start gap-3 p-3.5 rounded-md border cursor-pointer transition"
                                :class="startImmediately === '1' ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-line bg-surface-2'">
                                <input type="radio" name="start_immediately" value="1" x-model="startImmediately" class="mt-0.5 text-primary focus:ring-accent">
                                <div>
                                    <span class="block text-sm font-semibold text-ink">Mulai Sekarang (Langsung Main)</span>
                                    <span class="block text-xs text-muted">Sesi langsung berjalan &amp; status unit menjadi Dipakai.</span>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 p-3.5 rounded-md border cursor-pointer transition"
                                :class="startImmediately === '0' ? 'border-primary bg-primary/5 ring-1 ring-primary' : 'border-line bg-surface-2'">
                                <input type="radio" name="start_immediately" value="0" x-model="startImmediately" class="mt-0.5 text-primary focus:ring-accent">
                                <div>
                                    <span class="block text-sm font-semibold text-ink">Jadwalkan Jam Tertentu (Booking)</span>
                                    <span class="block text-xs text-muted">Tentukan jam mulai sewa untuk waktu mendatang.</span>
                                </div>
                            </label>
                        </div>

                        <div class="mt-4" x-show="startImmediately === '0'" x-cloak>
                            <x-label for="start_time" value="Tentukan Waktu Mulai Sewa" :required="true" />
                            <x-input id="start_time" name="start_time" type="datetime-local" :value="old('start_time', now()->addMinutes(15)->format('Y-m-d\TH:i'))" class="sm:w-80" />
                            <x-input-error :messages="$errors->get('start_time')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-line">
                        <div>
                            <x-label for="discount" value="Potongan Harga / Diskon (Rp)" />
                            <x-input id="discount" name="discount" type="number" min="0" x-model="discount" :value="old('discount', 0)" />
                            <x-input-error :messages="$errors->get('discount')" />
                        </div>
                        <div>
                            <x-label for="notes" value="Catatan Transaksi (Opsional)" />
                            <x-textarea id="notes" name="notes" rows="2" placeholder="Keterangan tambahan...">{{ old('notes') }}</x-textarea>
                            <x-input-error :messages="$errors->get('notes')" />
                        </div>
                    </div>
                </x-card>
            </div>

            <!-- Sticky Summary -->
            <div class="lg:col-span-4 lg:sticky lg:top-24">
                <x-card variant="raised" class="space-y-4">
                    <h3 class="type-h3 text-ink pb-3 border-b border-line">Ringkasan Biaya Sewa</h3>
                    <div>
                        <p class="text-xs text-muted uppercase tracking-wider font-bold">Estimasi Total</p>
                        <p class="font-display text-3xl font-bold text-primary mt-1" x-text="formatRupiah(total)">Rp 0</p>
                        <p class="text-xs text-muted mt-1" x-show="currentPackage">
                            Paket: <strong class="text-ink" x-text="currentPackage ? currentPackage.name : '-'"></strong> (<span x-text="currentPackage ? currentPackage.duration_hours : 0"></span> Jam)
                        </p>
                    </div>
                    <div class="space-y-2 pt-2">
                        <x-button type="submit" variant="primary" size="lg" class="w-full">
                            Konfirmasi &amp; Buka Sesi Rental
                        </x-button>
                        <x-button variant="ghost" size="sm" class="w-full" :href="route('rentals.index')">
                            Batal
                        </x-button>
                    </div>
                </x-card>
            </div>
        </form>
    </div>
</x-app-layout>
