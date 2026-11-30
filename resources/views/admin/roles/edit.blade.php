<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.roles.index') }}" class="p-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-espresso-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-display font-extrabold text-2xl sm:text-3xl text-espresso-900 leading-tight">
                    Edit Peran & Hak Akses: <span class="font-mono text-coral-600 uppercase">{{ $role->name }}</span>
                </h2>
                <p class="text-sm text-espresso-500 mt-0.5">
                    Ubah konfigurasi izin operasional (*permissions*) per peran secara langsung melalui antarmuka web.
                </p>
            </div>
        </div>
    </x-slot>

    @php
        $isSystem = in_array($role->name, ['admin', 'kasir', 'pelanggan']);
    @endphp

    <div class="max-w-5xl">
        <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Form Nama Peran -->
            <div class="pr-panel p-6 md:p-8">
                <div class="max-w-md">
                    <x-input-label for="name" value="Nama Peran (Role Name) *" />
                    <x-text-input id="name" name="name" type="text"
                        class="mt-1 block w-full font-mono lowercase {{ $isSystem ? 'bg-slate-100 text-espresso-500 cursor-not-allowed' : '' }}"
                        :value="old('name', $role->name)"
                        :readonly="$isSystem"
                        required />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />

                    @if($isSystem)
                        <p class="text-xs text-amber-600 mt-1.5 font-medium flex items-center gap-1">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            Nama peran sistem bawaan dikunci demi stabilitas aplikasi, namun Anda tetap dapat menyesuaikan hak akses permissions di bawah.
                        </p>
                    @endif
                </div>
            </div>

            <!-- Konfigurasi Hak Akses Per Kategori (Checkboxes) -->
            <div class="pr-panel p-6 md:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-[#EFE2D0] gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-espresso-900">Pengaturan Hak Akses (Permissions Checklist)</h3>
                        <p class="text-xs text-espresso-500 mt-0.5">Centang atau hapus centang hak akses untuk peran <strong>{{ $role->name }}</strong>.</p>
                    </div>

                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="toggleAllPermissions(true)" class="text-xs px-3 py-1.5 bg-[#FFF6EA] hover:bg-[#F7E8D4] text-espresso-800 border border-[#DFC9AE] font-medium rounded-md transition">
                            Pilih Semua
                        </button>
                        <button type="button" onclick="toggleAllPermissions(false)" class="text-xs px-3 py-1.5 bg-[#FFF6EA] hover:bg-[#F7E8D4] text-espresso-800 border border-[#DFC9AE] font-medium rounded-md transition">
                            Kosongkan Semua
                        </button>
                    </div>
                </div>

                <div class="mt-6 space-y-6">
                    @foreach($groupedPermissions as $groupTitle => $permissions)
                        <div class="p-4 rounded-xl border border-[#EFE2D0] bg-[#FFF8EE]/50">
                            <div class="flex items-center justify-between mb-3 border-b border-[#E8D9C5]/60 pb-2">
                                <h4 class="font-bold text-sm text-espresso-900 flex items-center space-x-2">
                                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                                    <span>{{ $groupTitle }}</span>
                                </h4>
                                <span class="text-xs text-espresso-500 font-medium">({{ count($permissions) }} izin)</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($permissions as $permissionKey => $description)
                                    @php
                                        $isChecked = in_array($permissionKey, old('permissions', $rolePermissions));
                                    @endphp
                                    <label class="flex items-start space-x-3 p-2.5 rounded-lg bg-white border border-[#E8D9C5]/80 hover:border-indigo-300 hover:bg-indigo-50/20 cursor-pointer transition">
                                        <input type="checkbox" name="permissions[]" value="{{ $permissionKey }}"
                                            {{ $isChecked ? 'checked' : '' }}
                                            class="permission-checkbox mt-0.5 rounded border-[#DFC9AE] text-coral-600 focus:ring-indigo-500">
                                        <div class="text-xs">
                                            <span class="font-mono font-semibold text-espresso-900">{{ $permissionKey }}</span>
                                            <p class="text-espresso-500 text-[11px] mt-0.5">{{ $description }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-[#EFE2D0] mt-6">
                    <a href="{{ route('admin.roles.index') }}" class="px-4 py-2.5 text-sm font-medium text-espresso-800 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition">
                        Simpan Perubahan Hak Akses
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleAllPermissions(checked) {
            document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = checked);
        }
    </script>
</x-app-layout>
