<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('customer.bookings.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Booking Rental PlayStation
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    Pesan konsol PlayStation favorit Anda secara mandiri sebelum datang ke rental.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl" x-data="{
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
        formatRupiah(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        }
    }">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 md:p-8">
            <form method="POST" action="{{ route('customer.bookings.store') }}" class="space-y-6">
                @csrf

                <!-- Informasi Pelanggan Aktif -->
                <div class="p-4 bg-indigo-50 border border-indigo-100 rounded-xl flex items-start gap-3">
                    <div class="p-2 bg-indigo-600 text-white rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-indigo-950">Pemesanan Atas Nama Anda</h4>
                        <p class="text-xs text-indigo-700 mt-0.5">
                            Nama: <span class="font-semibold">{{ auth()->user()->name }}</span> &bull;
                            Email: <span class="font-semibold">{{ auth()->user()->email }}</span>
                            @if(auth()->user()->customer)
                                &bull; Kode Pelanggan: <span class="font-mono font-semibold">{{ auth()->user()->customer->code }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Pemilihan Unit Konsol & Paket Tarif -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="unit_id" value="Pilih Unit Konsol PlayStation *" />
                        <select id="unit_id" name="unit_id" x-model="selectedUnitId" class="mt-1 block w-full py-2.5 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="">-- Pilih Unit Konsol --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">
                                    [{{ $unit->type }}] {{ $unit->name }} ({{ $unit->code }}) — {{ $unit->status_label }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('unit_id')" />
                        <p class="text-xs text-slate-400 mt-1">Pilih konsol PlayStation yang ingin Anda gunakan.</p>
                    </div>

                    <div>
                        <x-input-label for="package_id" value="Pilih Paket Durasi Sewa *" />
                        <select id="package_id" name="package_id" x-model="selectedPackageId" class="mt-1 block w-full py-2.5 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="">-- Pilih Paket Sewa --</option>
                            <template x-for="pkg in filteredPackages" :key="pkg.id">
                                <option :value="pkg.id" :selected="pkg.id == selectedPackageId" x-text="`[${pkg.console_type}] ${pkg.name} — ${pkg.duration_hours} Jam (${formatRupiah(pkg.price)})`"></option>
                            </template>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('package_id')" />
                        <p class="text-xs text-slate-400 mt-1">Daftar paket otomatis menyesuaikan tipe konsol terpilih.</p>
                    </div>
                </div>

                <!-- Penjadwalan Waktu Mulai -->
                <div class="p-5 bg-slate-50 rounded-xl border border-slate-200 space-y-4">
                    <div>
                        <x-input-label for="start_time" value="Rencana Waktu Mulai Bermain *" />
                        <input type="datetime-local" id="start_time" name="start_time" x-model="startTime" min="{{ now()->addMinutes(5)->format('Y-m-d\TH:i') }}" class="mt-1 block w-full py-2.5 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
                        <p class="text-xs text-slate-500 mt-1">
                            Sistem akan memverifikasi ketersediaan jadwal konsol secara otomatis untuk mencegah bentrok waktu.
                        </p>
                    </div>

                    <!-- Estimasi Selesai Sesi -->
                    <div class="flex items-center justify-between text-xs text-slate-600 bg-white p-3 rounded-lg border border-slate-200">
                        <span>Estimasi Waktu Selesai Bermain:</span>
                        <span class="font-bold text-slate-800 font-mono" x-text="estimatedEndTime"></span>
                    </div>
                </div>

                <!-- Catatan Tambahan (Opsional) -->
                <div>
                    <x-input-label for="notes" value="Catatan Pesanan (Opsional)" />
                    <textarea id="notes" name="notes" rows="2" placeholder="Contoh: Butuh stik controller 4 buah untuk main bola bareng..." class="mt-1 block w-full py-2 px-3 border border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                </div>

                <!-- Ringkasan Biaya -->
                <div class="p-4 bg-slate-900 text-white rounded-xl flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400">Total Biaya Rental</span>
                        <p class="text-2xl font-bold text-emerald-400 mt-0.5" x-text="formatRupiah(packagePrice)"></p>
                    </div>
                    <div class="text-right text-xs text-slate-300">
                        <p>Pembayaran dilakukan di kasir outlet</p>
                        <p class="text-slate-400">sebelum atau saat sesi sewa dimulai.</p>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end space-x-3 pt-2">
                    <a href="{{ route('customer.bookings.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                        Konfirmasi Booking Konsol
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
