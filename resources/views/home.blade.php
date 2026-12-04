
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCare | Your Health, Our Priority</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <nav class="bg-white shadow-sm px-6 md:px-12 py-5 flex justify-between items-center sticky top-0 z-50">

        <a href="{{ route('home') }}" class="text-2xl font-extrabold text-green-800 tracking-tight">
            Pharma<span class="text-green-500">Care.</span>
        </a>

        <div class="hidden md:flex items-center gap-7 font-medium text-gray-600">

            <a href="{{ route('home') }}" class="text-green-700 font-semibold">
                Home
            </a>

            <a href="{{ route('products.index') }}" class="hover:text-green-700 transition">
                Products
            </a>

            <a href="{{ route('categories.index') }}" class="hover:text-green-700 transition">
                Categories
            </a>

            <a href="{{ route('brands.index') }}" class="hover:text-green-700 transition">
                Brands
            </a>

            @auth
                <a href="{{ route('cart.index') }}" class="hover:text-green-700 transition">
                    Cart
                </a>

                <a href="{{ route('favorites.index') }}" class="hover:text-green-700 transition">
                    Favorites
                </a>

                <a href="{{ route('orders.index') }}" class="hover:text-green-700 transition">
                    My Orders
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-700 transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:text-green-700 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-green-700 text-white px-6 py-3 rounded-full hover:bg-green-800 transition shadow-sm">
                    Get Started
                </a>
            @endauth

        </div>

        <a href="{{ route('products.index') }}"
           class="md:hidden bg-green-700 text-white px-5 py-2 rounded-full text-sm font-semibold">
            Shop Now
        </a>

    </nav>


    <section class="relative overflow-hidden bg-gradient-to-br from-green-950 via-green-800 to-green-600 text-white">

        <div class="max-w-7xl mx-auto px-6 md:px-12 py-24 md:py-32 relative z-10">

            <div class="max-w-2xl">

                <span class="inline-block bg-white/15 text-green-100 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    Your trusted healthcare partner
                </span>

                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                    Better Health Starts With
                    <span class="text-green-300">Better Care.</span>
                </h1>

                <p class="text-green-100 text-lg md:text-xl leading-relaxed mb-9 max-w-xl">
                    Discover quality healthcare, wellness and personal care products,
                    all in one place. Your health deserves the best.
                </p>

                <div class="flex flex-wrap gap-4">

                    <a href="{{ route('products.index') }}"
                       class="bg-white text-green-800 px-8 py-4 rounded-full font-bold hover:bg-green-100 transition shadow-lg">
                        Explore Products →
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="border border-white/50 text-white px-8 py-4 rounded-full font-semibold hover:bg-white/10 transition">
                        Browse Categories
                    </a>

                </div>

            </div>

        </div>

        <div class="absolute -right-20 -bottom-32 w-96 h-96 rounded-full bg-green-400/10"></div>
        <div class="absolute right-20 top-10 w-48 h-48 rounded-full bg-white/5"></div>

    </section>


    <section class="max-w-7xl mx-auto px-6 md:px-12 py-10">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                    ✓
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Quality Products</h3>
                    <p class="text-sm text-gray-500">Carefully selected products</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                    ♡
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Your Well-being</h3>
                    <p class="text-sm text-gray-500">Your health comes first</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                    ★
                </div>
                <div>
                    <h3 class="font-bold text-gray-800">Customer Reviews</h3>
                    <p class="text-sm text-gray-500">Discover customer feedback</p>
                </div>
            </div>

        </div>

    </section>


    <section class="max-w-7xl mx-auto px-6 md:px-12 py-16">

        <div class="text-center mb-12">

            <span class="text-green-700 font-semibold uppercase tracking-widest text-sm">
                Explore our store
            </span>

            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
                Shop by Category
            </h2>

            <p class="text-gray-500 mt-3">
                Find the healthcare products you need.
            </p>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @forelse($categories as $category)

                <a href="{{ route('categories.show', $category->id) }}"
                   class="group bg-white border border-gray-100 p-7 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300">

                    <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-green-700 text-2xl mb-5 group-hover:bg-green-700 group-hover:text-white transition">
                        ✚
                    </div>

                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-green-700 transition">
                        {{ $category->name }}
                    </h3>

                    <p class="text-gray-500 mt-2 text-sm">
                        {{ $category->products_count }} products available
                    </p>

                    <p class="text-green-700 font-semibold text-sm mt-5">
                        Explore Category →
                    </p>

                </a>

            @empty

                <p class="text-gray-500 col-span-full text-center">
                    No categories available yet.
                </p>

            @endforelse

        </div>

    </section>


    <section class="bg-white py-20">

        <div class="max-w-7xl mx-auto px-6 md:px-12">

            <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-12">

                <div>
                    <span class="text-green-700 font-semibold uppercase tracking-widest text-sm">
                        Our collection
                    </span>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">
                        Latest Products
                    </h2>

                    <p class="text-gray-500 mt-3">
                        Explore our latest healthcare and wellness products.
                    </p>
                </div>

                <a href="{{ route('products.index') }}"
                   class="text-green-700 font-bold hover:text-green-900 transition">
                    View All Products →
                </a>

            </div>


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">

                @forelse($products as $product)

                    <div class="group bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition duration-300">

                        <div class="relative overflow-hidden">

                            @if($product->image)

                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-56 object-cover group-hover:scale-105 transition duration-500">

                            @else

                                <div class="w-full h-56 bg-green-50 flex items-center justify-center text-gray-400">
                                    No image available
                                </div>

                            @endif

                            @if($product->stock == 0)

                                <span class="absolute top-4 right-4 bg-red-100 text-red-700 text-xs font-bold px-3 py-2 rounded-full">
                                    Out of Stock
                                </span>

                            @elseif($product->stock <= 5)

                                <span class="absolute top-4 right-4 bg-orange-100 text-orange-700 text-xs font-bold px-3 py-2 rounded-full">
                                    Low Stock
                                </span>

                            @else

                                <span class="absolute top-4 right-4 bg-green-100 text-green-700 text-xs font-bold px-3 py-2 rounded-full">
                                    In Stock
                                </span>

                            @endif

                        </div>


                        <div class="p-5">

                            <p class="text-sm text-green-700 font-semibold">
                                {{ $product->category->name }}
                            </p>

                            <h3 class="font-bold text-lg text-gray-900 mt-2">
                                {{ $product->name }}
                            </h3>

                            <p class="text-gray-500 text-sm mt-1">
                                {{ $product->brand->name }}
                            </p>

                            <div class="flex justify-between items-center mt-5">

                                <p class="text-xl font-extrabold text-green-800">
                                    {{ number_format($product->price, 3) }} TND
                                </p>

                            </div>

                            <a href="{{ route('products.show', $product->id) }}"
                               class="block text-center bg-green-700 text-white py-3 rounded-xl mt-5 font-semibold hover:bg-green-800 transition">
                                View Details
                            </a>

                        </div>

                    </div>

                @empty

                    <p class="text-gray-500 col-span-full text-center py-10">
                        No products available yet.
                    </p>

                @endforelse

            </div>

        </div>

    </section>


    <section class="bg-green-800 text-white px-6 py-20 text-center">

        <div class="max-w-3xl mx-auto">

            <h2 class="text-3xl md:text-4xl font-extrabold mb-5">
                Take a Step Towards Better Health
            </h2>

            <p class="text-green-100 text-lg mb-8">
                Explore our collection and discover products for your everyday wellness.
            </p>

            <a href="{{ route('products.index') }}"
               class="inline-block bg-white text-green-800 px-8 py-4 rounded-full font-bold hover:bg-green-100 transition">
                Start Shopping →
            </a>

        </div>

    </section>


    <footer class="bg-gray-950 text-gray-300 px-6 md:px-12 py-12">

        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">

            <div>
                <h2 class="text-2xl font-extrabold text-white">
                    Pharma<span class="text-green-400">Care.</span>
                </h2>

                <p class="text-gray-400 mt-4 leading-relaxed">
                    Your trusted destination for healthcare, wellness and personal care products.
                </p>
            </div>

            <div>
                <h3 class="text-white font-bold text-lg mb-4">
                    Quick Links
                </h3>

                <div class="flex flex-col gap-3">
                    <a href="{{ route('home') }}" class="hover:text-green-400 transition">Home</a>
                    <a href="{{ route('products.index') }}" class="hover:text-green-400 transition">Products</a>
                    <a href="{{ route('categories.index') }}" class="hover:text-green-400 transition">Categories</a>
                    <a href="{{ route('brands.index') }}" class="hover:text-green-400 transition">Brands</a>
                </div>
            </div>

            <div>
                <h3 class="text-white font-bold text-lg mb-4">
                    Your Account
                </h3>

                <div class="flex flex-col gap-3">
                    @auth
                        <a href="{{ route('cart.index') }}" class="hover:text-green-400 transition">My Cart</a>
                        <a href="{{ route('favorites.index') }}" class="hover:text-green-400 transition">My Favorites</a>
                        <a href="{{ route('orders.index') }}" class="hover:text-green-400 transition">My Orders</a>
                        <a href="{{ route('profile.edit') }}" class="hover:text-green-400 transition">My Profile</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-green-400 transition">Login</a>
                        <a href="{{ route('register') }}" class="hover:text-green-400 transition">Create Account</a>
                    @endauth
                </div>
            </div>

        </div>

        <div class="max-w-7xl mx-auto border-t border-gray-800 mt-10 pt-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} PharmaCare. All rights reserved.
        </div>

    </footer>

</body>
</html>
