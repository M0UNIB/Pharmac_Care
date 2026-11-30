
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCare | Your Health, Our Priority</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-green-700">
            PharmaCare
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>
            <a href="{{ route('products.index') }}" class="hover:text-green-700">Products</a>
            <a href="{{ route('categories.index') }}" class="hover:text-green-700">Categories</a>
            <a href="{{ route('brands.index') }}" class="hover:text-green-700">Brands</a>     

            @auth
                <a href="{{ route('cart.index') }}" class="hover:text-green-700">Cart</a>
                <a href="{{ route('favorites.index') }}" class="hover:text-green-700">Favorites</a>
                <a href="{{ route('orders.index') }}" class="hover:text-green-700">My Orders</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:text-green-700">Login</a>
                <a href="{{ route('register') }}"
                   class="bg-green-700 text-white px-4 py-2 rounded-lg">
                    Register
                </a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-green-700 text-white px-8 py-20 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-5">
            Your Health, Our Priority
        </h1>

        <p class="text-lg text-green-100 mb-8">
            Discover healthcare products and take care of yourself with PharmaCare.
        </p>

        <a href="{{ route('products.index') }}"
           class="bg-white text-green-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
            Explore Products
        </a>
    </section>

    <!-- Categories -->
    <section class="px-8 py-12">
        <h2 class="text-3xl font-bold mb-8">Shop by Category</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($categories as $category)
                <a href="{{ route('categories.show', $category->id) }}"
                   class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <h3 class="text-xl font-semibold text-green-700">
                        {{ $category->name }}
                    </h3>
                    <p class="text-gray-500 mt-2">
                        {{ $category->products_count }} products
                    </p>
                </a>
            @empty
                <p class="text-gray-500">No categories available yet.</p>
            @endforelse
        </div>
    </section>

    <!-- Latest Products -->
    <section class="px-8 py-12 bg-white">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold">Latest Products</h2>

            <a href="{{ route('products.index') }}"
               class="text-green-700 font-semibold hover:underline">
                View All →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow-sm">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                            No image
                        </div>
                    @endif

                    <div class="p-5">
                        <p class="text-sm text-green-700">
                            {{ $product->category->name }}
                        </p>

                        <h3 class="font-semibold text-lg mt-1">
                            {{ $product->name }}
                        </h3>

                        <p class="text-gray-500 text-sm">
                            {{ $product->brand->name }}
                        </p>

                        <p class="text-xl font-bold mt-3">
                            {{ number_format($product->price, 3) }} TND
                        </p>

                        <a href="{{ route('products.show', $product->id) }}"
                           class="block text-center bg-green-700 text-white py-2 rounded-lg mt-4 hover:bg-green-800">
                            View Details
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No products available yet.</p>
            @endforelse
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-6">
        <p>© {{ date('Y') }} PharmaCare. All rights reserved.</p>
    </footer>

</body>
</html>
