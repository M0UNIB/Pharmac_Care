
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-green-700">
            PharmaCare
        </a>

        <div class="flex items-center gap-5 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>
            <a href="{{ route('products.index') }}" class="text-green-700">Products</a>
            <a href="{{ route('categories.index') }}" class="hover:text-green-700">Categories</a>
            <a href="{{ route('brands.index') }}" class="hover:text-green-700">Brands</a>

            @auth
                <a href="{{ route('cart.index') }}" class="hover:text-green-700">Cart</a>
                <a href="{{ route('favorites.index') }}" class="hover:text-green-700">Favorites</a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-green-700">Dashboard</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:text-red-700">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:text-green-700">Login</a>
                <a href="{{ route('register') }}"
                   class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>

<section class="bg-gradient-to-r from-green-800 to-green-600 text-white">
    <div class="max-w-7xl mx-auto px-6 py-14">
        <p class="text-green-100 font-semibold mb-2">YOUR HEALTH, OUR PRIORITY</p>
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our Products</h1>
        <p class="text-green-50 max-w-xl">
            Explore our collection of healthcare products, medicines and everyday essentials.
        </p>
    </div>
</section>

<main class="max-w-7xl mx-auto px-6 py-10">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Find what you need</h2>
            <p class="text-gray-500 mt-1">Browse and discover our products.</p>
        </div>

        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}"
               class="bg-green-700 text-white px-5 py-3 rounded-xl font-semibold hover:bg-green-800 transition">
                + Add New Product
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-800 px-5 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-700 px-5 py-3 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('products.index') }}"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Search</label>
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Search products..."
                       class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                <select name="category"
                        class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Brand</label>
                <select name="brand"
                        class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ request('brand') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sort By</label>
                <select name="sort"
                        class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                    <option value="">Default</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                        Price: Low to High
                    </option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                        Price: High to Low
                    </option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                        Name: A to Z
                    </option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                        Name: Z to A
                    </option>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap gap-3 mt-5">
            <button type="submit"
                    class="bg-green-700 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-green-800 transition">
                Apply Filters
            </button>

            <a href="{{ route('products.index') }}"
               class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl font-semibold hover:bg-gray-200 transition">
                Clear Filters
            </a>
        </div>
    </form>

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-900">Available Products</h2>
        <span class="text-sm text-gray-500">
            {{ $products->total() }} products found
        </span>
    </div>

    @if($products->count() > 0)

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            @foreach($products as $product)

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden flex flex-col">

                    <a href="{{ route('products.show', $product->id) }}"
                       class="block bg-gray-100 h-52 overflow-hidden">

                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-6xl">
                                💊
                            </div>
                        @endif
                    </a>

                    <div class="p-5 flex flex-col flex-grow">

                        <div class="flex justify-between items-start gap-2 mb-2">
                            <span class="text-xs font-semibold bg-green-50 text-green-700 px-3 py-1 rounded-full">
                                {{ $product->category->name }}
                            </span>

                            @if($product->stock > 0)
                                <span class="text-xs text-green-700 font-semibold">In Stock</span>
                            @else
                                <span class="text-xs text-red-600 font-semibold">Out of Stock</span>
                            @endif
                        </div>

                        <h3 class="text-lg font-bold text-gray-900 mb-1">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mb-2">
                            {{ $product->brand->name }}
                        </p>

                        @if($product->reviews->count() > 0)
                            <div class="flex items-center gap-1 text-sm mb-3">
                                <span class="text-yellow-500">★</span>
                                <span class="font-semibold text-gray-700">
                                    {{ number_format($product->reviews->avg('rating'), 1) }}
                                </span>
                                <span class="text-gray-400">
                                    ({{ $product->reviews->count() }} reviews)
                                </span>
                            </div>
                        @else
                            <p class="text-sm text-gray-400 mb-3">No reviews yet</p>
                        @endif

                        <div class="mt-auto">
                            <p class="text-2xl font-bold text-green-700 mb-4">
                                {{ number_format($product->price, 3) }}
                                <span class="text-sm font-medium text-gray-500">TND</span>
                            </p>

                            <a href="{{ route('products.show', $product->id) }}"
                               class="block text-center bg-green-700 text-white py-2.5 rounded-xl font-semibold hover:bg-green-800 transition">
                                View Details
                            </a>

                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <div class="flex gap-2 mt-3">
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="flex-1 text-center bg-blue-50 text-blue-700 py-2 rounded-lg text-sm font-semibold hover:bg-blue-100">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('products.destroy', $product->id) }}"
                                          class="flex-1"
                                          onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full bg-red-50 text-red-600 py-2 rounded-lg text-sm font-semibold hover:bg-red-100">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            @endforeach

        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>

    @else

        <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No products found</h3>
            <p class="text-gray-500">Try changing your search or filters.</p>
        </div>

    @endif

</main>

<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-6 py-8 text-center">
        <p class="font-bold text-white text-xl mb-2">PharmaCare</p>
        <p class="text-sm">Your health, our priority.</p>
        <p class="text-xs text-gray-500 mt-4">© {{ date('Y') }} PharmaCare. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
