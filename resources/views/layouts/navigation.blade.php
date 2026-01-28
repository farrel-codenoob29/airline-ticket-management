<nav x-data="{ open: false }"
    class="bg-white/90 backdrop-blur-md border-b border-gray-200/60 sticky top-0 z-50 transition-all duration-300 supports-[backdrop-filter]:bg-white/60">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20"> <!-- Increased height for premium feel -->
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('user.flights.index') }}"
                        class="flex items-center gap-2 group transition-transform hover:scale-105 duration-200">
                        <!-- Custom Logo Icon (if not using x-application-logo) -->
                        <div class="bg-indigo-600 text-white p-2 rounded-xl shadow-lg shadow-indigo-200">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span
                            class="font-bold text-xl tracking-tight text-gray-900 group-hover:text-indigo-600 transition-colors">TiketPesawat</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:flex">
                    @if (auth()->check())
                        @if (auth()->user()->hasRole('admin'))
                            <x-nav-link :href="route('admin.flights.index')" :active="request()->routeIs('admin.flights.index')"
                                class="px-4 py-2 rounded-lg hover:bg-gray-50 transition-all">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                            <!-- Add other admin links as text links or dropdown for cleaner look -->
                        @elseif (auth()->user()->hasRole('user'))
                            <x-nav-link :href="route('user.flights.index')" :active="request()->routeIs('user.flights.index')"
                                class="text-base font-medium text-gray-600 hover:text-indigo-600 px-4 py-2 hover:bg-indigo-50/50 rounded-lg transition-all duration-200">
                                {{ __('Cari Penerbangan') }}
                            </x-nav-link>
                            <x-nav-link :href="route('user.bookings.index')" :active="request()->routeIs('user.bookings.index')"
                                class="text-base font-medium text-gray-600 hover:text-indigo-600 px-4 py-2 hover:bg-indigo-50/50 rounded-lg transition-all duration-200">
                                {{ __('Tiket Saya') }}
                            </x-nav-link>
                            <x-nav-link :href="route('user.payment.history')" :active="request()->routeIs('user.payment.history')"
                                class="text-base font-medium text-gray-600 hover:text-indigo-600 px-4 py-2 hover:bg-indigo-50/50 rounded-lg transition-all duration-200">
                                {{ __('Riwayat Transaksi') }}
                            </x-nav-link>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="flex items-center gap-3 px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-full text-gray-500 bg-white hover:bg-gray-50 hover:text-gray-700 focus:outline-none transition ease-in-out duration-150 shadow-sm border-gray-100">
                                <!-- Avatar Placeholder -->
                                <div
                                    class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold border border-indigo-200">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="text-left hidden md:block">
                                    <div class="text-xs text-gray-400 font-normal">Halo,</div>
                                    <div class="font-bold text-gray-800 -mt-0.5">{{ Auth::user()->name }}</div>
                                </div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50">
                                <p class="text-xs text-gray-500">Signed in as</p>
                                <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')"
                                class="hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-4">
                        <a href="{{ route('login') }}"
                            class="font-bold text-gray-700 hover:text-indigo-600 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="bg-indigo-600 text-white px-5 py-2.5 rounded-full font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5">Daftar</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-white border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1">
            @if (auth()->check())
                <x-responsive-nav-link :href="route('user.flights.index')" :active="request()->routeIs('user.flights.index')">
                    {{ __('List Penerbangan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.bookings.index')" :active="request()->routeIs('user.bookings.index')">
                    {{ __('Tiket Saya') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        @if (auth()->check())
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endif
    </div>
</nav>
