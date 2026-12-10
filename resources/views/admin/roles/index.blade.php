<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Manajemen Peran &amp; Hak Akses (RBAC)</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Pengaturan Akses"
            title="Manajemen Peran &amp; Hak Akses (RBAC)"
            description="Atur peran pengguna dan konfigurasi izin operasional per peran secara dinamis."
        >
            <x-slot name="actions">
                @can('roles.create')
                    <x-button variant="primary" size="sm" :href="route('admin.roles.create')">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Peran Baru
                    </x-button>
                @endcan
            </x-slot>
        </x-page-header>

        <x-card padding="sm">
            <form method="GET" action="{{ route('admin.roles.index') }}" class="flex gap-3">
                <div class="flex-1 relative">
                    <x-input type="text" name="search" :value="request('search')" placeholder="Cari nama peran..." class="pl-10" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </div>
                </div>
                <x-button type="submit" variant="accent" size="md">Cari</x-button>
                @if (request('search'))
                    <x-button variant="secondary" size="md" :href="route('admin.roles.index')">Reset</x-button>
                @endif
            </form>
        </x-card>

        <x-table :headers="['Nama Peran (Role)', 'Tipe Peran', 'Total Pengguna', 'Jumlah Hak Akses', 'Aksi']">
            <x-slot name="mobile">
                @foreach ($roles as $role)
                    <div class="p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-mono font-bold uppercase text-ink">{{ $role->name }}</span>
                            <span class="text-xs text-muted">{{ $role->permissions_count }} Permissions</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>{{ $role->users_count }} Pengguna</span>
                            <div class="flex gap-3 font-semibold">
                                <a href="{{ route('admin.roles.show', $role) }}" class="text-ink hover:underline">Detail</a>
                                @can('roles.edit')
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="text-accent hover:underline">Edit</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </x-slot>

            @forelse ($roles as $role)
                @php $isSystem = in_array($role->name, ['admin', 'kasir', 'pelanggan']); @endphp
                <tr class="hover:bg-surface-2 transition-colors">
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-mono font-bold uppercase bg-surface-2 border border-line text-ink">
                            {{ $role->name }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold {{ $isSystem ? 'text-accent' : 'text-muted' }}">
                            {{ $isSystem ? 'Bawaan Sistem' : 'Kustom' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 font-semibold text-ink">{{ $role->users_count }} Pengguna</td>
                    <td class="px-5 py-4 text-xs text-muted">{{ $role->permissions_count }} Permissions</td>
                    <td class="px-5 py-4 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-3 text-xs font-semibold">
                            <a href="{{ route('admin.roles.show', $role) }}" class="text-ink hover:underline">Detail</a>
                            @can('roles.edit')
                                <a href="{{ route('admin.roles.edit', $role) }}" class="text-accent hover:underline">Edit</a>
                            @endcan
                            @can('roles.delete')
                                @if (!$isSystem)
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peran {{ $role->name }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-700 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-sm text-muted">Tidak ada peran ditemukan.</td>
                </tr>
            @endforelse
        </x-table>
    </div>
</x-app-layout>
