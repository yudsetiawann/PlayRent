<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('rentals.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Sewa Konsol Baru (Kasir Walk-in)
                </h2>
                <p class="text-sm text-espresso-500 mt-0.5">
                    Daftarkan sesi bermain rental PlayStation untuk pelanggan di outlet kasir.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl" x-data="{
        startImmediately: '{{ old('start_immediately', '1') }}',
        packages: {{ Js::from($packages) }},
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
        <div class="pr-panel p-6 md:p-8">
            <form method="POST" action="{{ route('rentals.store') }}" class="space-y-6">
                @csrf

                <!-- Pemilihan Pelanggan -->
                <div>
                    <div class="flex items-center justify-between">
                        <x-input-label for="customer_id" value="Pilih Pelanggan *" />
                        <a href="{{ route('customers.create') }}" class="text-xs text-coral-600 hover:text-coral-700 font-semibold inline-flex items-center gap-1 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            + Pelanggan Baru Walk-in
                        </a>
                    </div>
                    <select id="customer_id" name="customer_id" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                        <option value="">-- Pilih Pelanggan Terdaftar --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $selectedCustomerId ?? '') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->code }}) — {{ $customer->phone }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('customer_id')" />
                </div>

                <!-- Pemilihan Unit Konsol & Paket Tarif -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="unit_id" value="Pilih Unit Konsol PlayStation *" />
                        <select id="unit_id" name="unit_id" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                            <option value="">-- Pilih Unit Konsol --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id', $selectedUnitId ?? '') == $unit->id ? 'selected' : '' }}>
                                    [{{ $unit->type }}] {{ $unit->name }} ({{ $unit->code }}) — Status: {{ $unit->status_label }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('unit_id')" />
                        <p class="text-xs text-espresso-500 mt-1">Hanya konsol yang tidak dalam perawatan yang dapat dipilih.</p>
                    </div>

                    <div>
                        <x-input-label for="package_id" value="Pilih Paket Tarif Sewa *" />
                        <select id="package_id" name="package_id" x-model="selectedPackageId" class="mt-1 block w-full py-2.5 px-3 border border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" required>
                            <option value="">-- Pilih Skema Paket --</option>
                            @foreach ($packages as $pkg)
                                <option value="{{ $pkg->id }}">
                                    [{{ $pkg->console_type_label }}] {{ $pkg->name }} — {{ $pkg->duration_hours }} Jam ({{ $pkg->formatted_price }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('package_id')" />
                    </div>
                </div>

                <!-- Opsi Waktu Sewa (Mulai Sekarang vs Jadwalkan) -->
                <div class="p-4 bg-[#FFF8EE] rounded-xl border border-[#E8D9C5]">
                    <x-input-label value="Opsi Waktu Mulai Bermain *" class="mb-2" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-center p-3 rounded-lg border cursor-pointer transition"
                            :class="startImmediately === '1' ? 'bg-indigo-50 border-indigo-300 text-indigo-900 font-medium' : 'bg-white border-[#E8D9C5] text-espresso-800 hover:bg-[#FFF6EA]/70'">
                            <input type="radio" name="start_immediately" value="1" x-model="startImmediately" class="text-coral-600 focus:ring-indigo-500">
                            <div class="ms-3">
                                <span class="block text-sm font-semibold">Mulai Sekarang (Langsung Main)</span>
                                <span class="block text-xs text-espresso-500">Sesi langsung berjalan dan status unit menjadi Digunakan.</span>
                            </div>
                        </label>

                        <label class="flex items-center p-3 rounded-lg border cursor-pointer transition"
                            :class="startImmediately === '0' ? 'bg-indigo-50 border-indigo-300 text-indigo-900 font-medium' : 'bg-white border-[#E8D9C5] text-espresso-800 hover:bg-[#FFF6EA]/70'">
                            <input type="radio" name="start_immediately" value="0" x-model="startImmediately" class="text-coral-600 focus:ring-indigo-500">
                            <div class="ms-3">
                                <span class="block text-sm font-semibold">Jadwalkan Jam Tertentu (Booking)</span>
                                <span class="block text-xs text-espresso-500">Tentukan jam mulai sewa untuk waktu mendatang.</span>
                            </div>
                        </label>
                    </div>

                    <!-- Input Jam Mulai (Hanya muncul jika jadwalkan) -->
                    <div class="mt-4 pt-3 border-t border-[#E8D9C5]" x-show="startImmediately === '0'" x-cloak>
                        <x-input-label for="start_time" value="Tentukan Waktu Mulai Sewa *" />
                        <x-text-input id="start_time" name="start_time" type="datetime-local" class="mt-1 block w-full sm:w-80" :value="old('start_time', now()->addMinutes(15)->format('Y-m-d\TH:i'))" />
                        <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
                        <p class="text-xs text-espresso-500 mt-1">Sistem akan memvalidasi jadwal agar tidak bertabrakan dengan sewa lain.</p>
                    </div>
                </div>

                <!-- Diskon & Catatan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="discount" value="Potongan Harga / Diskon (Rp)" />
                        <div class="relative mt-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-espresso-500 font-semibold text-sm">
                                Rp
                            </div>
                            <x-text-input id="discount" name="discount" type="number" min="0" x-model="discount" class="pl-10 block w-full" :value="old('discount', 0)" />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('discount')" />
                        <p class="text-xs text-espresso-500 mt-1">Opsional: masukkan nilai potongan promosi atau voucher kasir.</p>
                    </div>

                    <div>
                        <x-input-label for="notes" value="Catatan Transaksi (Opsional)" />
                        <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" placeholder="Keterangan tambahan, controller tambahan, preferensi game...">{{ old('notes') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                    </div>
                </div>

                <!-- Ringkasan Kalkulasi Biaya Live (Alpine.js) -->
                <div class="p-4 rounded-xl bg-gradient-to-br from-[#2B1B22] to-[#4A282B] text-white flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-espresso-500 uppercase tracking-wider font-semibold">Estimasi Total Biaya Sewa</span>
                        <div class="text-2xl font-black text-indigo-300 mt-0.5" x-text="formatRupiah(total)">Rp 0</div>
                        <div class="text-xs text-espresso-500 mt-1" x-show="currentPackage">
                            Paket: <span class="text-slate-200" x-text="currentPackage ? currentPackage.name : '-'"></span> (<span x-text="currentPackage ? currentPackage.duration_hours : 0"></span> Jam)
                        </div>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                        <a href="{{ route('rentals.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium rounded-lg transition text-center">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-coral-500 hover:bg-coral-600 text-white text-sm font-semibold rounded-lg shadow-sm transition text-center">
                            Konfirmasi & Buka Sesi Rental
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
