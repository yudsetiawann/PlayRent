<x-app-layout>
    <x-slot name="header">
        <x-page-header
            eyebrow="Booking Mandiri"
            title="Booking Rental PlayStation"
            description="Pesan konsol PlayStation favorit Anda secara mandiri sebelum datang ke lounge."
            class="mb-0"
        >
            <x-slot name="actions">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-2 border border-line text-xs text-muted">
                    <x-icon name="user" class="w-3.5 h-3.5 text-primary" />
                    <span>Atas nama <strong class="text-ink">{{ auth()->user()->name }}</strong></span>
                </div>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div x-data="{
        units: {{ Js::from($units) }},
        packages: {{ Js::from($packages) }},
        selectedUnitId: '{{ old('unit_id', $selectedUnitId ?? '') }}',
        selectedPackageId: '{{ old('package_id', $selectedPackageId ?? '') }}',
        startTime: '{{ old('start_time', now()->addMinutes(15)->format('Y-m-d\TH:i')) }}',
        get selectedUnit() {
            return this.units.find(u => u.id == this.selectedUnitId) || null;
        },
        get filteredPackages() {
            if (!this.selectedUnit) return this.packages;
            return this.packages.filter(p => p.console_type === 'ALL' || p.console_type === this.selectedUnit.type);
        },
        get selectedPackage() {
            return this.packages.find(p => p.id == this.selectedPackageId) || null;
        },
        get packagePrice() {
            return this.selectedPackage ? parseFloat(this.selectedPackage.price) : 0;
        },
        get estimatedEndTime() {
            if (!this.startTime || !this.selectedPackage) return '-';
            let dt = new Date(this.startTime);
            if (isNaN(dt.getTime())) return '-';
            dt.setHours(dt.getHours() + parseInt(this.selectedPackage.duration_hours));
            return dt.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) + ', ' +
                   dt.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false }) + ' WIB';
        },
        setPreset(offsetMinutes) {
            const d = new Date(Date.now() + offsetMinutes * 60000);
            const pad = n => String(n).padStart(2, '0');
            this.startTime = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
        },
        setTomorrow() {
            const d = new Date();
            d.setDate(d.getDate() + 1);
            d.setHours(10, 0, 0, 0);
            const pad = n => String(n).padStart(2, '0');
            this.startTime = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
        },
        formatRupiah(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        }
    }" x-effect="if (selectedUnit && selectedPackage && selectedPackage.console_type !== 'ALL' && selectedPackage.console_type !== selectedUnit.type) { selectedPackageId = ''; }">

        <form method="POST" action="{{ route('customer.bookings.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf

            <!-- Kolom Kiri: 4 Langkah Bernomor -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Langkah 1: Pilih Unit -->
                <x-card>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-7 h-7 rounded-full bg-primary text-primary-contrast text-xs font-bold flex items-center justify-center shrink-0">1</span>
                        <div>
                            <h2 class="type-h3 text-ink">Pilih Unit Konsol</h2>
                            <p class="text-xs text-muted">Pilih stasiun PlayStation yang ingin Anda mainkan.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($units as $unit)
                            <x-choice-card
                                name="unit_id"
                                :value="$unit->id"
                                :checked="old('unit_id', $selectedUnitId ?? '') == $unit->id"
                                x-model="selectedUnitId"
                            >
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-accent">{{ $unit->type }}</span>
                                    <x-badge :status="$unit->status" size="sm" />
                                </div>
                                <p class="font-display font-bold text-sm text-ink">{{ $unit->name }}</p>
                                <p class="text-xs text-muted font-mono mt-0.5">{{ $unit->code }}</p>
                            </x-choice-card>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('unit_id')" />
                </x-card>

                <!-- Langkah 2: Pilih Paket -->
                <x-card>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-7 h-7 rounded-full bg-primary text-primary-contrast text-xs font-bold flex items-center justify-center shrink-0">2</span>
                        <div>
                            <h2 class="type-h3 text-ink">Pilih Paket Durasi Sewa</h2>
                            <p class="text-xs text-muted">Paket otomatis menyesuaikan tipe konsol yang dipilih.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="pkg in filteredPackages" :key="pkg.id">
                            <label :for="'pkg_' + pkg.id" class="group relative block cursor-pointer select-none">
                                <input type="radio" name="package_id" :id="'pkg_' + pkg.id" :value="pkg.id" x-model="selectedPackageId" class="peer sr-only">
                                <div class="h-full rounded-md border border-line bg-surface-2 p-4 transition-all duration-150 hover:border-accent/60 peer-focus-visible:ring-2 peer-focus-visible:ring-accent peer-checked:border-primary peer-checked:bg-primary/10 peer-checked:ring-1 peer-checked:ring-primary">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-accent" x-text="pkg.console_type"></span>
                                        <span class="text-xs font-semibold text-muted" x-text="pkg.duration_hours + ' Jam'"></span>
                                    </div>
                                    <p class="font-display font-bold text-sm text-ink mt-1.5" x-text="pkg.name"></p>
                                    <p class="font-display text-lg font-bold text-primary mt-1" x-text="formatRupiah(pkg.price)"></p>
                                </div>
                            </label>
                        </template>
                    </div>
                    <x-input-error :messages="$errors->get('package_id')" />
                </x-card>

                <!-- Langkah 3: Waktu Mulai -->
                <x-card>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-7 h-7 rounded-full bg-primary text-primary-contrast text-xs font-bold flex items-center justify-center shrink-0">3</span>
                        <div>
                            <h2 class="type-h3 text-ink">Tentukan Waktu Mulai</h2>
                            <p class="text-xs text-muted">
                                Jam operasional: {{ config('playrent.open_hour', '09:00') }} &ndash; {{ config('playrent.close_hour', '23:00') }} WIB.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-3">
                        <x-chip @click="setPreset(15)">Sekarang (+15m)</x-chip>
                        <x-chip @click="setPreset(30)">+30 Menit</x-chip>
                        <x-chip @click="setPreset(60)">+1 Jam</x-chip>
                        <x-chip @click="setTomorrow()">Besok (10:00)</x-chip>
                    </div>

                    <input
                        type="datetime-local"
                        id="start_time"
                        name="start_time"
                        x-model="startTime"
                        min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}"
                        required
                        class="w-full bg-surface-2 border border-line text-ink rounded-md px-3.5 py-2.5 text-sm focus:border-accent focus:ring-2 focus:ring-accent/25"
                    >
                    <x-input-error :messages="$errors->get('start_time')" />
                </x-card>

                <!-- Langkah 4: Catatan Opsional -->
                <x-card>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="w-7 h-7 rounded-full bg-surface-2 border border-line text-ink text-xs font-bold flex items-center justify-center shrink-0">4</span>
                        <div>
                            <h2 class="type-h3 text-ink">Catatan Tambahan (Opsional)</h2>
                            <p class="text-xs text-muted">Permintaan khusus seperti jumlah stik atau game tertentu.</p>
                        </div>
                    </div>

                    <x-textarea id="notes" name="notes" rows="2" placeholder="Contoh: Butuh stik controller 4 buah untuk main bola bareng...">{{ old('notes') }}</x-textarea>
                    <x-input-error :messages="$errors->get('notes')" />
                </x-card>
            </div>

            <!-- Kolom Kanan: Sticky Ringkasan Pesanan -->
            <div class="lg:col-span-4 lg:sticky lg:top-24">
                <x-card variant="raised" class="border-accent/30 space-y-5">
                    <div class="pb-4 border-b border-line">
                        <p class="text-xs font-bold uppercase tracking-wider text-accent">Ringkasan Pesanan</p>
                        <h3 class="type-h2 text-ink mt-1">Detail Booking</h3>
                    </div>

                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Unit Konsol</dt>
                            <dd class="font-semibold text-ink text-right" x-text="selectedUnit ? selectedUnit.name : 'Belum dipilih'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Paket</dt>
                            <dd class="font-semibold text-ink text-right" x-text="selectedPackage ? `${selectedPackage.name} (${selectedPackage.duration_hours} Jam)` : 'Belum dipilih'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Mulai</dt>
                            <dd class="font-mono text-xs font-semibold text-ink text-right" x-text="startTime ? startTime.replace('T', ' ') + ' WIB' : '-'"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Estimasi Selesai</dt>
                            <dd class="font-mono text-xs font-semibold text-ink text-right" x-text="estimatedEndTime"></dd>
                        </div>
                    </dl>

                    <div class="pt-4 border-t border-line">
                        <p class="text-xs text-muted uppercase tracking-wider font-bold">Estimasi Total</p>
                        <p class="font-display text-3xl font-bold text-primary mt-1" x-text="formatRupiah(packagePrice)"></p>
                        <p class="text-xs text-muted mt-2 leading-relaxed">
                            Pembayaran dilakukan di kasir outlet. Denda keterlambatan: toleransi 10 menit, dibulatkan per jam.
                        </p>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        <x-button type="submit" variant="primary" class="w-full" size="lg">
                            Konfirmasi Booking Konsol
                        </x-button>
                        <x-button variant="ghost" class="w-full" size="sm" :href="route('customer.bookings.index')">
                            Batal
                        </x-button>
                    </div>
                </x-card>
            </div>
        </form>
    </div>
</x-app-layout>
