<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">{{ $rental->rental_code }}</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Detail Transaksi Rental"
            title="{{ $rental->rental_code }}"
            description="Dibuat pada {{ $rental->created_at->translatedFormat('d F Y, H:i') }} WIB oleh {{ $rental->cashier->name ?? 'Sistem' }}"
        >
            <x-slot name="actions">
                <x-badge :status="$rental->status" />
                <x-badge :status="$rental->payment_status" />
                @if ($rental->needs_refund)
                    <x-badge :refund="true" />
                @endif

                @if ($rental->status === 'booked')
                    <x-button variant="secondary" size="sm" :href="route('rentals.edit', $rental)">Ubah Catatan / Diskon</x-button>
                @endif

                @can('rentals.delete')
                    @if (in_array($rental->status, ['booked', 'cancelled']))
                        <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-rental-deletion-{{ $rental->id }}')" class="px-3.5 py-2 rounded-md bg-status-maintenance-bg text-status-maintenance-fg border border-status-maintenance-border text-xs font-bold">
                            Hapus
                        </button>
                    @endif
                @endcan
            </x-slot>
        </x-page-header>

        <!-- Panel Kontrol Operasional -->
        <x-card class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="type-h3 text-ink">Panel Kontrol Operasional Kasir</h2>
                <p class="text-xs text-muted mt-0.5">Kelola alur status sesi bermain pelanggan (Mulai, Perpanjang Jam, Selesaikan, atau Batalkan).</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($rental->status === 'booked')
                    @can('rentals.start')
                        <x-button variant="success" size="sm" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-start-rental')">
                            <x-icon name="play" class="w-4 h-4" />
                            Mulai Bermain Sekarang
                        </x-button>
                    @endcan
                    @can('rentals.cancel')
                        <x-button variant="secondary" size="sm" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-cancel-rental')">
                            <x-icon name="x" class="w-4 h-4" />
                            Batalkan Sewa
                        </x-button>
                    @endcan
                @endif

                @if ($rental->status === 'in_progress')
                    @can('rentals.extend')
                        <x-button variant="primary" size="sm" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-extend-rental')">
                            <x-icon name="clock" class="w-4 h-4" />
                            + Perpanjang Waktu
                        </x-button>
                    @endcan
                    @can('rentals.finish')
                        <x-button variant="accent" size="sm" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-finish-rental')">
                            <x-icon name="check" class="w-4 h-4" />
                            Selesaikan Sesi Bermain
                        </x-button>
                    @endcan
                    @if (auth()->user()->hasRole('admin') && auth()->user()->can('rentals.cancel'))
                        <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-cancel-rental')" class="px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50 rounded-md">
                            Batalkan Sesi
                        </button>
                    @endif
                @endif

                @if ($rental->status === 'completed')
                    <x-badge status="completed" :label="'Sesi Selesai pada ' . ($rental->actual_end_time?->translatedFormat('H:i') ?? '-') . ' WIB'" />
                @endif

                @if ($rental->status === 'cancelled')
                    <x-badge status="cancelled" label="Transaksi Dibatalkan" />
                @endif
            </div>
        </x-card>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 space-y-6">
                <x-card>
                    <h3 class="type-h3 text-ink mb-4">Unit Konsol PlayStation &amp; Skema Paket</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-md bg-surface-2 border border-line">
                            <span class="text-xs font-bold uppercase text-accent">{{ $rental->unit->type }}</span>
                            <p class="font-display font-bold text-lg text-ink mt-1">{{ $rental->unit->name }}</p>
                            <p class="text-xs text-muted font-mono">Kode: {{ $rental->unit->code }}</p>
                        </div>
                        <div class="p-4 rounded-md bg-surface-2 border border-line">
                            <span class="text-xs font-bold uppercase text-muted">Paket Tarif Dipilih</span>
                            <p class="font-display font-bold text-lg text-ink mt-1">{{ $rental->package->name }}</p>
                            <p class="text-xs text-muted">Durasi Pokok: <strong>{{ $rental->package->duration_hours }} Jam</strong> &mdash; Denda: {{ $rental->package->formatted_penalty }}/jam</p>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <h3 class="type-h3 text-ink mb-4">Jadwal Waktu Sesi Bermain</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-3.5 rounded-md bg-surface-2 border border-line">
                            <span class="text-xs text-muted font-semibold uppercase">Waktu Mulai</span>
                            <p class="font-display font-bold text-ink mt-1">{{ $rental->start_time->translatedFormat('H:i') }} WIB</p>
                            <p class="text-xs text-muted">{{ $rental->start_time->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="p-3.5 rounded-md bg-surface-2 border border-line">
                            <span class="text-xs text-muted font-semibold uppercase">Rencana Selesai</span>
                            <p class="font-display font-bold text-ink mt-1">{{ $rental->planned_end_time->translatedFormat('H:i') }} WIB</p>
                            <p class="text-xs text-muted">{{ $rental->planned_end_time->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="p-3.5 rounded-md bg-surface-2 border border-line">
                            <span class="text-xs text-muted font-semibold uppercase">Aktual Selesai</span>
                            <p class="font-display font-bold text-ink mt-1">{{ $rental->actual_end_time ? $rental->actual_end_time->translatedFormat('H:i') . ' WIB' : 'Belum selesai' }}</p>
                            <p class="text-xs text-muted">{{ $rental->actual_end_time ? $rental->actual_end_time->translatedFormat('d M Y') : 'Sesi aktif / menunggu' }}</p>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="type-h3 text-ink">Data Pelanggan Penyewa</h3>
                        <a href="{{ route('customers.show', $rental->customer) }}" class="text-xs font-bold text-primary hover:underline">Lihat Profil Lengkap &rarr;</a>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-md bg-surface-2 border border-line">
                        <div>
                            <p class="font-bold text-base text-ink">{{ $rental->customer->name }}</p>
                            <p class="text-xs text-muted mt-0.5">Kode: <code>{{ $rental->customer->code }}</code> | {{ $rental->customer->identity_type_label }} ({{ $rental->customer->identity_number ?: '-' }})</p>
                            <p class="text-sm font-medium text-ink mt-1">{{ $rental->customer->phone }}</p>
                        </div>
                        @if ($rental->customer->whatsapp_url)
                            <x-button variant="success" size="sm" :href="$rental->customer->whatsapp_url" target="_blank" rel="noopener noreferrer">WhatsApp</x-button>
                        @endif
                    </div>
                </x-card>

                <x-card>
                    <h3 class="type-h3 text-ink mb-4 pb-3 border-b border-line">Riwayat Perubahan Status</h3>
                    @if ($rental->statusLogs->isEmpty())
                        <p class="text-xs text-muted">Belum ada catatan perubahan status.</p>
                    @else
                        <x-timeline :items="$rental->statusLogs->map(fn($log) => [
                            'title' => ($log->from_status ?? 'baru') . ' → ' . $log->to_status,
                            'time' => $log->created_at?->translatedFormat('d M Y H:i'),
                            'meta' => 'Oleh: ' . ($log->user?->name ?? 'Sistem'),
                            'note' => $log->reason,
                        ])->toArray()" />
                    @endif
                </x-card>
            </div>

            <!-- Kolom Kanan: Biaya & Pembayaran -->
            <div class="lg:col-span-4 space-y-6">
                <x-card variant="raised">
                    <div class="flex items-center justify-between pb-3 border-b border-line mb-4">
                        <h3 class="type-h3 text-ink">Rincian Biaya Sewa</h3>
                        <x-badge :status="$rental->payment_status" size="sm" />
                    </div>

                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between text-muted">
                            <dt>Tarif Pokok ({{ $rental->package->duration_hours }} Jam)</dt>
                            <dd class="font-semibold text-ink">{{ $rental->formatted_package_price }}</dd>
                        </div>
                        @if ($rental->additional_hours > 0)
                            <div class="flex justify-between text-primary">
                                <dt>Tambahan Jam (+{{ $rental->additional_hours }} Jam)</dt>
                                <dd class="font-semibold">+{{ $rental->formatted_additional_fee }}</dd>
                            </div>
                        @endif
                        @if ($rental->penalty_fee > 0)
                            <div class="flex justify-between text-red-700">
                                <dt>Denda Telat ({{ $rental->overdue_minutes }} menit)</dt>
                                <dd class="font-bold">+{{ $rental->formatted_penalty_fee }}</dd>
                            </div>
                        @endif
                        @if ($rental->discount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <dt>Potongan Diskon</dt>
                                <dd class="font-semibold">-{{ $rental->formatted_discount }}</dd>
                            </div>
                        @endif
                        <div class="pt-3 border-t border-line flex justify-between items-center">
                            <dt class="font-bold text-ink">Total Tagihan</dt>
                            <dd class="font-display font-bold text-primary text-xl">{{ $rental->formatted_total_amount }}</dd>
                        </div>
                    </dl>

                    @if ($rental->notes)
                        <div class="mt-4 pt-4 border-t border-line text-xs">
                            <span class="text-muted font-bold uppercase">Catatan</span>
                            <p class="text-ink mt-1 italic">{{ $rental->notes }}</p>
                        </div>
                    @endif

                    @if ($rental->cancellation_reason)
                        <div class="mt-4 p-3 rounded-md bg-status-maintenance-bg border border-status-maintenance-border text-xs text-status-maintenance-fg">
                            <span class="font-bold uppercase">Alasan Pembatalan:</span>
                            <p class="mt-1">{{ $rental->cancellation_reason }}</p>
                        </div>
                    @endif
                </x-card>

                <x-card>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="type-h3 text-ink">Riwayat Pembayaran</h3>
                        <x-badge :status="$rental->payment_status" size="sm" />
                    </div>

                    @if ($rental->payments->isNotEmpty())
                        <div class="space-y-3 mb-4">
                            @foreach ($rental->payments as $pay)
                                <div class="p-3 bg-surface-2 rounded-md border border-line text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-mono font-bold text-ink">{{ $pay->payment_code }}</span>
                                        <span class="font-bold text-emerald-700">{{ $pay->formatted_amount }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-muted mt-1">
                                        <span>{{ $pay->payment_method_label }}</span>
                                        <span>{{ $pay->payment_date->translatedFormat('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="mt-2 pt-2 border-t border-line flex justify-end">
                                        <a href="{{ route('payments.receipt', $pay) }}" target="_blank" class="font-semibold text-primary hover:underline">
                                            Cetak Struk PDF &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($rental->remaining_balance > 0 && $rental->status !== 'cancelled')
                        <x-button variant="success" class="w-full" :href="route('payments.create', $rental)">
                            <x-icon name="wallet" class="w-4 h-4" />
                            Bayar Tagihan ({{ $rental->formatted_remaining_balance }})
                        </x-button>
                    @endif

                    @if ($rental->needs_refund)
                        <div class="mt-3 p-3 rounded-md bg-status-maintenance-bg border border-status-maintenance-border space-y-2">
                            <div class="flex items-center justify-between text-xs font-bold text-status-maintenance-fg">
                                <span>Perlu Refund (Dana Bersih)</span>
                                <span>Rp {{ number_format($rental->net_paid, 0, ',', '.') }}</span>
                            </div>
                            <x-button variant="danger" size="sm" class="w-full" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-refund-rental')">
                                Proses Refund Manual
                            </x-button>
                        </div>
                    @endif
                </x-card>
            </div>
        </div>
    </div>

    {{-- Modals --}}
    @can('rentals.delete')
        @if (in_array($rental->status, ['booked', 'cancelled']))
            <x-modal name="confirm-rental-deletion-{{ $rental->id }}" focusable>
                <form method="POST" action="{{ route('rentals.destroy', $rental) }}" class="p-6">
                    @csrf
                    @method('DELETE')
                    <h3 class="type-h3 text-ink">Konfirmasi Hapus Transaksi Rental</h3>
                    <p class="mt-2 text-sm text-muted">Apakah Anda yakin ingin menghapus transaksi <strong>{{ $rental->rental_code }}</strong>?</p>
                    <div class="mt-6 flex justify-end gap-2">
                        <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                        <x-danger-button>Ya, Hapus Transaksi</x-danger-button>
                    </div>
                </form>
            </x-modal>
        @endif
    @endcan

    @if ($rental->status === 'booked')
        <x-modal name="modal-start-rental" focusable>
            <form method="POST" action="{{ route('rentals.start', $rental) }}" class="p-6">
                @csrf
                <h3 class="type-h3 text-ink">Mulai Sesi Bermain Sekarang?</h3>
                <p class="text-sm text-muted mt-2">
                    Pelanggan <strong class="text-ink">{{ $rental->customer->name }}</strong> telah hadir. Status unit <strong class="text-ink">{{ $rental->unit->name }}</strong> akan diubah menjadi <strong>Sedang Digunakan</strong>.
                </p>
                <div class="mt-6 flex justify-end gap-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-button type="submit" variant="success">Ya, Mulai Sesi Sekarang</x-button>
                </div>
            </form>
        </x-modal>
    @endif

    @if ($rental->status === 'in_progress')
        <x-modal name="modal-finish-rental" focusable>
            <form method="POST" action="{{ route('rentals.finish', $rental) }}" class="p-6">
                @csrf
                <h3 class="type-h3 text-ink">Selesaikan Sesi Rental?</h3>
                <p class="text-sm text-muted mt-2 mb-4">
                    Sesi bermain untuk unit <strong class="text-ink">{{ $rental->unit->name }}</strong> akan diakhiri dan unit dikembalikan ke status <strong>Tersedia</strong>.
                </p>

                @if (now()->lt($rental->planned_end_time))
                    <div class="mb-4 p-3 rounded-md bg-status-in-use-bg border border-status-in-use-border text-xs text-status-in-use-fg font-medium">
                        Perhatian: Sesi diselesaikan lebih awal dari jadwal. Tagihan tetap sesuai paket (tidak ada pengurangan harga).
                    </div>
                @endif

                <div class="p-3.5 rounded-md bg-surface-2 border border-line text-xs space-y-1.5 text-muted">
                    <div class="flex justify-between">
                        <span>Waktu Rencana Selesai:</span>
                        <span class="font-bold text-ink">{{ $rental->planned_end_time->translatedFormat('H:i') }} WIB</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Batas Toleransi Bebas Denda:</span>
                        <span class="font-bold text-ink">{{ $rental->planned_end_time->copy()->addMinutes(10)->translatedFormat('H:i') }} WIB (10 Menit)</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Ketentuan Denda Telat:</span>
                        <span class="font-bold text-red-700">{{ $rental->package->formatted_penalty }} / jam keterlambatan</span>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-button type="submit" variant="accent">Ya, Selesaikan Sesi</x-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="modal-extend-rental" focusable>
            <form method="POST" action="{{ route('rentals.extend', $rental) }}" class="p-6 space-y-4">
                @csrf
                <h3 class="type-h3 text-ink">Perpanjang Waktu Sewa</h3>
                <p class="text-sm text-muted">Tambahkan durasi bermain pada unit <strong class="text-ink">{{ $rental->unit->name }}</strong>.</p>
                <div>
                    <x-label for="additional_hours" value="Berapa Jam Tambahan?" :required="true" />
                    <x-input id="additional_hours" name="additional_hours" type="number" min="1" max="12" :value="old('additional_hours', 1)" required />
                    <x-input-error :messages="$errors->get('additional_hours')" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-button type="submit" variant="primary">Konfirmasi Perpanjang</x-button>
                </div>
            </form>
        </x-modal>
    @endif

    @if ($rental->status === 'booked' || ($rental->status === 'in_progress' && auth()->user()->hasRole('admin')))
        <x-modal name="modal-cancel-rental" focusable>
            <form method="POST" action="{{ route('rentals.cancel', $rental) }}" class="p-6 space-y-4">
                @csrf
                <h3 class="type-h3 text-ink">Batalkan Transaksi Sewa?</h3>
                <p class="text-sm text-muted">Transaksi <strong>{{ $rental->rental_code }}</strong> akan dibatalkan dan unit <strong>{{ $rental->unit->name }}</strong> kembali tersedia.</p>
                <div>
                    <x-label for="cancellation_reason" value="Alasan Pembatalan" :required="true" />
                    <x-textarea id="cancellation_reason" name="cancellation_reason" rows="3" placeholder="Tuliskan alasan pembatalan sewa ini (minimal 5 karakter)..." required>{{ old('cancellation_reason') }}</x-textarea>
                    <x-input-error :messages="$errors->get('cancellation_reason')" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Tutup</x-secondary-button>
                    <x-danger-button>Ya, Batalkan Transaksi</x-danger-button>
                </div>
            </form>
        </x-modal>
    @endif

    @if ($rental->needs_refund)
        <x-modal name="modal-refund-rental" focusable>
            <form method="POST" action="{{ route('payments.refund', $rental) }}" class="p-6 space-y-4">
                @csrf
                <h3 class="type-h3 text-ink">Proses Refund Dana Pelanggan</h3>
                <p class="text-xs text-muted">Pembayaran bersih tersedia untuk refund: <strong class="text-ink">Rp {{ number_format($rental->net_paid, 0, ',', '.') }}</strong></p>
                <div>
                    <x-label for="refund_amount" value="Nominal Refund (Rp)" :required="true" />
                    <x-input id="refund_amount" name="amount" type="number" min="100" max="{{ (int) $rental->net_paid }}" :value="(int) $rental->net_paid" required />
                </div>
                <div>
                    <x-label for="refund_method" value="Metode Refund" :required="true" />
                    <x-select id="refund_method" name="payment_method">
                        <option value="cash">Tunai (Cash)</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                    </x-select>
                </div>
                <div>
                    <x-label for="refund_reference_number" value="Nomor Referensi (Wajib untuk Transfer/QRIS)" />
                    <x-input id="refund_reference_number" name="reference_number" type="text" />
                </div>
                <div>
                    <x-label for="refund_reason" value="Alasan Refund" :required="true" />
                    <x-textarea id="refund_reason" name="refund_reason" rows="2" placeholder="Tuliskan alasan refund (min. 5 karakter)..." required></x-textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                    <x-danger-button>Konfirmasi Refund</x-danger-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
