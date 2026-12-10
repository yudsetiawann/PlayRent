<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('customer.bookings.index') }}" class="p-2.5 rounded-md bg-surface-2 border border-line text-ink hover:border-accent transition-colors" aria-label="Kembali ke riwayat sewa">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                </a>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="type-h1 text-ink">Booking {{ $rental->rental_code }}</h1>
                        <x-badge :status="$rental->status" />
                    </div>
                    <p class="text-xs text-muted mt-0.5">Dibuat pada {{ $rental->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($rental->payments->isNotEmpty())
                    <x-button variant="secondary" size="sm" :href="route('payments.receipt', $rental->payments->first())" target="_blank">
                        <x-icon name="receipt" class="w-4 h-4" />
                        Cetak Struk PDF
                    </x-button>
                @endif

                @if ($rental->status === \App\Models\Rental::STATUS_BOOKED)
                    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-cancel-booking')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-status-maintenance-bg text-status-maintenance-fg border border-status-maintenance-border text-xs font-bold hover:opacity-90 transition min-h-[38px]">
                        <x-icon name="x" class="w-4 h-4" />
                        Batalkan Booking
                    </button>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if ($rental->status === \App\Models\Rental::STATUS_BOOKED)
            <x-card padding="sm" class="border-accent/40 bg-accent/10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <x-icon name="clock" class="w-5 h-5 text-accent shrink-0 mt-0.5" />
                        <div>
                            <h2 class="text-sm font-bold text-ink">Petunjuk Kedatangan Rental</h2>
                            <p class="text-xs text-muted mt-1 leading-relaxed">
                                Harap datang ke outlet PlayRent minimal 10 menit sebelum jam mulai (<strong class="font-mono text-ink">{{ $rental->start_time->translatedFormat('H:i') }} WIB</strong>). Tunjukkan kode <strong class="font-mono text-primary">{{ $rental->rental_code }}</strong> kepada kasir.
                            </p>
                        </div>
                    </div>

                    <!-- Client-side Countdown -->
                    <div
                        x-data="{
                            target: new Date('{{ $rental->start_time->toIso8601String() }}').getTime(),
                            label: '',
                            tick() {
                                const diff = this.target - Date.now();
                                if (diff <= 0) { this.label = 'Waktunya Main!'; return; }
                                const h = Math.floor(diff / 3600000);
                                const m = Math.floor((diff % 3600000) / 60000);
                                const s = Math.floor((diff % 60000) / 1000);
                                this.label = `${h}j ${m}m ${s}d`;
                            }
                        }"
                        x-init="tick(); setInterval(() => tick(), 1000)"
                        class="shrink-0 px-3.5 py-2 rounded-md bg-surface border border-line text-center"
                    >
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-muted">Menuju Mulai</span>
                        <span class="font-mono text-sm font-bold text-primary" x-text="label"></span>
                    </div>
                </div>
            </x-card>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 space-y-6">
                <x-card>
                    <div class="flex items-center justify-between pb-4 border-b border-line">
                        <h3 class="type-h3 text-ink">Rincian Konsol &amp; Paket</h3>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-accent/20 text-purple-200 border border-accent/40">{{ $rental->unit->type }}</span>
                    </div>
                    <div class="pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-muted">Unit Konsol</p>
                            <p class="font-display text-lg font-bold text-ink mt-0.5">{{ $rental->unit->name }}</p>
                            <p class="text-xs text-muted font-mono">Kode: {{ $rental->unit->code }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-muted">Paket Sewa</p>
                            <p class="font-display text-lg font-bold text-ink mt-0.5">{{ $rental->package->name }}</p>
                            <p class="text-xs text-muted">Durasi: {{ $rental->package->duration_hours }} Jam</p>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <h3 class="type-h3 text-ink pb-4 border-b border-line">Jadwal Sesi Rental</h3>
                    <div class="pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3.5 rounded-md bg-surface-2 border border-line">
                            <span class="text-xs text-muted block">Jadwal Mulai</span>
                            <span class="font-display font-bold text-ink">{{ $rental->start_time->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="p-3.5 rounded-md bg-surface-2 border border-line">
                            <span class="text-xs text-muted block">Rencana Selesai</span>
                            <span class="font-display font-bold text-ink">{{ $rental->planned_end_time->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        @if ($rental->actual_start_time)
                            <div class="p-3.5 rounded-md bg-surface-2 border border-line">
                                <span class="text-xs text-muted block">Waktu Mulai Aktual</span>
                                <span class="font-display font-bold text-primary">{{ $rental->actual_start_time->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                        @if ($rental->actual_end_time)
                            <div class="p-3.5 rounded-md bg-surface-2 border border-line">
                                <span class="text-xs text-muted block">Waktu Selesai Aktual</span>
                                <span class="font-display font-bold text-emerald-400">{{ $rental->actual_end_time->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>

                    @if ($rental->notes)
                        <div class="mt-4 pt-4 border-t border-line text-xs">
                            <span class="text-muted font-bold uppercase tracking-wider block mb-1">Catatan Pemesanan</span>
                            <p class="text-ink italic">"{{ $rental->notes }}"</p>
                        </div>
                    @endif

                    @if ($rental->cancellation_reason)
                        <div class="mt-4 p-3.5 rounded-md bg-status-maintenance-bg border border-status-maintenance-border text-xs text-status-maintenance-fg">
                            <span class="font-bold uppercase tracking-wider block mb-1">Alasan Pembatalan</span>
                            <p>"{{ $rental->cancellation_reason }}"</p>
                        </div>
                    @endif
                </x-card>

                @if ($rental->statusLogs && $rental->statusLogs->isNotEmpty())
                    <x-card>
                        <h3 class="type-h3 text-ink pb-4 border-b border-line mb-4">Riwayat Perubahan Status</h3>
                        <x-timeline :items="$rental->statusLogs->map(fn($log) => [
                            'title' => ucfirst($log->to_status),
                            'time' => $log->created_at->translatedFormat('d M Y, H:i') . ' WIB',
                            'meta' => $log->changedBy?->name ? 'Oleh: ' . $log->changedBy->name : null,
                            'note' => $log->note,
                        ])->toArray()" />
                    </x-card>
                @endif

                @if ($rental->payments->isNotEmpty())
                    <x-table :headers="['Kode Bayar', 'Metode', 'Jumlah', 'Waktu Bayar', 'Aksi']">
                        @foreach ($rental->payments as $payment)
                            <tr>
                                <td class="px-5 py-3 font-mono font-bold text-ink">{{ $payment->payment_code }}</td>
                                <td class="px-5 py-3 text-xs text-muted">{{ $payment->payment_method_label }}</td>
                                <td class="px-5 py-3 font-bold text-ink">{{ $payment->formatted_amount }}</td>
                                <td class="px-5 py-3 text-xs text-muted">{{ $payment->payment_date->translatedFormat('d M Y, H:i') }} WIB</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="text-xs font-bold text-primary hover:underline">
                                        Struk PDF &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </div>

            <!-- Kolom Kanan: Ringkasan Tagihan -->
            <div class="lg:col-span-4 space-y-6">
                <x-card variant="raised">
                    <h3 class="type-h3 text-ink pb-3 border-b border-line">Ringkasan Tagihan</h3>
                    <div class="space-y-3 mt-4 text-sm">
                        <div class="flex justify-between text-muted">
                            <span>Harga Paket ({{ $rental->package->duration_hours }} Jam)</span>
                            <span class="font-semibold text-ink">{{ $rental->formatted_package_price }}</span>
                        </div>

                        @if ($rental->discount > 0)
                            <div class="flex justify-between text-emerald-400">
                                <span>Diskon</span>
                                <span class="font-semibold">- {{ $rental->formatted_discount }}</span>
                            </div>
                        @endif

                        @if ($rental->penalty_amount > 0)
                            <div class="flex justify-between text-red-400">
                                <span>Denda Keterlambatan</span>
                                <span class="font-semibold">+ {{ $rental->formatted_penalty }}</span>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-line flex justify-between items-center">
                            <span class="font-bold text-ink">Total Tagihan</span>
                            <span class="font-display font-bold text-xl text-primary">{{ $rental->formatted_total_amount }}</span>
                        </div>

                        <div class="pt-2">
                            <x-badge :status="$rental->payment_status" class="w-full justify-center py-2" />
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        <!-- Modal Batalkan Booking (x-modal) -->
        @if ($rental->status === \App\Models\Rental::STATUS_BOOKED)
            <x-modal name="modal-cancel-booking" :show="$errors->has('cancellation_reason')" focusable>
                <form method="POST" action="{{ route('customer.bookings.cancel', $rental) }}" class="p-6">
                    @csrf
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-md bg-status-maintenance-bg text-status-maintenance-fg border border-status-maintenance-border flex items-center justify-center shrink-0">
                            <x-icon name="alert" class="w-5 h-5" />
                        </div>
                        <div class="flex-1">
                            <h3 class="type-h3 text-ink">Batalkan Pesanan Booking Ini?</h3>
                            <p class="text-sm text-muted mt-1">
                                Unit konsol <strong class="text-ink">{{ $rental->unit->name }}</strong> akan dilepaskan kembali agar pelanggan lain dapat memesannya.
                            </p>

                            <div class="mt-4">
                                <x-label for="cancellation_reason" value="Alasan Pembatalan" :required="true" />
                                <x-textarea id="cancellation_reason" name="cancellation_reason" rows="3" placeholder="Contoh: Ada keperluan mendadak / ganti jadwal bermain..." required minlength="5">{{ old('cancellation_reason') }}</x-textarea>
                                <p class="text-xs text-muted mt-1">Minimal 5 karakter alasan pembatalan.</p>
                                <x-input-error :messages="$errors->get('cancellation_reason')" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-row-reverse gap-2">
                        <x-button type="submit" variant="danger">Ya, Batalkan Booking</x-button>
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    </div>
                </form>
            </x-modal>
        @endif
    </div>
</x-app-layout>
