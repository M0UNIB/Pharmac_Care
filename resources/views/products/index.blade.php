
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-green-700">
            PharmaCare
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}" class="text-green-700 font-semibold">Products</a>

            @auth
            <a href="{{ route('categories.index') }}">Categories</a>
                <a href="{{ route('cart.index') }}">Cart</a>
                <a href="{{ route('favorites.index') }}">Favorites</a>
                <a href="{{ route('orders.index') }}">My Orders</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <h1 class="text-3xl font-bold mb-2">Our Products</h1>
        @if(auth()->check() && auth()->user()->role === 'admin')
    <a href="{{ route('products.create') }}"
       style="background:#15803d;color:white;"
       class="inline-block px-5 py-3 rounded-lg font-bold mb-6">
        + Add New Product
    </a>
@endif
        <p class="text-gray-500 mb-8">
            Discover our healthcare and wellness products.
        </p>

        <!-- Search and Filters -->
        <form action="{{ route('products.index') }}" method="GET"
              class="bg-white p-6 rounded-xl shadow-sm mb-10">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <!-- Search -->
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search products..."
                    class="border-gray-300 rounded-lg">

                <!-- Category -->
                <select name="category_id" class="border-gray-300 rounded-lg">
                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Brand -->
                <select name="brand_id" class="border-gray-300 rounded-lg">
                    <option value="">All Brands</option>

                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>

                <!-- Sorting -->
                <select name="sort" class="border-gray-300 rounded-lg">
                    <option value="">Latest</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>
                        Name
                    </option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                        Price: Low to High
                    </option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                        Price: High to Low
                    </option>
                </select>

            </div>

            <div class="flex flex-wrap gap-3 mt-5">
    <button type="submit"
    style="background-color: #15803d; color: white; display: inline-block;"
    class="font-bold px-6 py-3 rounded-lg shadow cursor-pointer">
    <span style="color: white !important;">Apply Filters</span>
</button>

    <a href="{{ route('products.index') }}"
       class="inline-block bg-gray-200 text-gray-800 font-semibold px-6 py-3 rounded-lg hover:bg-gray-300">
        Reset
    </a>
</div>
        </form>

        <!-- Products -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">Available Products</h2>
            <p class="text-gray-500">{{ $products->total() }} products found</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @forelse($products as $product)

                <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">

                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                            No image available
                        </div>
                    @endif

                    <div class="p-5">

                        <p class="text-sm text-green-700">
                            {{ $product->category->name }}
                        </p>

                        <h3 class="text-lg font-semibold mt-1">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $product->brand->name }}
                        </p>

                        <p class="text-xl font-bold mt-3">
                            {{ number_format($product->price, 3) }} TND
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            Stock: {{ $product->stock }}
                        </p>

                        <a href="{{ route('products.show', $product->id) }}"
   style="background-color: #15803d; color: white;"
   class="block text-center font-bold py-3 rounded-lg mt-4">
    <span style="color: white !important;">View Details</span>
</a>
@if(auth()->check() && auth()->user()->role === 'admin')
    <div class="flex gap-2 mt-3">
        <a href="{{ route('products.edit', $product->id) }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            Edit
        </a>

        <form action="{{ route('products.destroy', $product->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this product?')">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg">
                Delete
            </button>
        </form>
    </div>
@endif

                    </div>
                </div>

            @empty

                <p class="text-gray-500 col-span-4">
                    No products found. Try changing your search or filters.
                </p>

            @endforelse

        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $products->links() }}
        </div>

    </main>

    <footer class="bg-gray-900 text-white text-center py-6 mt-12">
        © {{ date('Y') }} PharmaCare. All rights reserved.
    </footer>

</body>
</html>
