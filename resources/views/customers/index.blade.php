<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Data Pelanggan</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Data Master"
            title="Data Pelanggan"
            description="Kelola data pelanggan rental PlayStation, baik pelanggan walk-in maupun yang mendaftar melalui website."
        >
            <x-slot name="actions">
                @can('customers.create')
                    <x-button variant="primary" size="sm" :href="route('customers.create')">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Pelanggan Walk-in
                    </x-button>
                @endcan
            </x-slot>
        </x-page-header>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-stat-card label="Total Pelanggan Terdaftar" :value="$stats['total']" icon="users" tone="neutral" />
            <x-stat-card label="Pelanggan Walk-in (Kasir)" :value="$stats['walk_in']" icon="user" tone="warning" />
            <x-stat-card label="Akun Web Mandiri" :value="$stats['web']" icon="user" tone="accent" />
        </div>

        <x-card padding="sm">
            <form method="GET" action="{{ route('customers.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <x-input type="text" name="search" :value="request('search')" placeholder="Cari nama, kode pelanggan, no. HP, atau no. identitas..." class="pl-10" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </div>
                </div>
                <div class="w-full md:w-48">
                    <x-select name="identity_type">
                        <option value="">Semua Identitas</option>
                        <option value="ktp" {{ request('identity_type') === 'ktp' ? 'selected' : '' }}>KTP</option>
                        <option value="sim" {{ request('identity_type') === 'sim' ? 'selected' : '' }}>SIM</option>
                        <option value="kartu_pelajar" {{ request('identity_type') === 'kartu_pelajar' ? 'selected' : '' }}>Kartu Pelajar / Mahasiswa</option>
                        <option value="lainnya" {{ request('identity_type') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </x-select>
                </div>
                <div class="w-full md:w-48">
                    <x-select name="account_type">
                        <option value="">Semua Tipe Akun</option>
                        <option value="walk_in" {{ request('account_type') === 'walk_in' ? 'selected' : '' }}>Walk-in Saja</option>
                        <option value="web" {{ request('account_type') === 'web' ? 'selected' : '' }}>Terhubung Akun Web</option>
                    </x-select>
                </div>
                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="accent" size="md">Filter</x-button>
                    @if (request()->hasAny(['search', 'identity_type', 'account_type']))
                        <x-button variant="secondary" size="md" :href="route('customers.index')">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if ($customers->isEmpty())
            <x-empty-state title="Tidak ada data pelanggan ditemukan" description="Coba ubah filter pencarian atau daftarkan pelanggan baru.">
                @can('customers.create')
                    <x-button variant="primary" size="sm" :href="route('customers.create')">Tambah Pelanggan Baru</x-button>
                @endcan
            </x-empty-state>
        @else
            <x-table :headers="['Kode Pelanggan', 'Nama & Akun', 'Kontak / WhatsApp', 'Identitas', 'Alamat / Catatan', 'Aksi']">
                <x-slot name="mobile">
                    @foreach ($customers as $customer)
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-mono font-bold text-xs text-primary">{{ $customer->code }}</span>
                                <span class="text-xs text-muted">{{ $customer->identity_type_label }}</span>
                            </div>
                            <p class="font-bold text-ink">{{ $customer->name }}</p>
                            <p class="text-xs text-muted">{{ $customer->phone }}</p>
                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-line/60 text-xs font-semibold">
                                <a href="{{ route('customers.show', $customer) }}" class="text-ink hover:underline">Detail</a>
                                @can('customers.edit')
                                    <a href="{{ route('customers.edit', $customer) }}" class="text-accent hover:underline">Edit</a>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </x-slot>

                @foreach ($customers as $customer)
                    <tr class="hover:bg-surface-2 transition-colors">
                        <td class="px-5 py-4 font-mono font-semibold text-ink whitespace-nowrap">{{ $customer->code }}</td>
                        <td class="px-5 py-4">
                            <div class="font-semibold text-ink">{{ $customer->name }}</div>
                            <div class="text-xs text-muted mt-0.5">
                                @if ($customer->user_id)
                                    Akun Web: {{ $customer->user->email ?? '-' }}
                                @else
                                    Walk-in (Offline)
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="font-medium text-ink">{{ $customer->phone }}</div>
                            @if ($customer->whatsapp_url)
                                <a href="{{ $customer->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-emerald-700 font-semibold hover:underline">Hubungi WhatsApp</a>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 rounded-sm text-xs font-semibold bg-surface-2 border border-line text-ink">{{ $customer->identity_type_label }}</span>
                            <div class="text-xs text-muted font-mono mt-1">{{ $customer->identity_number ?: '-' }}</div>
                        </td>
                        <td class="px-5 py-4 max-w-xs">
                            <div class="truncate text-ink" title="{{ $customer->address }}">{{ $customer->address ?: '-' }}</div>
                            @if ($customer->notes)
                                <div class="text-xs text-muted truncate mt-0.5">Catatan: {{ $customer->notes }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2 text-xs font-semibold">
                                <a href="{{ route('customers.show', $customer) }}" class="text-ink hover:underline">Detail</a>
                                @can('customers.edit')
                                    <a href="{{ route('customers.edit', $customer) }}" class="text-accent hover:underline">Edit</a>
                                @endcan
                                @can('customers.delete')
                                    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-customer-deletion-{{ $customer->id }}')" class="text-red-700 hover:underline">Hapus</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            @can('customers.delete')
                @foreach ($customers as $customer)
                    <x-modal name="confirm-customer-deletion-{{ $customer->id }}" focusable>
                        <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="p-6">
                            @csrf
                            @method('DELETE')
                            <h3 class="type-h3 text-ink">Konfirmasi Hapus Data Pelanggan</h3>
                            <p class="mt-2 text-sm text-muted">Apakah Anda yakin ingin menghapus pelanggan <strong>{{ $customer->name }}</strong> (Kode: <code>{{ $customer->code }}</code>)?</p>
                            <div class="mt-6 flex justify-end gap-2">
                                <x-secondary-button x-on:click="$dispatch('close')">Batal</x-secondary-button>
                                <x-danger-button>Ya, Hapus Pelanggan</x-danger-button>
                            </div>
                        </form>
                    </x-modal>
                @endforeach
            @endcan

            <x-pagination :paginator="$customers" />
        @endif
    </div>
</x-app-layout>
