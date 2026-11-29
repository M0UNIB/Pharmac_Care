
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navigation -->
    <nav class="bg-white shadow-sm px-8 py-5 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-green-700">
            PharmaCare
        </a>

        <div class="flex gap-6 items-center">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>

            @auth
                <a href="{{ route('cart.index') }}">Cart</a>
                <a href="{{ route('favorites.index') }}">Favorites</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-12">

        <!-- Breadcrumb -->
        <div class="mb-8 text-sm text-gray-500">
            <a href="{{ route('products.index') }}" class="hover:text-green-700">
                Products
            </a>
            / {{ $product->name }}
        </div>

        <!-- Product Information -->
        <div class="bg-white rounded-xl shadow-sm p-8 grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- Image -->
            <div>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-96 object-cover rounded-lg">
                @else
                    <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center text-gray-500">
                        No image available
                    </div>
                @endif
            </div>

            <!-- Details -->
            <div>
                <p class="text-green-700 font-semibold">
                    {{ $product->category->name }}
                </p>

                <h1 class="text-3xl font-bold mt-3">
                    {{ $product->name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Brand: {{ $product->brand->name }}
                </p>

                <p class="text-3xl font-bold text-green-700 mt-6">
                    {{ number_format($product->price, 3) }} TND
                </p>

                <p class="mt-5 text-gray-600">
                    {{ $product->description ?? 'No description available.' }}
                </p>

                <p class="mt-5">
                    @if($product->stock > 0)
                        <span class="text-green-700 font-semibold">
                            In Stock ({{ $product->stock }} available)
                        </span>
                    @else
                        <span class="text-red-600 font-semibold">
                            Out of Stock
                        </span>
                    @endif
                </p>

                <!-- Add to Cart -->
                @auth
                    @if($product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST" class="mt-8">
                            @csrf

                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <label for="quantity" class="block font-semibold mb-2">
                                Quantity
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                value="1"
                                min="1"
                                max="{{ $product->stock }}"
                                required
                                class="border border-gray-300 rounded-lg px-4 py-2 w-28">

                            <button type="submit"
    style="background-color: #15803d; color: white;"
    class="block w-full mt-4 font-bold py-3 rounded-lg">
    <span style="color: white !important;">Add to Cart</span>
</button>
                        </form>
                    @endif

                    <!-- Add to Favorites -->
                    <form action="{{ route('favorites.store') }}" method="POST" class="mt-3">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <button type="submit"
    style="background-color: #ffffff; color: #15803d;"
    class="w-full border border-green-700 font-semibold py-3 rounded-lg mt-3">
    <span style="color: #15803d !important;">Add to Favorites</span>
</button>
                    </form>

                @else
                    <a href="{{ route('login') }}"
                       class="block text-center mt-8 bg-green-700 text-white font-bold py-3 rounded-lg hover:bg-green-800">
                        Login to Purchase
                    </a>
                @endauth

            </div>
        </div>

        <!-- Back to Products -->
        <div class="mt-8">
            <a href="{{ route('products.index') }}"
               class="text-green-700 font-semibold hover:underline">
                ← Back to Products
            </a>
        </div>

    </main>

    <footer class="bg-gray-900 text-white text-center py-6 mt-12">
        © {{ date('Y') }} PharmaCare. All rights reserved.
    </footer>

</body>
</html>
