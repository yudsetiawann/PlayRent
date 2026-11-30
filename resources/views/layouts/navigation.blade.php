<nav x-data="{ open: false }" class="bg-[#FFFDF9]/92 border-b border-[#E8D9C5] sticky top-0 z-30 shadow-warm-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="flex items-center gap-2.5 group">
                        <x-application-logo class="w-9 h-9 transition-transform duration-200 group-hover:-rotate-3 group-hover:scale-105" />
                        <span class="font-display text-xl font-extrabold tracking-tight text-espresso-900">Play<span class="text-coral-500">Rent</span></span>
                    </a>
                </div>

                @auth
                    @php
                        $isStaff = auth()->user()->hasAnyRole(['admin', 'kasir']);
                        $canUnits = $isStaff && auth()->user()->can('units.view') && Route::has('units.index');
                        $canPackages = $isStaff && auth()->user()->can('packages.view') && Route::has('packages.index');
                        $canCustomers = $isStaff && auth()->user()->can('customers.view') && Route::has('customers.index');
                        $masterCount = ($canUnits ? 1 : 0) + ($canPackages ? 1 : 0) + ($canCustomers ? 1 : 0);
                        $masterActive = request()->routeIs(['units.*', 'packages.*', 'customers.*']);

                        $canUsers = $isStaff && auth()->user()->can('users.view') && Route::has('admin.users.index');
                        $canRoles = $isStaff && auth()->user()->can('roles.view') && Route::has('admin.roles.index');
                        $settingsCount = ($canUsers ? 1 : 0) + ($canRoles ? 1 : 0);
                        $settingsActive = request()->routeIs(['admin.users.*', 'admin.roles.*']);
                    @endphp
                @endauth

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-8 sm:flex items-center">
                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        @if ($isStaff)
                            {{-- Transaksi Rental (tautan) --}}
                            @if (auth()->user()->can('rentals.view') && Route::has('rentals.index'))
                                <x-nav-link :href="route('rentals.index')" :active="request()->routeIs('rentals.*')" class="whitespace-nowrap">
                                    {{ __('Transaksi Rental') }}
                                </x-nav-link>
                            @endif

                            {{-- Data Master (dropdown jika >1, tautan jika 1) --}}
                            @if ($masterCount > 1)
                                <x-nav-dropdown :active="$masterActive" :title="__('Data Master')">
                                    @if ($canUnits)
                                        <x-nav-dropdown-link :href="route('units.index')" :active="request()->routeIs('units.*')">
                                            {{ __('Unit Konsol') }}
                                        </x-nav-dropdown-link>
                                    @endif
                                    @if ($canPackages)
                                        <x-nav-dropdown-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                                            {{ __('Paket Tarif') }}
                                        </x-nav-dropdown-link>
                                    @endif
                                    @if ($canCustomers)
                                        <x-nav-dropdown-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
                                            {{ __('Pelanggan') }}
                                        </x-nav-dropdown-link>
                                    @endif
                                </x-nav-dropdown>
                            @elseif ($masterCount === 1)
                                @if ($canUnits)
                                    <x-nav-link :href="route('units.index')" :active="request()->routeIs('units.*')" class="whitespace-nowrap">
                                        {{ __('Unit Konsol') }}
                                    </x-nav-link>
                                @elseif ($canPackages)
                                    <x-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')" class="whitespace-nowrap">
                                        {{ __('Paket Tarif') }}
                                    </x-nav-link>
                                @elseif ($canCustomers)
                                    <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')" class="whitespace-nowrap">
                                        {{ __('Pelanggan') }}
                                    </x-nav-link>
                                @endif
                            @endif

                            {{-- Laporan (tautan) --}}
                            @if (auth()->user()->can('reports.view') && Route::has('admin.reports.index'))
                                <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" class="whitespace-nowrap">
                                    {{ __('Laporan') }}
                                </x-nav-link>
                            @endif

                            {{-- Pengaturan (dropdown jika >1, tautan jika 1) --}}
                            @if ($settingsCount > 1)
                                <x-nav-dropdown :active="$settingsActive" :title="__('Pengaturan')">
                                    @if ($canUsers)
                                        <x-nav-dropdown-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                            {{ __('Manajemen User') }}
                                        </x-nav-dropdown-link>
                                    @endif
                                    @if ($canRoles)
                                        <x-nav-dropdown-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                                            {{ __('Role & Hak Akses') }}
                                        </x-nav-dropdown-link>
                                    @endif
                                </x-nav-dropdown>
                            @elseif ($settingsCount === 1)
                                @if ($canUsers)
                                    <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" class="whitespace-nowrap">
                                        {{ __('Manajemen User') }}
                                    </x-nav-link>
                                @elseif ($canRoles)
                                    <x-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')" class="whitespace-nowrap">
                                        {{ __('Role & Hak Akses') }}
                                    </x-nav-link>
                                @endif
                            @endif
                        @endif

                        {{-- Menu Khusus Pelanggan --}}
                        @role('pelanggan')
                            @if (Route::has('catalog.units'))
                                <x-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.*')" class="whitespace-nowrap">
                                    {{ __('Katalog Unit & Tarif') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('customer.bookings.create'))
                                <x-nav-link :href="route('customer.bookings.create')" :active="request()->routeIs('customer.bookings.create')" class="whitespace-nowrap">
                                    {{ __('Booking Rental') }}
                                </x-nav-link>
                            @endif
                            @if (Route::has('customer.bookings.index'))
                                <x-nav-link :href="route('customer.bookings.index')" :active="request()->routeIs('customer.bookings.index')" class="whitespace-nowrap">
                                    {{ __('Riwayat Sewa Saya') }}
                                </x-nav-link>
                            @endif
                        @endrole
                    @else
                        @if (Route::has('catalog.units'))
                            <x-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.units')" class="whitespace-nowrap">
                                {{ __('Katalog Unit') }}
                            </x-nav-link>
                        @endif
                        @if (Route::has('catalog.packages'))
                            <x-nav-link :href="route('catalog.packages')" :active="request()->routeIs('catalog.packages')" class="whitespace-nowrap">
                                {{ __('Katalog Paket & Tarif') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown & Role Badge (Auth) or Login/Register (Guest) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">
                @auth
                    <!-- Badge Role Pengguna -->
                    @if (Auth::user()->roles->isNotEmpty())
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                            @if(Auth::user()->hasRole('admin')) bg-berry-50 text-berry-700 border border-berry-100
                            @elseif(Auth::user()->hasRole('kasir')) bg-honey-50 text-honey-700 border border-honey-100
                            @else bg-sage-50 text-sage-700 border border-sage-100 @endif">
                            {{ ucfirst(Auth::user()->roles->first()->name) }}
                        </span>
                    @endif

                    <x-dropdown align="right" width="48" contentClasses="py-1.5 bg-[#FFFDF9] border border-[#E8D9C5] rounded-xl shadow-warm-md">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3.5 py-2 border border-[#DFC9AE] text-sm leading-4 font-semibold rounded-xl text-espresso-800 bg-[#FFF8EE] hover:bg-[#F7EDE0] focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1.5">
                                    <svg class="fill-current h-4 w-4 text-espresso-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2 border-b border-[#F2E6D7] text-xs text-espresso-500">
                                Masuk sebagai <strong class="text-espresso-800">{{ Auth::user()->email }}</strong>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil Saya') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();" class="text-coral-600 hover:text-coral-700 font-semibold">
                                    {{ __('Keluar (Logout)') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-espresso-700 hover:text-coral-600 px-3.5 py-2 rounded-xl transition whitespace-nowrap">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="pr-btn-primary text-xs py-2 px-4 whitespace-nowrap">
                            Daftar Akun
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-espresso-700 hover:text-coral-600 hover:bg-[#FFF2E0] focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#FFF8EE] border-t border-[#E8D9C5]">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                @if ($isStaff)
                    {{-- Transaksi Rental --}}
                    @if (auth()->user()->can('rentals.view') && Route::has('rentals.index'))
                        <x-responsive-nav-link :href="route('rentals.index')" :active="request()->routeIs('rentals.*')">
                            {{ __('Transaksi Rental') }}
                        </x-responsive-nav-link>
                    @endif

                    {{-- Data Master (daftar bertingkat dengan judul grup) --}}
                    @if ($masterCount > 1)
                        <div class="pt-3 pb-1 px-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-espresso-400">
                                {{ __('Data Master') }}
                            </span>
                        </div>
                        <div class="ps-3 space-y-0.5 border-s-2 border-coral-200 ms-4">
                            @if ($canUnits)
                                <x-responsive-nav-link :href="route('units.index')" :active="request()->routeIs('units.*')">
                                    {{ __('Unit Konsol') }}
                                </x-responsive-nav-link>
                            @endif
                            @if ($canPackages)
                                <x-responsive-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                                    {{ __('Paket Tarif') }}
                                </x-responsive-nav-link>
                            @endif
                            @if ($canCustomers)
                                <x-responsive-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
                                    {{ __('Pelanggan') }}
                                </x-responsive-nav-link>
                            @endif
                        </div>
                    @elseif ($masterCount === 1)
                        @if ($canUnits)
                            <x-responsive-nav-link :href="route('units.index')" :active="request()->routeIs('units.*')">
                                {{ __('Unit Konsol') }}
                            </x-responsive-nav-link>
                        @elseif ($canPackages)
                            <x-responsive-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')">
                                {{ __('Paket Tarif') }}
                            </x-responsive-nav-link>
                        @elseif ($canCustomers)
                            <x-responsive-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')">
                                {{ __('Pelanggan') }}
                            </x-responsive-nav-link>
                        @endif
                    @endif

                    {{-- Laporan --}}
                    @if (auth()->user()->can('reports.view') && Route::has('admin.reports.index'))
                        <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                            {{ __('Laporan') }}
                        </x-responsive-nav-link>
                    @endif

                    {{-- Pengaturan (daftar bertingkat dengan judul grup) --}}
                    @if ($settingsCount > 1)
                        <div class="pt-3 pb-1 px-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-espresso-400">
                                {{ __('Pengaturan') }}
                            </span>
                        </div>
                        <div class="ps-3 space-y-0.5 border-s-2 border-coral-200 ms-4">
                            @if ($canUsers)
                                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                    {{ __('Manajemen User') }}
                                </x-responsive-nav-link>
                            @endif
                            @if ($canRoles)
                                <x-responsive-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                                    {{ __('Role & Hak Akses') }}
                                </x-responsive-nav-link>
                            @endif
                        </div>
                    @elseif ($settingsCount === 1)
                        @if ($canUsers)
                            <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                {{ __('Manajemen User') }}
                            </x-responsive-nav-link>
                        @elseif ($canRoles)
                            <x-responsive-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                                {{ __('Role & Hak Akses') }}
                            </x-responsive-nav-link>
                        @endif
                    @endif
                @endif

                {{-- Menu Khusus Pelanggan --}}
                @role('pelanggan')
                    @if (Route::has('catalog.units'))
                        <x-responsive-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.*')">
                            {{ __('Katalog Unit & Tarif') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('customer.bookings.create'))
                        <x-responsive-nav-link :href="route('customer.bookings.create')" :active="request()->routeIs('customer.bookings.create')">
                            {{ __('Booking Rental') }}
                        </x-responsive-nav-link>
                    @endif
                    @if (Route::has('customer.bookings.index'))
                        <x-responsive-nav-link :href="route('customer.bookings.index')" :active="request()->routeIs('customer.bookings.index')">
                            {{ __('Riwayat Sewa Saya') }}
                        </x-responsive-nav-link>
                    @endif
                @endrole
            @else
                @if (Route::has('catalog.units'))
                    <x-responsive-nav-link :href="route('catalog.units')" :active="request()->routeIs('catalog.units')">
                        {{ __('Katalog Unit') }}
                    </x-responsive-nav-link>
                @endif
                @if (Route::has('catalog.packages'))
                    <x-responsive-nav-link :href="route('catalog.packages')" :active="request()->routeIs('catalog.packages')">
                        {{ __('Katalog Paket & Tarif') }}
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-[#E8D9C5]">
            @auth
                <div class="px-4 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-base text-espresso-900">{{ Auth::user()->name }}</div>
                        <div class="font-normal text-sm text-espresso-500">{{ Auth::user()->email }}</div>
                    </div>
                    @if (Auth::user()->roles->isNotEmpty())
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-coral-100 text-coral-700">
                            {{ ucfirst(Auth::user()->roles->first()->name) }}
                        </span>
                    @endif
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profil Saya') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();" class="text-coral-600 font-semibold">
                            {{ __('Keluar (Logout)') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center py-2.5 text-sm font-semibold text-espresso-800 bg-white border border-[#DFC9AE] rounded-xl">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="pr-btn-primary w-full justify-center">
                        Daftar Akun
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
