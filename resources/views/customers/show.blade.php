<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('customers.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                        Detail Profil Pelanggan
                    </h2>
                    <p class="text-sm text-espresso-500 mt-0.5">
                        Informasi lengkap akun dan riwayat aktivitas pelanggan PlayRent.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @can('customers.edit')
                    <a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center px-4 py-2 bg-coral-500 hover:bg-coral-600 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Pelanggan
                    </a>
                @endcan

                @can('customers.delete')
                    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-customer-deletion-{{ $customer->id }}')" class="inline-flex items-center px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-medium text-sm rounded-lg transition">
                        <svg class="w-4 h-4 me-1.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus
                    </button>

                    <x-modal name="confirm-customer-deletion-{{ $customer->id }}" focusable>
                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="p-6">
                            @csrf
                            @method('DELETE')

                            <h3 class="text-lg font-bold text-espresso-900">
                                Konfirmasi Hapus Data Pelanggan
                            </h3>

                            <p class="mt-2 text-sm text-espresso-700">
                                Apakah Anda yakin ingin menghapus pelanggan <strong>{{ $customer->name }}</strong> (Kode: <code>{{ $customer->code }}</code>)? Tindakan ini tidak dapat dibatalkan.
                            </p>

                            <div class="mt-6 flex justify-end gap-3">
                                <x-secondary-button x-on:click="$dispatch('close')">
                                    Batal
                                </x-secondary-button>

                                <x-danger-button>
                                    Ya, Hapus Pelanggan
                                </x-danger-button>
                            </div>
                        </form>
                    </x-modal>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl">
        <!-- Kartu Profil Utama -->
        <div class="pr-panel overflow-hidden pr-enter">
            <!-- Header Kartu Profil -->
            <div class="p-6 border-b border-[#E8D9C5] bg-[#FFF8EE]/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-full bg-coral-100 text-coral-700 flex items-center justify-center font-bold text-xl uppercase ring-4 ring-indigo-50">
                        {{ substr($customer->name, 0, 2) }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-xl font-bold text-espresso-900">{{ $customer->name }}</h3>
                            <span class="font-mono text-xs font-semibold bg-slate-200 text-espresso-900 px-2 py-0.5 rounded">
                                {{ $customer->code }}
                            </span>
                        </div>
                        <div class="mt-1 flex items-center gap-2">
                            @if($customer->user_id)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-coral-700 border border-indigo-200">
                                    <svg class="w-3.5 h-3.5 me-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Akun Web Terdaftar
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Pelanggan Walk-in
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($customer->whatsapp_url)
                    <div>
                        <a href="{{ $customer->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-medium text-sm rounded-lg shadow-xs transition">
                            <svg class="w-4 h-4 me-2 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                            Hubungi WhatsApp
                        </a>
                    </div>
                @endif
            </div>

            <!-- Detail Kolom -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-espresso-500 mb-3">Kontak & Identitas</h4>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-[#EFE2D0] pb-2">
                            <dt class="text-espresso-500">Nomor Telepon / HP</dt>
                            <dd class="font-semibold text-espresso-900">{{ $customer->phone }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-[#EFE2D0] pb-2">
                            <dt class="text-espresso-500">Jenis Identitas</dt>
                            <dd class="font-medium text-espresso-900">
                                <span class="px-2 py-0.5 bg-[#F7EDE0] text-espresso-800 rounded text-xs font-semibold">
                                    {{ $customer->identity_type_label }}
                                </span>
                            </dd>
                        </div>
                        <div class="flex justify-between border-b border-[#EFE2D0] pb-2">
                            <dt class="text-espresso-500">Nomor Identitas</dt>
                            <dd class="font-mono text-espresso-900 font-medium">{{ $customer->identity_number ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-[#EFE2D0] pb-2">
                            <dt class="text-espresso-500">Terdaftar Sejak</dt>
                            <dd class="text-espresso-800">{{ $customer->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-espresso-500 mb-3">Integrasi Akun & Sistem</h4>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-[#EFE2D0] pb-2">
                            <dt class="text-espresso-500">Status Akun Login</dt>
                            <dd class="font-medium text-espresso-900">
                                @if($customer->user)
                                    <span class="text-emerald-600 font-semibold flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Aktif (ID: #{{ $customer->user->id }})
                                    </span>
                                @else
                                    <span class="text-espresso-500">Tidak ada akun login</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between border-b border-[#EFE2D0] pb-2">
                            <dt class="text-espresso-500">Alamat Email Login</dt>
                            <dd class="text-espresso-800">{{ $customer->user->email ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-[#EFE2D0] pb-2">
                            <dt class="text-espresso-500">Pembaruan Terakhir</dt>
                            <dd class="text-espresso-800">{{ $customer->updated_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Alamat & Catatan -->
                <div class="md:col-span-2 pt-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-espresso-500 mb-2">Alamat Domisili</h4>
                    <div class="p-3.5 bg-[#FFF8EE] rounded-lg text-sm text-espresso-800 border border-[#EFE2D0] leading-relaxed">
                        {{ $customer->address ?: 'Tidak ada alamat tercatat untuk pelanggan ini.' }}
                    </div>
                </div>

                @if($customer->notes)
                    <div class="md:col-span-2">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-espresso-500 mb-2">Catatan Khusus</h4>
                        <div class="p-3.5 bg-amber-50 rounded-lg text-sm text-amber-900 border border-amber-100 leading-relaxed">
                            {{ $customer->notes }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Riwayat Transaksi Rental (Persiapan Fase Transaksi Rental) -->
        <div class="pr-panel p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-lg text-espresso-900">Riwayat Transaksi Rental</h3>
                    <p class="text-xs text-espresso-500">Catatan rental PlayStation yang pernah dilakukan oleh pelanggan ini.</p>
                </div>
            </div>

            <div class="p-8 text-center bg-[#FFF8EE] rounded-lg border border-dashed border-[#E8D9C5]">
                <svg class="w-10 h-10 text-espresso-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-sm font-semibold text-espresso-800">Belum Ada Riwayat Transaksi Sewa</p>
                <p class="text-xs text-espresso-500 mt-1">Transaksi rental untuk pelanggan ini akan tercatat secara otomatis pada modul Transaksi Rental.</p>
            </div>
        </div>
    </div>
</x-app-layout>
