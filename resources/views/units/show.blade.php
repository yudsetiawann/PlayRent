<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('units.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        Spesifikasi Unit: {{ $unit->code }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-0.5">
                        {{ $unit->name }} ({{ $unit->type }})
                    </p>
                </div>
            </div>

            <div class="flex items-center space-x-2">
                @can('units.status.update')
                    @if($unit->status === 'available')
                        <form method="POST" action="{{ route('units.status.update', $unit) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="maintenance">
                            <button type="submit" class="text-xs px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold rounded-lg border border-rose-200 transition">
                                Set ke Perawatan
                            </button>
                        </form>
                    @elseif($unit->status === 'maintenance')
                        <form method="POST" action="{{ route('units.status.update', $unit) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="available">
                            <button type="submit" class="text-xs px-3 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg border border-emerald-200 transition">
                                Set Siap Digunakan
                            </button>
                        </form>
                    @endif
                @endcan

                @can('units.edit')
                    <a href="{{ route('units.edit', $unit) }}" class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Konsol
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl space-y-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <!-- Foto Konsol -->
                <div class="h-72 md:h-full bg-slate-100 flex items-center justify-center p-4 relative">
                    @if($unit->photo_url)
                        <img src="{{ $unit->photo_url }}" alt="{{ $unit->name }}" class="w-full h-full object-cover rounded-lg shadow-xs">
                    @else
                        <div class="text-slate-300 flex flex-col items-center">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7 6a4 4 0 0 0-4 4v4a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4v-4a4 4 0 0 0-4-4H7zm3 4.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm6.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zM8.5 14.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm7 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                            </svg>
                            <span class="text-xs font-medium text-slate-400 mt-2">Belum ada foto yang diunggah</span>
                        </div>
                    @endif
                </div>

                <!-- Spesifikasi Teknis -->
                <div class="p-6 md:p-8 flex flex-col justify-between space-y-6">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-extrabold border {{ $unit->type_badge_class }}">
                                {{ $unit->type }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $unit->status_badge_class }}">
                                {{ $unit->status_label }}
                            </span>
                        </div>

                        <h3 class="text-2xl font-bold text-slate-900 leading-snug">{{ $unit->name }}</h3>
                        <p class="font-mono text-sm text-indigo-600 mt-1 font-semibold">KODE: {{ $unit->code }}</p>

                        <div class="mt-6 space-y-3 text-sm border-t border-slate-100 pt-4">
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-500">Nomor Seri (Serial No)</span>
                                <span class="font-mono font-medium text-slate-800">{{ $unit->serial_number ?: 'Tidak dicatat' }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-500">Status Operasional</span>
                                <span class="font-semibold text-slate-800">{{ $unit->status_label }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-50">
                                <span class="text-slate-500">Tanggal Ditambahkan</span>
                                <span class="text-slate-700">{{ $unit->created_at->translatedFormat('d F Y') }}</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-slate-500">Terakhir Diperbarui</span>
                                <span class="text-slate-700">{{ $unit->updated_at->translatedFormat('d F Y - H:i') }} WIB</span>
                            </div>
                        </div>

                        <!-- Kelengkapan Deskripsi -->
                        <div class="mt-6 pt-4 border-t border-slate-100">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Catatan Kelengkapan & Fasilitas</h4>
                            <p class="text-sm text-slate-600 leading-relaxed bg-slate-50 p-3 rounded-lg border border-slate-100">
                                {{ $unit->description ?: 'Tidak ada catatan fasilitas tambahan.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
