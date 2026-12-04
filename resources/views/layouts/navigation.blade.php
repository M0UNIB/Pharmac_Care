
<nav x-data="{ open: false }" class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="bg-green-100 p-2 rounded-xl">
                    <span class="text-2xl">💊</span>
                </div>
                <span class="text-2xl font-bold text-green-700">
                    PharmaCare
                </span>
            </a>

            <div class="hidden lg:flex items-center gap-7">

                <a href="{{ route('home') }}"
                   class="font-medium {{ request()->routeIs('home') ? 'text-green-700' : 'text-gray-600 hover:text-green-700' }}">
                    Home
                </a>

                <a href="{{ route('products.index') }}"
                   class="font-medium {{ request()->routeIs('products.*') ? 'text-green-700' : 'text-gray-600 hover:text-green-700' }}">
                    Products
                </a>

                <a href="{{ route('categories.index') }}"
                   class="font-medium {{ request()->routeIs('categories.*') ? 'text-green-700' : 'text-gray-600 hover:text-green-700' }}">
                    Categories
                </a>

                <a href="{{ route('brands.index') }}"
                   class="font-medium {{ request()->routeIs('brands.*') ? 'text-green-700' : 'text-gray-600 hover:text-green-700' }}">
                    Brands
                </a>

                @auth
                    <a href="{{ route('cart.index') }}"
                       class="font-medium {{ request()->routeIs('cart.*') ? 'text-green-700' : 'text-gray-600 hover:text-green-700' }}">
                        Cart
                    </a>

                    <a href="{{ route('favorites.index') }}"
                       class="font-medium {{ request()->routeIs('favorites.*') ? 'text-green-700' : 'text-gray-600 hover:text-green-700' }}">
                        Favorites
                    </a>
                @endauth

            </div>

            <div class="hidden lg:flex items-center gap-4">

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="bg-green-700 text-white px-4 py-2.5 rounded-xl font-semibold hover:bg-green-800 transition">
                            Dashboard
                        </a>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 text-gray-700 font-medium hover:text-green-700">
                                <div class="bg-green-100 text-green-700 w-10 h-10 rounded-full flex items-center justify-center font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>

                                {{ Auth::user()->name }}

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                My Profile
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('orders.index')">
                                My Orders
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>

                @else
                    <a href="{{ route('login') }}"
                       class="text-gray-600 font-semibold hover:text-green-700">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-green-700 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-green-800 transition">
                        Register
                    </a>
                @endauth

            </div>

            <div class="lg:hidden">
                <button @click="open = !open"
                        class="p-2 rounded-lg text-gray-600 hover:bg-green-50 hover:text-green-700">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}"
                              class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>

                        <path :class="{'hidden': !open, 'inline-flex': open}"
                              class="hidden"
                              stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <div x-show="open" x-transition class="lg:hidden border-t border-gray-100 bg-white">
        <div class="px-5 py-4 space-y-3">

            <a href="{{ route('home') }}" class="block text-gray-700 hover:text-green-700">Home</a>
            <a href="{{ route('products.index') }}" class="block text-gray-700 hover:text-green-700">Products</a>
            <a href="{{ route('categories.index') }}" class="block text-gray-700 hover:text-green-700">Categories</a>
            <a href="{{ route('brands.index') }}" class="block text-gray-700 hover:text-green-700">Brands</a>

            @auth
                <a href="{{ route('cart.index') }}" class="block text-gray-700 hover:text-green-700">Cart</a>
                <a href="{{ route('favorites.index') }}" class="block text-gray-700 hover:text-green-700">Favorites</a>
                <a href="{{ route('orders.index') }}" class="block text-gray-700 hover:text-green-700">My Orders</a>
                <a href="{{ route('profile.edit') }}" class="block text-gray-700 hover:text-green-700">My Profile</a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="block bg-green-700 text-white text-center px-4 py-2 rounded-lg font-semibold">
                        Admin Dashboard
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 font-semibold">
                        Logout
                    </button>
                </form>

            @else
                <a href="{{ route('login') }}" class="block text-gray-700">Login</a>
                <a href="{{ route('register') }}" class="block text-green-700 font-semibold">Register</a>
            @endauth

        </div>
    </div>

</nav>
