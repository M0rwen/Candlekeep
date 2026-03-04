<nav x-data="{ open: false }" class="lb-navbar border-b border-[#8f3551]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('products.index') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-9 w-auto fill-current text-[#fdf4ea]" />
                        <span class="site-logo-text text-lg text-[#fdf4ea]">
                            {{ config('app.name') }}
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')" class="lb-nav-link">
                        {{ __('Books') }}
                    </x-nav-link>
                    @auth
                        <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index', 'orders.show')" class="lb-nav-link">
                            {{ __('Orders') }}
                        </x-nav-link>
                        <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')" class="lb-nav-link">
                            {{ __('Cart') }} 
                            @if(session()->has('cart') && count(session()->get('cart', [])) > 0)
                                <span class="badge bg-danger">{{ count(session()->get('cart', [])) }}</span>
                            @endif
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Right side: auth / guest controls -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                @guest
                    <a href="{{ route('login') }}"
                       class="px-4 py-1.5 rounded-full border border-[#c9a84c] text-sm font-medium text-[#fdf6ec] hover:bg-[#c9a84c] hover:text-[#3b2a1a] transition">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-1.5 rounded-full bg-[#c9a84c] text-sm font-medium text-[#3b2a1a] hover:bg-[#e0c162] transition">
                        {{ __('Register') }}
                    </a>
                @endguest

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @php
                                $user = Auth::user();
                                $initial = strtoupper(mb_substr($user->name, 0, 1));
                            @endphp
                            <button class="inline-flex items-center gap-2 px-2 py-1 border border-transparent text-sm leading-4 font-medium rounded-full text-[#fdf4ea] bg-transparent hover:text-white focus:outline-none transition ease-in-out duration-150">
                                @if($user->photo_path ?? false)
                                    <img src="{{ asset('storage/' . $user->photo_path) }}"
                                         alt="{{ $user->name }}"
                                         class="w-8 h-8 rounded-full object-cover border border-[#c9a84c]" />
                                @else
                                    <span class="w-8 h-8 rounded-full flex items-center justify-center bg-[#c9a84c] text-[#3b2a1a] text-sm font-semibold">
                                        {{ $initial }}
                                    </span>
                                @endif
                                <span class="hidden md:inline">{{ $user->name }}</span>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if($user->roles()->where('name', 'admin')->exists())
                                <x-dropdown-link :href="route('admin.dashboard')">
                                    {{ __('Admin Panel') }}
                                </x-dropdown-link>
                            @endif

                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-[#fdf4ea]/80 hover:text-white hover:bg-[#8f3551] focus:outline-none focus:bg-[#8f3551] focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')">
                {{ __('Books') }}
            </x-responsive-nav-link>
            @auth
                <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index', 'orders.show')">
                    {{ __('Orders') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')">
                    {{ __('Cart') }} 
                    @if(session()->has('cart') && count(session()->get('cart', [])) > 0)
                        <span class="badge bg-danger">{{ count(session()->get('cart', [])) }}</span>
                    @endif
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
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
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
