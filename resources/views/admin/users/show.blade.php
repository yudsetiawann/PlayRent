<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.users.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                        Detail Pengguna: {{ $user->name }}
                    </h2>
                    <p class="text-sm text-espresso-500 mt-0.5">
                        Informasi lengkap akun, kontak, peran, dan daftar seluruh hak akses (*permissions*).
                    </p>
                </div>
            </div>
            @can('users.edit')
                <div>
                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-medium text-sm rounded-lg shadow-xs transition">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Pengguna
                    </a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl">
        <!-- Kartu Identitas Pengguna -->
        <div class="pr-panel p-6 md:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-6 border-b border-[#EFE2D0]">
                <div class="flex items-center space-x-5">
                    <div class="w-16 h-16 rounded-full bg-coral-100 text-coral-700 font-bold text-2xl flex items-center justify-center shrink-0">
                        {{ substr($user->name, 0, 2) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-espresso-900">{{ $user->name }}</h3>
                        <p class="text-sm text-espresso-500">{{ $user->email }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            @foreach($user->roles as $role)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                    @if($role->name === 'admin') bg-purple-100 text-purple-800 border border-purple-200
                                    @elseif($role->name === 'kasir') bg-blue-100 text-blue-800 border border-blue-200
                                    @else bg-emerald-100 text-emerald-800 border border-emerald-200 @endif">
                                    {{ ucfirst($role->name) }}
                                </span>
                            @endforeach

                            @if($user->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Akun Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                    Non-aktif (Diblokir)
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="text-xs text-espresso-500 space-y-1 md:text-right">
                    <div>Terdaftar Pada: <span class="font-medium text-espresso-800">{{ $user->created_at->translatedFormat('d F Y - H:i') }} WIB</span></div>
                    <div>Terakhir Diperbarui: <span class="font-medium text-espresso-800">{{ $user->updated_at->translatedFormat('d F Y - H:i') }} WIB</span></div>
                </div>
            </div>

            <!-- Detail Informasi Kontak & Pelanggan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6">
                <div>
                    <span class="text-xs font-medium text-espresso-500 uppercase tracking-wider">Nomor Telepon / WA</span>
                    <p class="text-sm font-semibold text-espresso-900 mt-1">{{ $user->phone ?? 'Tidak dicatat' }}</p>
                </div>

                <div>
                    <span class="text-xs font-medium text-espresso-500 uppercase tracking-wider">Verifikasi Email</span>
                    <p class="text-sm font-semibold text-espresso-900 mt-1">
                        @if($user->email_verified_at)
                            <span class="text-emerald-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Terverifikasi ({{ $user->email_verified_at->format('d/m/Y') }})
                            </span>
                        @else
                            <span class="text-espresso-500">Belum diverifikasi</span>
                        @endif
                    </p>
                </div>

                <div>
                    <span class="text-xs font-medium text-espresso-500 uppercase tracking-wider">Profil Pelanggan Terkait</span>
                    <p class="text-sm font-semibold text-espresso-900 mt-1">
                        @if($user->customer)
                            <span class="font-mono text-coral-600 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100">
                                {{ $user->customer->code }}
                            </span>
                        @else
                            <span class="text-espresso-500 italic">Bukan akun pelanggan</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Daftar Hak Akses (Permissions) Yang Dimiliki -->
        <div class="pr-panel p-6 md:p-8">
            <div class="flex items-center justify-between pb-4 border-b border-[#EFE2D0]">
                <div>
                    <h3 class="text-lg font-bold text-espresso-900">Hak Akses Efektif (Permissions)</h3>
                    <p class="text-xs text-espresso-500 mt-0.5">Daftar izin operasional yang diwarisi dari peran yang aktif.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-[#F7EDE0] text-espresso-800 rounded-full">
                    Total: {{ $user->getAllPermissions()->count() }} Hak Akses
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2 pt-4">
                @forelse($user->getAllPermissions() as $permission)
                    <div class="flex items-center space-x-2 text-xs p-2 rounded-lg bg-[#FFF8EE] border border-[#EFE2D0] text-espresso-800 font-mono">
                        <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="truncate">{{ $permission->name }}</span>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-6 text-sm text-espresso-500 italic">
                        Pengguna ini belum memiliki hak akses operasional apa pun.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
