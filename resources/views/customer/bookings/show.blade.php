<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('customer.bookings.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                            Booking {{ $rental->rental_code }}
                        </h2>
                        @php
                            $statusClasses = [
                                'booked' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'in_progress' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-xs font-semibold rounded-full border {{ $statusClasses[$rental->status] ?? 'bg-slate-100 text-slate-800 border-slate-200' }}">
                            {{ $rental->status_label }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Dibuat pada {{ $rental->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>
            </div>

            <!-- Tombol Aksi Cepat -->
            <div class="flex items-center gap-2">
                @if($rental->payments->isNotEmpty())
                    <a href="{{ route('payments.receipt', $rental->payments->first()) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Struk PDF
                    </a>
                @endif

                @if($rental->status === \App\Models\Rental::STATUS_BOOKED)
                    <button type="button" @click="$dispatch('open-cancel-modal')" class="inline-flex items-center px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-medium text-sm rounded-lg transition">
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
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if($rental->status === \App\Models\Rental::STATUS_BOOKED)
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3">
                <div class="p-2 bg-amber-500 text-white rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-amber-900">Petunjuk Kedatangan Rental</h4>
                    <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                        Harap datang ke outlet rental PlayRent minimal 10 menit sebelum jam mulai (<strong class="font-mono">{{ $rental->start_time->translatedFormat('H:i') }} WIB</strong>).
                        Tunjukkan kode booking <strong class="font-mono bg-white px-1.5 py-0.5 rounded border border-amber-300 text-slate-800">{{ $rental->rental_code }}</strong> kepada kasir untuk pembayaran dan mulai bermain.
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri: Rincian Jadwal & Konsol (2 Kolom) -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Info Konsol & Paket -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="font-bold text-slate-800 text-base">Rincian Konsol & Paket</h3>
                        <span class="px-2.5 py-1 text-xs font-bold rounded bg-indigo-50 text-indigo-700 border border-indigo-100">
                            {{ $rental->unit->type }}
                        </span>
                    </div>
                    <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="text-xs text-slate-500 font-medium">Unit Konsol</span>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $rental->unit->name }}</p>
                            <p class="text-xs text-slate-500 font-mono">Kode Unit: {{ $rental->unit->code }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-slate-500 font-medium">Paket Sewa</span>
                            <p class="text-base font-bold text-slate-900 mt-0.5">{{ $rental->package->name }}</p>
                            <p class="text-xs text-slate-500">Durasi: {{ $rental->package->duration_hours }} Jam</p>
                        </div>
                    </div>
                </div>

                <!-- Info Waktu & Jadwal Sesi -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 text-base">Jadwal Sesi Rental</h3>
                    </div>
                    <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                            <span class="text-xs text-slate-500 block">Jadwal Mulai</span>
                            <span class="font-bold text-slate-800 text-base">{{ $rental->start_time->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-lg border border-slate-100">
                            <span class="text-xs text-slate-500 block">Rencana Selesai</span>
                            <span class="font-bold text-slate-800 text-base">{{ $rental->planned_end_time->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        @if($rental->actual_start_time)
                            <div class="p-3 bg-indigo-50 rounded-lg border border-indigo-100">
                                <span class="text-xs text-indigo-600 block">Waktu Mulai Aktual</span>
                                <span class="font-bold text-indigo-900">{{ $rental->actual_start_time->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                        @if($rental->actual_end_time)
                            <div class="p-3 bg-emerald-50 rounded-lg border border-emerald-100">
                                <span class="text-xs text-emerald-600 block">Waktu Selesai Aktual</span>
                                <span class="font-bold text-emerald-900">{{ $rental->actual_end_time->translatedFormat('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>

                    @if($rental->notes)
                        <div class="p-5 border-t border-slate-100 bg-slate-50 text-xs">
                            <span class="text-slate-500 font-semibold uppercase tracking-wider block mb-1">Catatan Pemesanan:</span>
                            <p class="text-slate-700 italic">"{{ $rental->notes }}"</p>
                        </div>
                    @endif

                    @if($rental->cancellation_reason)
                        <div class="p-5 border-t border-rose-100 bg-rose-50 text-xs">
                            <span class="text-rose-600 font-semibold uppercase tracking-wider block mb-1">Alasan Pembatalan:</span>
                            <p class="text-rose-900 font-medium">"{{ $rental->cancellation_reason }}"</p>
                        </div>
                    @endif
                </div>

                <!-- Riwayat Pembayaran (Jika Ada) -->
                @if($rental->payments->isNotEmpty())
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                        <div class="p-5 border-b border-slate-100">
                            <h3 class="font-bold text-slate-800 text-base">Riwayat Pembayaran Kasir</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-semibold">
                                    <tr>
                                        <th class="px-5 py-3">Kode Bayar</th>
                                        <th class="px-5 py-3">Metode</th>
                                        <th class="px-5 py-3">Jumlah</th>
                                        <th class="px-5 py-3">Waktu Bayar</th>
                                        <th class="px-5 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($rental->payments as $payment)
                                        <tr>
                                            <td class="px-5 py-3 font-mono font-semibold text-slate-800">{{ $payment->payment_code }}</td>
                                            <td class="px-5 py-3 text-xs font-semibold">{{ $payment->payment_method_label }}</td>
                                            <td class="px-5 py-3 font-bold text-slate-800">{{ $payment->formatted_amount }}</td>
                                            <td class="px-5 py-3 text-xs">{{ $payment->payment_date->translatedFormat('d M Y, H:i') }} WIB</td>
                                            <td class="px-5 py-3 text-right">
                                                <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-800">
                                                    Struk PDF →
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

            <!-- Kolom Kanan: Rincian Finansial & Tagihan (1 Kolom) -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <h3 class="font-bold text-slate-800 text-base border-b border-slate-100 pb-3">Ringkasan Tagihan</h3>

                    <div class="space-y-3 mt-4 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Harga Paket ({{ $rental->package->duration_hours }} Jam)</span>
                            <span class="font-semibold text-slate-800">{{ $rental->formatted_package_price }}</span>
                        </div>

                        @if($rental->discount > 0)
                            <div class="flex justify-between text-emerald-600">
                                <span>Diskon</span>
                                <span class="font-semibold">- {{ $rental->formatted_discount }}</span>
                            </div>
                        @endif

                        @if($rental->penalty_amount > 0)
                            <div class="flex justify-between text-rose-600">
                                <span>Denda Keterlambatan</span>
                                <span class="font-semibold">+ {{ $rental->formatted_penalty }}</span>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                            <span class="font-bold text-slate-800 text-base">Total Tagihan</span>
                            <span class="font-black text-xl text-indigo-600">{{ $rental->formatted_total_amount }}</span>
                        </div>

                        <div class="pt-2">
                            @if($rental->is_paid)
                                <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-center">
                                    <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">Status: LUNAS</span>
                                    <span class="text-xs text-emerald-600">Pembayaran telah dikonfirmasi kasir</span>
                                </div>
                            @else
                                <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-center">
                                    <span class="text-xs font-bold text-amber-700 uppercase tracking-wider block">Status: BELUM LUNAS</span>
                                    <span class="text-xs text-amber-600">Bayar di kasir saat tiba di rental</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Informasi Bantuan & CS -->
                <div class="bg-slate-900 text-white rounded-xl p-5 shadow-xs text-xs space-y-2">
                    <h4 class="font-bold text-sm text-slate-200">Perlu Bantuan atau Reschedule?</h4>
                    <p class="text-slate-400 leading-relaxed">
                        Jika Anda ingin mengubah jam sewa atau memiliki kendala, silakan hubungi kasir PlayRent atau hubungi nomor layanan WhatsApp kami.
                    </p>
                </div>
            </div>
        </div>

        <!-- Modal Batalkan Booking (Alpine.js) -->
        <div x-show="showCancelModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showCancelModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="showCancelModal = false"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="showCancelModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form method="POST" action="{{ route('customer.bookings.cancel', $rental) }}">
                        @csrf
                        <div class="bg-white px-6 pt-6 pb-4">
                            <div class="sm:flex sm:items-start gap-4">
                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-rose-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:text-left flex-1">
                                    <h3 class="text-lg font-bold text-slate-900" id="modal-title">
                                        Batalkan Pesanan Booking Ini?
                                    </h3>
                                    <p class="text-sm text-slate-500 mt-1">
                                        Unit konsol <strong class="text-slate-800">{{ $rental->unit->name }}</strong> akan dilepaskan kembali agar pelanggan lain dapat memesannya.
                                    </p>

                                    <div class="mt-4">
                                        <label for="cancellation_reason" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Alasan Pembatalan *
                                        </label>
                                        <textarea id="cancellation_reason" name="cancellation_reason" rows="3" class="w-full text-sm border-slate-300 rounded-lg focus:ring-rose-500 focus:border-rose-500" placeholder="Contoh: Ada keperluan mendadak / ganti jadwal bermain..." required minlength="5"></textarea>
                                        <p class="text-xs text-slate-400 mt-1">Minimal 5 karakter alasan pembatalan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2">
                            <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-lg shadow-xs transition">
                                Ya, Batalkan Booking
                            </button>
                            <button type="button" @click="showCancelModal = false" class="w-full sm:w-auto px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-sm font-medium rounded-lg transition">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
