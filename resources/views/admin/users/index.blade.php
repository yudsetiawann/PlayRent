<x-app-layout>
    <x-slot name="header">
        <span class="font-display font-bold text-base sm:text-lg text-ink">Manajemen Pengguna (User &amp; Staf)</span>
    </x-slot>

    <div class="space-y-6">
        <x-page-header
            eyebrow="Pengaturan Akun"
            title="Manajemen Pengguna (User &amp; Staf)"
            description="Kelola seluruh akun pengguna, staf kasir, pelanggan, dan administrator PlayRent."
        >
            <x-slot name="actions">
                @can('users.create')
                    <x-button variant="primary" size="sm" :href="route('admin.users.create')">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Pengguna Baru
                    </x-button>
                @endcan
            </x-slot>
        </x-page-header>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <x-stat-card label="Total Akun" :value="$stats['total']" icon="users" tone="neutral" />
            <x-stat-card label="Administrator" :value="$stats['admins']" icon="shield" tone="accent" />
            <x-stat-card label="Staf Kasir" :value="$stats['cashiers']" icon="user" tone="primary" />
            <x-stat-card label="Pelanggan Terdaftar" :value="$stats['customers']" icon="users" tone="success" />
        </div>

        <x-card padding="sm">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <x-input type="text" name="search" :value="request('search')" placeholder="Cari nama, email, atau no. telepon..." class="pl-10" />
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-muted">
                        <x-icon name="search" class="w-4 h-4" />
                    </div>
                </div>
                <div class="w-full md:w-48">
                    <x-select name="role">
                        <option value="">Semua Peran</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }}
                            </option>
                        @endforeach
                    </x-select>
                </div>
                <div class="w-full md:w-40">
                    <x-select name="status">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Non-aktif</option>
                    </x-select>
                </div>
                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="accent" size="md">Filter</x-button>
                    @if (request()->hasAny(['search', 'role', 'status']))
                        <x-button variant="secondary" size="md" :href="route('admin.users.index')">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        @if ($users->isEmpty())
            <x-empty-state title="Tidak ada pengguna ditemukan" description="Coba sesuaikan filter pencarian Anda." />
        @else
            <x-table :headers="['Nama & Kontak', 'Email', 'Peran (Role)', 'Status', 'Aksi']">
                <x-slot name="mobile">
                    @foreach ($users as $user)
                        <div class="p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-ink">{{ $user->name }}</span>
                                <x-badge :status="$user->is_active ? 'available' : 'cancelled'" :label="$user->is_active ? 'Aktif' : 'Non-aktif'" size="sm" />
                            </div>
                            <p class="text-xs text-muted">{{ $user->email }} &bull; {{ ucfirst($user->getRoleNames()->first() ?? '-') }}</p>
                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-line/60 text-xs font-semibold">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-ink hover:underline">Detail</a>
                                @can('users.edit')
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-accent hover:underline">Edit</a>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </x-slot>

                @foreach ($users as $user)
                    <tr class="hover:bg-surface-2 transition-colors">
                        <td class="px-5 py-4">
                            <div class="font-semibold text-ink">{{ $user->name }}</div>
                            <div class="text-xs text-muted">{{ $user->phone ?: '-' }}</div>
                        </td>
                        <td class="px-5 py-4 text-sm text-ink">{{ $user->email }}</td>
                        <td class="px-5 py-4">
                            @foreach ($user->getRoleNames() as $rName)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-2 border border-line text-ink">
                                    {{ ucfirst($rName) }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-5 py-4">
                            <x-badge :status="$user->is_active ? 'available' : 'cancelled'" :label="$user->is_active ? 'Aktif' : 'Non-aktif'" size="sm" />
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3 text-xs font-semibold">
                                <a href="{{ route('admin.users.show', $user) }}" class="text-ink hover:underline">Detail</a>
                                @can('users.edit')
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-accent hover:underline">Edit</a>
                                @endcan
                                @can('users.delete')
                                    @if (auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user {{ $user->name }}?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$users" />
        @endif
    </div>
</x-app-layout>
