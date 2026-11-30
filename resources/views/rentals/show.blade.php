<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('rentals.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                            {{ $rental->rental_code }}
                        </h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $rental->status_badge_class }}">
                            {{ $rental->status_label }}
                        </span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border {{ $rental->payment_status_badge_class }}">
                            {{ $rental->payment_status_label }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Dibuat pada {{ $rental->created_at->translatedFormat('d F Y, H:i') }} WIB oleh <strong>{{ $rental->cashier->name ?? 'Sistem' }}</strong>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($rental->status === 'booked')
                    <a href="{{ route('rentals.edit', $rental) }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm rounded-lg transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Ubah Catatan / Diskon
                    </a>
                @endif

                @can('rentals.delete')
                    @if(in_array($rental->status, ['booked', 'cancelled']))
                        <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-rental-deletion-{{ $rental->id }}')" class="inline-flex items-center px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-medium text-sm rounded-lg transition">
                            <svg class="w-4 h-4 me-1.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus
                        </button>

                        <x-modal name="confirm-rental-deletion-{{ $rental->id }}" focusable>
                            <form method="POST" action="{{ route('rentals.destroy', $rental) }}" class="p-6">
                                @csrf
                                @method('DELETE')

                                <h3 class="text-lg font-bold text-slate-900">
                                    Konfirmasi Hapus Transaksi Rental
                                </h3>

                                <p class="mt-2 text-sm text-slate-600">
                                    Apakah Anda yakin ingin menghapus transaksi <strong>{{ $rental->rental_code }}</strong>? Tindakan ini tidak dapat dibatalkan.
                                </p>

                                <div class="mt-6 flex justify-end gap-3">
                                    <x-secondary-button x-on:click="$dispatch('close')">
                                        Batal
                                    </x-secondary-button>

                                    <x-danger-button>
                                        Ya, Hapus Transaksi
                                    </x-danger-button>
                                </div>
                            </form>
                        </x-modal>
                    @endif
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-6xl">
        <!-- Panel Kontrol Operasional Sesi Sewa -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        Panel Kontrol Operasional Kasir
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Kelola alur status sesi bermain pelanggan (Mulai, Perpanjang Jam, Selesaikan, atau Batalkan).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    {{-- 1. Aksi untuk Rental Status BOOKED --}}
                    @if($rental->status === 'booked')
                        @can('rentals.start')
                            <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-start-rental')" class="inline-flex items-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Mulai Bermain Sekarang
                            </button>
                        @endcan

                        @can('rentals.cancel')
                            <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-cancel-rental')" class="inline-flex items-center px-3.5 py-2.5 bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-700 font-medium text-sm rounded-lg border border-slate-200 transition">
                                <svg class="w-4 h-4 me-1.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Batalkan Sewa
                            </button>
                        @endcan
                    @endif

                    {{-- 2. Aksi untuk Rental Status IN_PROGRESS --}}
                    @if($rental->status === 'in_progress')
                        @can('rentals.extend')
                            <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-extend-rental')" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                + Perpanjang Waktu
                            </button>
                        @endcan

                        @can('rentals.finish')
                            <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-finish-rental')" class="inline-flex items-center px-4 py-2.5 bg-slate-900 hover:bg-black text-white font-semibold text-sm rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4 me-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Selesaikan Sesi Bermain
                            </button>
                        @endcan

                        @can('rentals.cancel')
                            <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'modal-cancel-rental')" class="inline-flex items-center px-3 py-2.5 text-rose-600 hover:bg-rose-50 font-medium text-xs rounded-lg transition">
                                Batalkan Sesi
                            </button>
                        @endcan
                    @endif

                    {{-- 3. Info Status COMPLETED / CANCELLED --}}
                    @if($rental->status === 'completed')
                        <div class="inline-flex items-center px-3.5 py-2 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-semibold">
                            <svg class="w-4 h-4 me-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Sesi Selesai pada {{ $rental->actual_end_time?->translatedFormat('H:i') }} WIB
                        </div>
                    @endif

                    @if($rental->status === 'cancelled')
                        <div class="inline-flex items-center px-3.5 py-2 rounded-lg bg-rose-50 text-rose-800 border border-rose-200 text-xs font-semibold">
                            <svg class="w-4 h-4 me-1.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Transaksi Dibatalkan
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Grid Informasi Transaksi -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri & Tengah: Detail Konsol, Waktu, & Pelanggan -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Kartu Konsol & Paket -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <h3 class="font-bold text-base text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Unit Konsol PlayStation & Skema Paket
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 font-medium uppercase">Unit PlayStation</span>
                            <div class="font-bold text-lg text-slate-800 mt-0.5 flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-xs font-extrabold uppercase
                                    @if($rental->unit->type === 'PS5') bg-indigo-100 text-indigo-700
                                    @elseif($rental->unit->type === 'PS4') bg-sky-100 text-sky-700
                                    @else bg-slate-200 text-slate-700 @endif">
                                    {{ $rental->unit->type }}
                                </span>
                                {{ $rental->unit->name }}
                            </div>
                            <div class="text-xs text-slate-500 font-mono mt-1">Kode: {{ $rental->unit->code }}</div>
                        </div>

                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="text-xs text-slate-400 font-medium uppercase">Paket Tarif Dipilih</span>
                            <div class="font-bold text-lg text-slate-800 mt-0.5">
                                {{ $rental->package->name }}
                            </div>
                            <div class="text-xs text-slate-500 mt-1">
                                Durasi Pokok: <strong>{{ $rental->package->duration_hours }} Jam</strong> — Denda Telat: {{ $rental->package->formatted_penalty }}/jam
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu Jadwal Waktu Sesi Bermain -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <h3 class="font-bold text-base text-slate-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Jadwal Waktu Sesi Bermain
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-3.5 bg-indigo-50/50 rounded-lg border border-indigo-100">
                            <span class="text-xs text-indigo-600 font-medium uppercase">Waktu Mulai</span>
                            <div class="text-base font-bold text-slate-900 mt-1">
                                {{ $rental->start_time->translatedFormat('H:i') }} WIB
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $rental->start_time->translatedFormat('d M Y') }}
                            </div>
                        </div>

                        <div class="p-3.5 bg-indigo-50/50 rounded-lg border border-indigo-100">
                            <span class="text-xs text-indigo-600 font-medium uppercase">Rencana Selesai</span>
                            <div class="text-base font-bold text-slate-900 mt-1">
                                {{ $rental->planned_end_time->translatedFormat('H:i') }} WIB
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $rental->planned_end_time->translatedFormat('d M Y') }}
                            </div>
                        </div>

                        <div class="p-3.5 bg-slate-50 rounded-lg border border-slate-100">
                            <span class="text-xs text-slate-500 font-medium uppercase">Aktual Selesai</span>
                            <div class="text-base font-bold text-slate-800 mt-1">
                                @if($rental->actual_end_time)
                                    {{ $rental->actual_end_time->translatedFormat('H:i') }} WIB
                                @else
                                    <span class="text-slate-400 font-normal italic">Belum selesai</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-400 mt-0.5">
                                {{ $rental->actual_end_time ? $rental->actual_end_time->translatedFormat('d M Y') : 'Sesi aktif / menunggu' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu Informasi Pelanggan -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Data Pelanggan Penyewa
                        </h3>
                        <a href="{{ route('customers.show', $rental->customer) }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold transition">
                            Lihat Profil Lengkap →
                        </a>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-lg bg-slate-50 border border-slate-100">
                        <div>
                            <div class="font-bold text-base text-slate-800">{{ $rental->customer->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">Kode: <code>{{ $rental->customer->code }}</code> | Identitas: {{ $rental->customer->identity_type_label }} ({{ $rental->customer->identity_number ?: '-' }})</div>
                            <div class="text-sm text-slate-700 font-medium mt-1">{{ $rental->customer->phone }}</div>
                        </div>

                        @if($rental->customer->whatsapp_url)
                            <div>
                                <a href="{{ $rental->customer->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-xs rounded-lg transition shadow-xs">
                                    <svg class="w-3.5 h-3.5 me-1.5 fill-current" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                    WhatsApp
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Rincian Keuangan & Biaya -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <h3 class="font-bold text-base text-slate-900 mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                        <span>Rincian Biaya Sewa</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-2xs font-bold border {{ $rental->payment_status_badge_class }}">
                            {{ $rental->payment_status_label }}
                        </span>
                    </h3>

                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <dt>Tarif Pokok Paket ({{ $rental->package->duration_hours }} Jam)</dt>
                            <dd class="font-semibold text-slate-900">{{ $rental->formatted_package_price }}</dd>
                        </div>

                        @if($rental->additional_hours > 0)
                            <div class="flex justify-between text-indigo-600">
                                <dt>Tambahan Jam (+{{ $rental->additional_hours }} Jam)</dt>
                                <dd class="font-semibold">+{{ $rental->formatted_additional_fee }}</dd>
                            </div>
                        @endif

                        @if($rental->penalty_fee > 0)
                            <div class="flex justify-between text-rose-600">
                                <dt>Denda Telat ({{ $rental->overdue_minutes }} menit)</dt>
                                <dd class="font-bold">+{{ $rental->formatted_penalty_fee }}</dd>
                            </div>
                        @endif

                        @if($rental->discount > 0)
                            <div class="flex justify-between text-emerald-600">
                                <dt>Potongan Diskon</dt>
                                <dd class="font-semibold">-{{ $rental->formatted_discount }}</dd>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-slate-200 flex justify-between items-center">
                            <dt class="font-bold text-slate-900 text-base">Total Tagihan</dt>
                            <dd class="font-black text-indigo-700 text-xl">{{ $rental->formatted_total_amount }}</dd>
                        </div>
                    </dl>

                    @if($rental->notes)
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <span class="text-xs text-slate-400 font-semibold uppercase">Catatan Transaksi</span>
                            <p class="text-xs text-slate-600 mt-1 italic">{{ $rental->notes }}</p>
                        </div>
                    @endif

                    @if($rental->cancellation_reason)
                        <div class="mt-4 p-3 bg-rose-50 border border-rose-100 rounded-lg">
                            <span class="text-xs text-rose-800 font-bold uppercase">Alasan Pembatalan:</span>
                            <p class="text-xs text-rose-700 mt-1">{{ $rental->cancellation_reason }}</p>
                        </div>
                    @endif
                </div>

                <!-- Status Pembayaran & Riwayat Struk (Fase 10) -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                    <h3 class="font-bold text-base text-slate-900 mb-3 flex items-center justify-between">
                        <span>Riwayat Pembayaran</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-2xs font-bold border {{ $rental->payment_status_badge_class }}">
                            {{ $rental->payment_status_label }}
                        </span>
                    </h3>

                    @if($rental->payments->isNotEmpty())
                        <div class="space-y-3 mb-4">
                            @foreach($rental->payments as $pay)
                                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="font-mono font-bold text-slate-800">{{ $pay->payment_code }}</span>
                                        <span class="font-bold text-emerald-700">{{ $pay->formatted_amount }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-slate-500 mt-1">
                                        <span>{{ $pay->payment_method_label }}</span>
                                        <span>{{ $pay->payment_date->translatedFormat('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="mt-2.5 pt-2 border-t border-slate-200 flex justify-end">
                                        <a href="{{ route('payments.receipt', $pay) }}" target="_blank" class="inline-flex items-center text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition">
                                            <svg class="w-3.5 h-3.5 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            Cetak Struk PDF
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($rental->payment_status !== 'paid' && $rental->status !== 'cancelled')
                        <div class="mt-3">
                            <a href="{{ route('payments.create', $rental) }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Bayar Tagihan ({{ $rental->formatted_remaining_balance }})
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL 1: Konfirmasi Mulai Bermain (Start) --}}
    @if($rental->status === 'booked')
        <x-modal name="modal-start-rental" focusable>
            <form method="POST" action="{{ route('rentals.start', $rental) }}" class="p-6">
                @csrf
                <div class="flex items-center gap-3 text-emerald-600 mb-3">
                    <div class="p-2 rounded-full bg-emerald-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Mulai Sesi Bermain Sekarang?</h3>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed">
                    Pelanggan <strong>{{ $rental->customer->name }}</strong> telah hadir di rental. Waktu mulai akan dicatat saat ini juga, dan status unit <strong>{{ $rental->unit->name }}</strong> otomatis diubah menjadi <strong>Sedang Digunakan</strong>.
                </p>

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        Batal
                    </x-secondary-button>

                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                        Ya, Mulai Sesi Sekarang
                    </button>
                </div>
            </form>
        </x-modal>
    @endif

    {{-- MODAL 2: Selesaikan Sesi Sewa (Finish) --}}
    @if($rental->status === 'in_progress')
        <x-modal name="modal-finish-rental" focusable>
            <form method="POST" action="{{ route('rentals.finish', $rental) }}" class="p-6">
                @csrf
                <div class="flex items-center gap-3 text-slate-900 mb-3">
                    <div class="p-2 rounded-full bg-indigo-100 text-indigo-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Selesaikan Sesi Rental?</h3>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Sesi bermain untuk unit <strong>{{ $rental->unit->name }}</strong> akan diakhiri. Waktu pengembalian aktual akan dicatat sekarang, dan unit konsol akan dikembalikan ke status <strong>Tersedia</strong>.
                </p>

                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs space-y-1.5 text-slate-600">
                    <div class="flex justify-between">
                        <span>Waktu Rencana Selesai:</span>
                        <span class="font-bold text-slate-800">{{ $rental->planned_end_time->translatedFormat('H:i') }} WIB</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Batas Toleransi Bebas Denda:</span>
                        <span class="font-bold text-slate-800">{{ $rental->planned_end_time->copy()->addMinutes(10)->translatedFormat('H:i') }} WIB (10 Menit)</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Ketentuan Denda Telat:</span>
                        <span class="font-bold text-rose-600">{{ $rental->package->formatted_penalty }} / jam keterlambatan</span>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        Batal
                    </x-secondary-button>

                    <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-black text-white font-semibold text-sm rounded-lg shadow-xs transition">
                        Ya, Selesaikan Sesi
                    </button>
                </div>
            </form>
        </x-modal>

        {{-- MODAL 3: Perpanjang Waktu Sewa (Extend) --}}
        <x-modal name="modal-extend-rental" focusable>
            <form method="POST" action="{{ route('rentals.extend', $rental) }}" class="p-6">
                @csrf
                <div class="flex items-center gap-3 text-indigo-600 mb-3">
                    <div class="p-2 rounded-full bg-indigo-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Perpanjang Waktu Sewa</h3>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Tambahkan durasi bermain pada unit <strong>{{ $rental->unit->name }}</strong>. Sistem akan memeriksa jadwal agar tidak bertabrakan dengan antrean booking berikutnya.
                </p>

                <div class="space-y-4">
                    <div>
                        <x-input-label for="additional_hours" value="Berapa Jam Tambahan? *" />
                        <x-text-input id="additional_hours" name="additional_hours" type="number" min="1" max="12" class="mt-1 block w-full" :value="old('additional_hours', 1)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('additional_hours')" />
                    </div>

                    <div class="p-3 bg-indigo-50 border border-indigo-100 rounded-lg text-xs text-indigo-900 leading-relaxed">
                        Tarif perpanjangan dihitung proporsional dari harga paket pokok. Total tagihan akan bertambah secara otomatis.
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        Batal
                    </x-secondary-button>

                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg shadow-xs transition">
                        Konfirmasi Perpanjang
                    </button>
                </div>
            </form>
        </x-modal>
    @endif

    {{-- MODAL 4: Batalkan Transaksi Sewa (Cancel) --}}
    @if(in_array($rental->status, ['booked', 'in_progress']))
        <x-modal name="modal-cancel-rental" focusable>
            <form method="POST" action="{{ route('rentals.cancel', $rental) }}" class="p-6">
                @csrf
                <div class="flex items-center gap-3 text-rose-600 mb-3">
                    <div class="p-2 rounded-full bg-rose-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Batalkan Transaksi Sewa?</h3>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Apakah Anda yakin ingin membatalkan transaksi sewa <strong>{{ $rental->rental_code }}</strong>? Unit <strong>{{ $rental->unit->name }}</strong> akan dikembalikan ke status tersedia.
                </p>

                <div>
                    <x-input-label for="cancellation_reason" value="Alasan Pembatalan *" />
                    <textarea id="cancellation_reason" name="cancellation_reason" rows="3" class="mt-1 block w-full border-slate-300 rounded-lg text-sm focus:ring-rose-500 focus:border-rose-500" placeholder="Tuliskan alasan pembatalan sewa ini (minimal 5 karakter)..." required>{{ old('cancellation_reason') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('cancellation_reason')" />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        Tutup
                    </x-secondary-button>

                    <x-danger-button>
                        Ya, Batalkan Transaksi
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
