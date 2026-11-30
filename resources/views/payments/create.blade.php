<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('rentals.show', $rental) }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Penerimaan Pembayaran Kasir
                </h2>
                <p class="text-sm text-espresso-500 mt-0.5">
                    Proses pelunasan sewa untuk invoice: <strong class="font-mono text-espresso-800">{{ $rental->rental_code }}</strong>
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl" x-data="{
        paymentMethod: '{{ old('payment_method', 'cash') }}',
        remainingBalance: {{ $rental->remaining_balance }},
        amount: {{ old('amount', $rental->remaining_balance) }},
        cashTendered: {{ old('cash_tendered', $rental->remaining_balance) }},
        get change() {
            if (this.paymentMethod !== 'cash') return 0;
            let tendered = parseFloat(this.cashTendered) || 0;
            let toPay = parseFloat(this.amount) || 0;
            return Math.max(0, tendered - toPay);
        },
        formatRupiah(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        },
        setTendered(val) {
            this.cashTendered = val;
        }
    }">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri: Formulir Pembayaran -->
            <div class="lg:col-span-2">
                <div class="pr-panel p-6 md:p-8">
                    <form method="POST" action="{{ route('payments.store', $rental) }}" class="space-y-6">
                        @csrf

                        <!-- Pilihan Metode Pembayaran -->
                        <div>
                            <x-input-label value="Metode Pembayaran *" class="mb-2" />
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label class="flex flex-col items-center justify-center p-3.5 rounded-xl border cursor-pointer transition text-center"
                                    :class="paymentMethod === 'cash' ? 'bg-indigo-50 border-indigo-400 text-indigo-900 ring-2 ring-indigo-200' : 'bg-[#FFF8EE] border-[#E8D9C5] text-espresso-800 hover:bg-slate-100'">
                                    <input type="radio" name="payment_method" value="cash" x-model="paymentMethod" class="sr-only">
                                    <svg class="w-6 h-6 mb-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <span class="text-xs font-bold">Tunai (Cash)</span>
                                </label>

                                <label class="flex flex-col items-center justify-center p-3.5 rounded-xl border cursor-pointer transition text-center"
                                    :class="paymentMethod === 'transfer' ? 'bg-indigo-50 border-indigo-400 text-indigo-900 ring-2 ring-indigo-200' : 'bg-[#FFF8EE] border-[#E8D9C5] text-espresso-800 hover:bg-slate-100'">
                                    <input type="radio" name="payment_method" value="transfer" x-model="paymentMethod" class="sr-only">
                                    <svg class="w-6 h-6 mb-1 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                    </svg>
                                    <span class="text-xs font-bold">Transfer Bank</span>
                                </label>

                                <label class="flex flex-col items-center justify-center p-3.5 rounded-xl border cursor-pointer transition text-center"
                                    :class="paymentMethod === 'qris' ? 'bg-indigo-50 border-indigo-400 text-indigo-900 ring-2 ring-indigo-200' : 'bg-[#FFF8EE] border-[#E8D9C5] text-espresso-800 hover:bg-slate-100'">
                                    <input type="radio" name="payment_method" value="qris" x-model="paymentMethod" class="sr-only">
                                    <svg class="w-6 h-6 mb-1 text-coral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                    </svg>
                                    <span class="text-xs font-bold">QRIS / E-Wallet</span>
                                </label>
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('payment_method')" />
                        </div>

                        <!-- Nominal Pembayaran yang Disetor -->
                        <div>
                            <x-input-label for="amount" value="Nominal Pembayaran (Rp) *" />
                            <div class="relative mt-1">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-espresso-500 font-semibold text-sm">
                                    Rp
                                </div>
                                <x-text-input id="amount" name="amount" type="number" min="100" x-model="amount" class="pl-10 block w-full text-lg font-bold text-espresso-900" required />
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                            <div class="flex items-center gap-2 mt-2">
                                <button type="button" x-on:click="amount = remainingBalance; cashTendered = remainingBalance;" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-xs text-espresso-800 rounded font-medium transition">
                                    Bayar Pas Sisa Tagihan ({{ $rental->formatted_remaining_balance }})
                                </button>
                            </div>
                        </div>

                        <!-- Bagian Pembayaran Tunai: Uang Diterima & Kembalian -->
                        <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl space-y-4" x-show="paymentMethod === 'cash'" x-cloak>
                            <div>
                                <x-input-label for="cash_tendered" value="Uang Tunai Diterima dari Pelanggan (Rp) *" />
                                <div class="relative mt-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-espresso-500 font-semibold text-sm">
                                        Rp
                                    </div>
                                    <x-text-input id="cash_tendered" name="cash_tendered" type="number" min="0" x-model="cashTendered" class="pl-10 block w-full text-base font-semibold" />
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('cash_tendered')" />

                                <!-- Tombol Cepat Pecahan Uang -->
                                <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                    <button type="button" x-on:click="setTendered(amount)" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-300 text-xs text-emerald-800 rounded font-medium transition">
                                        Uang Pas
                                    </button>
                                    <button type="button" x-on:click="setTendered(50000)" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-300 text-xs text-emerald-800 rounded font-medium transition">
                                        Rp 50.000
                                    </button>
                                    <button type="button" x-on:click="setTendered(100000)" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-300 text-xs text-emerald-800 rounded font-medium transition">
                                        Rp 100.000
                                    </button>
                                    <button type="button" x-on:click="setTendered(200000)" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-300 text-xs text-emerald-800 rounded font-medium transition">
                                        Rp 200.000
                                    </button>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-emerald-200 flex items-center justify-between">
                                <span class="text-sm font-bold text-emerald-900">Uang Kembalian:</span>
                                <span class="text-xl font-black text-emerald-700" x-text="formatRupiah(change)">Rp 0</span>
                            </div>
                        </div>

                        <!-- Bagian Pembayaran Non-Tunai: Nomor Referensi -->
                        <div class="p-4 bg-[#FFF8EE] border border-[#E8D9C5] rounded-xl" x-show="paymentMethod !== 'cash'" x-cloak>
                            <x-input-label for="reference_number" value="Nomor Referensi Bukti Bayar / Kode Transaksi" />
                            <x-text-input id="reference_number" name="reference_number" type="text" class="mt-1 block w-full" :value="old('reference_number')" placeholder="Contoh: REF-BCA-889921 atau ID Transaksi QRIS..." />
                            <x-input-error class="mt-2" :messages="$errors->get('reference_number')" />
                            <p class="text-xs text-espresso-500 mt-1">Masukkan kode acuan atau ID transaksi dari struk transfer/aplikasi pembayaran.</p>
                        </div>

                        <!-- Catatan Pembayaran -->
                        <div>
                            <x-input-label for="notes" value="Catatan Pembayaran (Opsional)" />
                            <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full border-[#DFC9AE] rounded-lg text-sm focus:ring-coral-500 focus:border-coral-500" placeholder="Keterangan kasir...">{{ old('notes') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#EFE2D0]">
                            <a href="{{ route('rentals.show', $rental) }}" class="px-4 py-2.5 bg-[#FFF6EA] hover:bg-[#F7E8D4] text-espresso-800 border border-[#DFC9AE] text-sm font-medium rounded-lg transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-coral-500 hover:bg-coral-600 text-white text-sm font-semibold rounded-lg shadow-xs transition">
                                Konfirmasi Pembayaran & Cetak Struk
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kolom Kanan: Rincian Tagihan Rental -->
            <div class="space-y-6">
                <div class="pr-panel p-6">
                    <h3 class="font-bold text-base text-espresso-900 mb-4 pb-2 border-b border-[#EFE2D0]">
                        Rincian Tagihan Sewa
                    </h3>

                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between text-espresso-700">
                            <dt>Pelanggan</dt>
                            <dd class="font-semibold text-espresso-900">{{ $rental->customer->name }}</dd>
                        </div>
                        <div class="flex justify-between text-espresso-700">
                            <dt>Unit Konsol</dt>
                            <dd class="font-semibold text-espresso-900">[{{ $rental->unit->type }}] {{ $rental->unit->name }}</dd>
                        </div>
                        <div class="flex justify-between text-espresso-700">
                            <dt>Paket Sewa</dt>
                            <dd class="text-espresso-900">{{ $rental->package->name }}</dd>
                        </div>
                        <div class="flex justify-between text-espresso-700">
                            <dt>Total Tagihan</dt>
                            <dd class="font-bold text-espresso-900">{{ $rental->formatted_total_amount }}</dd>
                        </div>
                        <div class="flex justify-between text-emerald-600">
                            <dt>Sudah Dibayar</dt>
                            <dd class="font-semibold">{{ $rental->formatted_total_paid }}</dd>
                        </div>
                        <div class="pt-3 border-t border-[#E8D9C5] flex justify-between items-center">
                            <dt class="font-bold text-espresso-900 text-sm">Sisa Harus Dibayar</dt>
                            <dd class="font-black text-rose-600 text-lg">{{ $rental->formatted_remaining_balance }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Petunjuk Pembayaran -->
                <div class="p-4 rounded-xl bg-indigo-50/70 border border-indigo-100 text-xs text-indigo-900 leading-relaxed">
                    <strong>Informasi:</strong> Setelah pembayaran dikonfirmasi, sistem akan secara otomatis menerbitkan struk resmi berformat PDF yang dapat langsung dicetak atau diunduh oleh kasir maupun pelanggan.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
