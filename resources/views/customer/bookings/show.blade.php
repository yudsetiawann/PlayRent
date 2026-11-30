<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('customer.bookings.index') }}" class="p-2.5 bg-[#FFF6EA] hover:bg-[#F7E8D4] border border-[#DFC9AE] rounded-xl text-espresso-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <h2 class="font-display font-extrabold text-2xl text-espresso-900 leading-tight">
                            Booking {{ $rental->rental_code }}
                        </h2>
                        @php
                            $statusClasses = [
                                'booked' => 'bg-honey-100 text-honey-700 border-honey-100',
                                'in_progress' => 'bg-coral-100 text-coral-700 border-coral-200',
                                'completed' => 'bg-sage-100 text-sage-700 border-sage-100',
                                'cancelled' => 'bg-[#FCECEC] text-[#9E241B] border-[#F5CACA]',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-xs font-bold rounded-full border {{ $statusClasses[$rental->status] ?? 'bg-[#F7EDE0] text-espresso-800 border-[#DFC9AE]' }}">
                            {{ $rental->status_label }}
                        </span>
                    </div>
                    <p class="text-sm text-espresso-500 mt-0.5">
                        Dibuat pada {{ $rental->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($rental->payments->isNotEmpty())
                    <a href="{{ route('payments.receipt', $rental->payments->first()) }}" target="_blank" class="pr-btn-secondary text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Struk PDF
                    </a>
                @endif

                @if($rental->status === \App\Models\Rental::STATUS_BOOKED)
                    <button type="button" @click="$dispatch('open-cancel-modal')" class="inline-flex items-center px-4 py-2.5 bg-[#FCECEC] hover:bg-[#F8D7D7] text-[#9E241B] border border-[#F5CACA] font-bold text-xs rounded-xl transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Batalkan Booking
                    </button>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6" x-data="{ showCancelModal: false }" @open-cancel-modal.window="showCancelModal = true">
        @if($rental->status === \App\Models\Rental::STATUS_BOOKED)
            <div class="p-4 bg-honey-50 border border-honey-100 rounded-2xl flex items-start gap-3 pr-enter">
                <div class="p-2 bg-honey-600 text-white rounded-xl shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-espresso-900">Petunjuk Kedatangan Rental</h4>
                    <p class="text-xs text-espresso-700 mt-1 leading-relaxed">
                        Harap datang ke outlet PlayRent minimal 10 menit sebelum jam mulai (<strong class="font-mono">{{ $rental->start_time->translatedFormat('H:i') }} WIB</strong>).
                        Tunjukkan kode booking <strong class="font-mono bg-white px-2 py-0.5 rounded-lg border border-honey-100 text-coral-600">{{ $rental->rental_code }}</strong> kepada kasir untuk pembayaran dan mulai bermain.
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <!-- Info Konsol & Paket -->
                <div class="pr-panel overflow-hidden pr-enter">
                    <div class="p-5 border-b border-[#EFE2D0] flex items-center justify-between">
                        <h3 class="font-display font-bold text-espresso-900 text-lg">Rincian Konsol &amp; Paket</h3>
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-coral-50 text-coral-700 border border-coral-200">
                            {{ $rental->unit->type }}
                        </span>
                    </div>
                    <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-espresso-500 font-semibold">Unit Konsol</span>
                            <p class="font-display text-lg font-bold text-espresso-900 mt-0.5">{{ $rental->unit->name }}</p>
                            <p class="text-xs text-espresso-500 font-mono">Kode Unit: {{ $rental->unit->code }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-espresso-500 font-semibold">Paket Sewa</span>
                            <p class="font-display text-lg font-bold text-espresso-900 mt-0.5">{{ $rental->package->name }}</p>
                            <p class="text-xs text-espresso-500">Durasi: {{ $rental->package->duration_hours }} Jam</p>
                        </div>
                    </div>
                </div>

                <!-- Info Waktu & Jadwal Sesi -->
                <div class="pr-panel overflow-hidden pr-enter pr-enter-1">
                    <div class="p-5 border-b border-[#EFE2D0]">
                        <h3 class="font-display font-bold text-espresso-900 text-lg">Jadwal Sesi Rental</h3>
                    </div>
                    <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3.5 bg-[#FFF6EA] rounded-2xl border border-[#EAD8C3]">
                            <span class="text-xs text-espresso-500 block">Jadwal Mulai</span>
                            <span class="font-display font-bold text-espresso-900 text-base">{{ $rental->start_time->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="p-3.5 bg-[#FFF6EA] rounded-2xl border border-[#EAD8C3]">
                            <span class="text-xs text-espresso-500 block">Rencana Selesai</span>
                            <span class="font-display font-bold text-espresso-900 text-base">{{ $rental->planned_end_time->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        @if($rental->actual_start_time)
                            <div class="p-3.5 bg-coral-50 rounded-2xl border border-coral-100">
                                <span class="text-xs text-coral-600 block">Waktu Mulai Aktual</span>
                                <span class="font-display font-bold text-coral-700">{{ $rental->actual_start_time->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                        @if($rental->actual_end_time)
                            <div class="p-3.5 bg-sage-50 rounded-2xl border border-sage-100">
                                <span class="text-xs text-sage-600 block">Waktu Selesai Aktual</span>
                                <span class="font-display font-bold text-sage-700">{{ $rental->actual_end_time->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>

                    @if($rental->notes)
                        <div class="p-5 border-t border-[#EFE2D0] bg-[#FFF8EE] text-xs">
                            <span class="text-espresso-500 font-bold uppercase tracking-wider block mb-1">Catatan Pemesanan</span>
                            <p class="text-espresso-800 italic">"{{ $rental->notes }}"</p>
                        </div>
                    @endif

                    @if($rental->cancellation_reason)
                        <div class="p-5 border-t border-[#F5CACA] bg-[#FCECEC] text-xs">
                            <span class="text-[#9E241B] font-bold uppercase tracking-wider block mb-1">Alasan Pembatalan</span>
                            <p class="text-[#9E241B] font-medium">"{{ $rental->cancellation_reason }}"</p>
                        </div>
                    @endif
                </div>

                @if($rental->payments->isNotEmpty())
                    <div class="pr-panel overflow-hidden pr-enter pr-enter-2">
                        <div class="p-5 border-b border-[#EFE2D0]">
                            <h3 class="font-display font-bold text-espresso-900 text-lg">Riwayat Pembayaran Kasir</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-espresso-700">
                                <thead class="pr-table-head">
                                    <tr>
                                        <th class="px-5 py-3">Kode Bayar</th>
                                        <th class="px-5 py-3">Metode</th>
                                        <th class="px-5 py-3">Jumlah</th>
                                        <th class="px-5 py-3">Waktu Bayar</th>
                                        <th class="px-5 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rental->payments as $payment)
                                        <tr class="pr-table-row">
                                            <td class="px-5 py-3 font-mono font-bold text-espresso-900">{{ $payment->payment_code }}</td>
                                            <td class="px-5 py-3 text-xs font-semibold">{{ $payment->payment_method_label }}</td>
                                            <td class="px-5 py-3 font-bold text-espresso-900">{{ $payment->formatted_amount }}</td>
                                            <td class="px-5 py-3 text-xs">{{ $payment->payment_date->translatedFormat('d M Y, H:i') }} WIB</td>
                                            <td class="px-5 py-3 text-right">
                                                <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-coral-600 hover:text-coral-700">
                                                    Struk PDF &rarr;
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Rincian Finansial & Tagihan -->
            <div class="space-y-6">
                <div class="pr-panel p-6 pr-enter pr-enter-1">
                    <h3 class="font-display font-bold text-espresso-900 text-lg border-b border-[#EFE2D0] pb-3">Ringkasan Tagihan</h3>

                    <div class="space-y-3 mt-4 text-sm">
                        <div class="flex justify-between text-espresso-700">
                            <span>Harga Paket ({{ $rental->package->duration_hours }} Jam)</span>
                            <span class="font-bold text-espresso-900">{{ $rental->formatted_package_price }}</span>
                        </div>

                        @if($rental->discount > 0)
                            <div class="flex justify-between text-sage-700">
                                <span>Diskon</span>
                                <span class="font-bold">- {{ $rental->formatted_discount }}</span>
                            </div>
                        @endif

                        @if($rental->penalty_amount > 0)
                            <div class="flex justify-between text-[#C9362B]">
                                <span>Denda Keterlambatan</span>
                                <span class="font-bold">+ {{ $rental->formatted_penalty }}</span>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-[#EFE2D0] flex justify-between items-center">
                            <span class="font-bold text-espresso-900 text-base">Total Tagihan</span>
                            <span class="font-display font-extrabold text-xl text-coral-600">{{ $rental->formatted_total_amount }}</span>
                        </div>

                        <div class="pt-2">
                            @if($rental->is_paid)
                                <div class="p-3.5 bg-sage-50 border border-sage-100 rounded-2xl text-center">
                                    <span class="text-xs font-extrabold text-sage-700 uppercase tracking-wider block">Status: LUNAS</span>
                                    <span class="text-xs text-sage-600">Pembayaran telah dikonfirmasi kasir</span>
                                </div>
                            @else
                                <div class="p-3.5 bg-honey-50 border border-honey-100 rounded-2xl text-center">
                                    <span class="text-xs font-extrabold text-honey-700 uppercase tracking-wider block">Status: BELUM LUNAS</span>
                                    <span class="text-xs text-honey-700">Bayar di kasir saat tiba di rental</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-[#2B1B22] to-[#4A282B] text-white rounded-[1.5rem] p-5 shadow-warm-md text-xs space-y-2">
                    <h4 class="font-display font-bold text-sm text-[#FFB37B]">Perlu Bantuan atau Reschedule?</h4>
                    <p class="text-[#F7EDE0]/80 leading-relaxed">
                        Jika Anda ingin mengubah jam sewa atau memiliki kendala, silakan hubungi kasir PlayRent atau layanan WhatsApp kami.
                    </p>
                </div>
            </div>
        </div>

        <!-- Modal Batalkan Booking (Alpine.js) -->
        <div x-show="showCancelModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showCancelModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-espresso-900/60 backdrop-blur-[2px] transition-opacity" @click="showCancelModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showCancelModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-[#FFFDF9] border border-[#E8D9C5] rounded-[1.5rem] text-left overflow-hidden shadow-warm-lg transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form method="POST" action="{{ route('customer.bookings.cancel', $rental) }}">
                        @csrf
                        <div class="px-6 pt-6 pb-4">
                            <div class="sm:flex sm:items-start gap-4">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-2xl bg-[#FCECEC] sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-[#C9362B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:text-left flex-1">
                                    <h3 class="font-display text-lg font-bold text-espresso-900" id="modal-title">
                                        Batalkan Pesanan Booking Ini?
                                    </h3>
                                    <p class="text-sm text-espresso-700 mt-1">
                                        Unit konsol <strong class="text-espresso-900">{{ $rental->unit->name }}</strong> akan dilepaskan kembali agar pelanggan lain dapat memesannya.
                                    </p>

                                    <div class="mt-4">
                                        <label for="cancellation_reason" class="block text-xs font-bold text-espresso-800 mb-1">
                                            Alasan Pembatalan *
                                        </label>
                                        <textarea id="cancellation_reason" name="cancellation_reason" rows="3" class="w-full text-sm bg-[#FFFDF9] border-[#DFC9AE] rounded-xl focus:ring-coral-500 focus:border-coral-500" placeholder="Contoh: Ada keperluan mendadak / ganti jadwal bermain..." required minlength="5"></textarea>
                                        <p class="text-xs text-espresso-500 mt-1">Minimal 5 karakter alasan pembatalan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#FFF6EA] px-6 py-4 flex flex-row-reverse gap-2 border-t border-[#EFE2D0]">
                            <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-[#C9362B] hover:bg-[#B02A20] text-white text-sm font-bold rounded-xl transition">
                                Ya, Batalkan Booking
                            </button>
                            <button type="button" @click="showCancelModal = false" class="pr-btn-secondary w-full sm:w-auto text-sm py-2">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
