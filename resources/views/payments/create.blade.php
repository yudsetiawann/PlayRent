<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Penerimaan Pembayaran Kasir</span>
    </x-slot>

    <div class="space-y-6" x-data="{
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
        <x-page-header
            eyebrow="Kasir Pembayaran"
            title="Penerimaan Pembayaran Kasir"
            description="Proses pelunasan sewa untuk invoice: {{ $rental->rental_code }}"
        >
            <x-slot name="actions">
                <x-button variant="secondary" size="sm" :href="route('rentals.show', $rental)">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    Kembali
                </x-button>
            </x-slot>
        </x-page-header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <x-card padding="lg" class="lg:col-span-8">
                <form method="POST" action="{{ route('payments.store', $rental) }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-label value="Metode Pembayaran" :required="true" />
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-2">
                            <x-choice-card name="payment_method" value="cash" :checked="old('payment_method', 'cash') === 'cash'" x-model="paymentMethod">
                                <span class="font-bold text-sm text-ink">Tunai (Cash)</span>
                            </x-choice-card>
                            <x-choice-card name="payment_method" value="transfer" :checked="old('payment_method') === 'transfer'" x-model="paymentMethod">
                                <span class="font-bold text-sm text-ink">Transfer Bank</span>
                            </x-choice-card>
                            <x-choice-card name="payment_method" value="qris" :checked="old('payment_method') === 'qris'" x-model="paymentMethod">
                                <span class="font-bold text-sm text-ink">QRIS / E-Wallet</span>
                            </x-choice-card>
                        </div>
                        <x-input-error :messages="$errors->get('payment_method')" />
                    </div>

                    <div>
                        <x-label for="amount" value="Nominal Pembayaran (Rp)" :required="true" />
                        <x-input id="amount" name="amount" type="number" min="100" x-model="amount" class="text-lg font-bold" required />
                        <x-input-error :messages="$errors->get('amount')" />
                        <div class="mt-2">
                            <x-chip @click="amount = remainingBalance; cashTendered = remainingBalance;">
                                Bayar Pas Sisa Tagihan ({{ $rental->formatted_remaining_balance }})
                            </x-chip>
                        </div>
                    </div>

                    <div class="p-4 bg-surface-2 border border-line rounded-md space-y-4" x-show="paymentMethod === 'cash'" x-cloak>
                        <div>
                            <x-label for="cash_tendered" value="Uang Tunai Diterima (Rp)" :required="true" />
                            <x-input id="cash_tendered" name="cash_tendered" type="number" min="0" x-model="cashTendered" />
                            <x-input-error :messages="$errors->get('cash_tendered')" />
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                <x-chip @click="setTendered(amount)">Uang Pas</x-chip>
                                <x-chip @click="setTendered(50000)">Rp 50.000</x-chip>
                                <x-chip @click="setTendered(100000)">Rp 100.000</x-chip>
                                <x-chip @click="setTendered(200000)">Rp 200.000</x-chip>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-line flex items-center justify-between">
                            <span class="text-sm font-semibold text-muted">Kembalian</span>
                            <span class="font-display text-xl font-bold text-emerald-700" x-text="formatRupiah(change)">Rp 0</span>
                        </div>
                    </div>

                    <div x-show="paymentMethod !== 'cash'" x-cloak>
                        <x-label for="reference_number" value="Nomor Referensi / Bukti Transfer" />
                        <x-input id="reference_number" name="reference_number" type="text" :value="old('reference_number')" placeholder="Contoh: TRF-20261210-001" />
                        <x-input-error :messages="$errors->get('reference_number')" />
                    </div>

                    <div>
                        <x-label for="notes" value="Catatan Pembayaran (Opsional)" />
                        <x-textarea id="notes" name="notes" rows="2">{{ old('notes') }}</x-textarea>
                        <x-input-error :messages="$errors->get('notes')" />
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <x-button variant="secondary" :href="route('rentals.show', $rental)">Batal</x-button>
                        <x-button type="submit" variant="primary">Simpan &amp; Cetak Struk</x-button>
                    </div>
                </form>
            </x-card>

            <x-card variant="raised" class="lg:col-span-4 space-y-4 h-fit">
                <h3 class="type-h3 text-ink pb-3 border-b border-line">Ringkasan Tagihan</h3>
                <dl class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-muted">Pelanggan</dt>
                        <dd class="font-bold text-ink">{{ $rental->customer->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted">Unit</dt>
                        <dd class="font-semibold text-ink">{{ $rental->unit->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted">Total Tagihan</dt>
                        <dd class="font-semibold text-ink">{{ $rental->formatted_total_amount }}</dd>
                    </div>
                    <div class="pt-3 border-t border-line flex justify-between items-center">
                        <dt class="font-bold text-ink">Sisa Tagihan</dt>
                        <dd class="font-display text-xl font-bold text-primary">{{ $rental->formatted_remaining_balance }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>
    </div>
</x-app-layout>
