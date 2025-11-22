<nav x-data="{ open: false }" class="bg-gradient-to-r from-indigo-700 to-purple-800 shadow-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        @php $setting = \App\Models\Setting::first(); @endphp
                        @if($setting && $setting->company_logo)
                            <img src="{{ asset($setting->company_logo) }}" alt="Logo" class="h-12 w-auto rounded">
                        @else
                            <span class="text-white font-bold text-2xl tracking-wider">GarmentsERP</span>
                        @endif
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden sm:flex sm:items-center sm:space-x-8 sm:ms-10">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-white hover:text-yellow-300 font-semibold text-lg transition">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('po.create')" :active="request()->routeIs('po.create')"
                        class="text-white hover:text-yellow-300 font-semibold text-lg transition">
                        Create PO
                    </x-nav-link>
                    <x-nav-link :href="route('po.list')" :active="request()->routeIs('po.list')"
                        class="text-white hover:text-yellow-300 font-semibold text-lg transition">
                        All POs
                    </x-nav-link>
                    <x-nav-link :href="route('sizes.manage')" :active="request()->routeIs('sizes.manage')"
                        class="text-white hover:text-yellow-300 font-semibold text-lg transition">
                        Size Ratio
                    </x-nav-link>
                    <x-nav-link :href="route('buyers')" :active="request()->routeIs('buyers')"
                        class="text-white hover:text-yellow-300 font-semibold text-lg transition">
                        Buyers
                    </x-nav-link>
                    <x-nav-link :href="route('vendors')" :active="request()->routeIs('vendors')"
                        class="text-white hover:text-yellow-300 font-semibold text-lg transition">
                        Vendors
                    </x-nav-link>
                    <x-nav-link :href="route('settings')" :active="request()->routeIs('settings')"
                        class="text-white hover:text-yellow-300 font-semibold text-lg transition">
                        Settings
                    </x-nav-link>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-white hover:text-yellow-300 transition font-semibold">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ms-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>
                        <div class="border-t border-gray-300"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="text-white hover:text-yellow-300 focus:outline-none">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="sm:hidden bg-indigo-900">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:bg-indigo-700">
                Dashboard
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('po.create')" class="text-white hover:bg-indigo-700">Create PO</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('po.list')" class="text-white hover:bg-indigo-700">All POs</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('sizes.manage')" class="text-white hover:bg-indigo-700">Size Ratio</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('buyers')" class="text-white hover:bg-indigo-700">Buyers</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('vendors')" class="text-white hover:bg-indigo-700">Vendors</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('settings')" class="text-white hover:bg-indigo-700">Settings</x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-3 border-t border-indigo-700">
            <div class="px-4">
                <div class="text-white font-bold">{{ Auth::user()->name }}</div>
                <div class="text-gray-300 text-sm">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white hover:bg-indigo-700">
                    Profile
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>