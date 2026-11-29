<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('rentals.show', $rental) }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-600 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Ubah Data Transaksi: {{ $rental->rental_code }}
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    Perbarui potongan diskon atau catatan untuk sewa berstatus Dipesan (Booking).
                </p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 md:p-8">
            <!-- Rincian Non-Editable Info -->
            <div class="mb-6 p-4 rounded-lg bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-400 font-semibold uppercase">Unit Konsol</span>
                    <p class="text-sm font-bold text-slate-800 mt-0.5">[{{ $rental->unit->type }}] {{ $rental->unit->name }}</p>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase">Pelanggan</span>
                    <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $rental->customer->name }}</p>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase">Paket Sewa</span>
                    <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $rental->package->name }} ({{ $rental->package->duration_hours }} Jam)</p>
                </div>
                <div>
                    <span class="text-slate-400 font-semibold uppercase">Jadwal Mulai</span>
                    <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $rental->start_time->translatedFormat('d M Y, H:i') }} WIB</p>
                </div>
            </div>

            <form method="POST" action="{{ route('rentals.update', $rental) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Potongan Diskon -->
                <div>
                    <x-input-label for="discount" value="Potongan Diskon (Rp)" />
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 font-semibold text-sm">
                            Rp
                        </div>
                        <x-text-input id="discount" name="discount" type="number" min="0" class="pl-10 block w-full" :value="old('discount', $rental->discount)" />
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('discount')" />
                    <p class="text-xs text-slate-400 mt-1">Total tagihan akan dihitung ulang secara otomatis berdasarkan harga paket dikurangi diskon.</p>
                </div>

                <!-- Catatan Transaksi -->
                <div>
                    <x-input-label for="notes" value="Catatan Transaksi" />
                    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-slate-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes', $rental->notes) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('rentals.show', $rental) }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-xs transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
