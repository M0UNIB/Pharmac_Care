
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <!-- Navigation -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-green-700">
                PharmaCare
            </a>

            <div class="flex gap-5 items-center">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('categories.index') }}">Categories</a>

                @auth
                    <a href="{{ route('cart.index') }}">Cart</a>
                    <a href="{{ route('favorites.index') }}">Favorites</a>
                    <a href="{{ route('orders.index') }}">My Orders</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Messages -->
    <div class="max-w-6xl mx-auto px-4 pt-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </div>

    <!-- Product Details -->
    <div class="max-w-6xl mx-auto py-10 px-4">

        <a href="{{ route('products.index') }}"
           class="text-green-700 font-semibold">
            ← Back to Products
        </a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 bg-white rounded-lg shadow p-8 mt-6">

            <!-- Product Image -->
            <div>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-80 object-cover rounded-lg">
                @else
                    <div class="w-full h-80 bg-green-50 flex items-center justify-center rounded-lg">
                        <span class="text-7xl">💊</span>
                    </div>
                @endif
            </div>

            <!-- Product Information -->
            <div>
                <p class="text-green-700 font-semibold">
                    {{ $product->category->name }}
                </p>

                <h1 class="text-3xl font-bold mt-2">
                    {{ $product->name }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Brand: {{ $product->brand->name }}
                </p>

                <p class="text-3xl font-bold text-green-700 mt-6">
                    {{ number_format($product->price, 3) }} TND
                </p>

                <p class="text-gray-600 mt-6">
                    {{ $product->description }}
                </p>

                <p class="mt-4 font-semibold">
                    Stock:
                    @if($product->stock > 0)
                        <span class="text-green-600">
                            {{ $product->stock }} available
                        </span>
                    @else
                        <span class="text-red-600">Out of stock</span>
                    @endif
                </p>

                <!-- Cart and Favorites -->
                @auth
                    @if($product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST" class="mt-6">
                            @csrf

                            <input type="hidden" name="product_id"
                                   value="{{ $product->id }}">

                            <label class="block font-semibold mb-2">
                                Quantity
                            </label>

                            <input type="number"
                                   name="quantity"
                                   value="1"
                                   min="1"
                                   max="{{ $product->stock }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">

                            <button type="submit"
                                style="background-color: #15803d; color: white;"
                                class="block w-full mt-4 font-bold py-3 rounded-lg">
                                <span style="color: white !important;">
                                    Add to Cart
                                </span>
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('favorites.store') }}" method="POST" class="mt-3">
                        @csrf

                        <input type="hidden" name="product_id"
                               value="{{ $product->id }}">

                        <button type="submit"
                            style="background-color: white; color: #15803d;"
                            class="w-full border border-green-700 font-semibold py-3 rounded-lg">
                            <span style="color: #15803d !important;">
                                Add to Favorites
                            </span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="block mt-6 text-center bg-green-700 text-white py-3 rounded-lg">
                        Login to Purchase
                    </a>
                @endauth

            </div>
        </div>
    </div>

    <!-- Customer Reviews -->
    <div class="max-w-6xl mx-auto px-4 pb-12">

        <h2 class="text-2xl font-bold mb-6">
            Customer Reviews
        </h2>

        @if($product->reviews->isEmpty())
            <p class="text-gray-500 mb-6">
                No reviews yet. Be the first to review this product!
            </p>
        @else
            @foreach($product->reviews as $review)
                <div class="bg-white rounded-lg shadow p-5 mb-4">

                    <div class="flex justify-between items-center">
                        <strong>{{ $review->user->name }}</strong>

                        <span class="text-yellow-500">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        </span>
                    </div>

                    @if($review->comment)
                        <p class="text-gray-600 mt-3">
                            {{ $review->comment }}
                        </p>
                    @endif

                    <p class="text-gray-400 text-sm mt-3">
                        {{ $review->created_at->format('d M Y') }}
                    </p>

                    @auth
                        @if(auth()->id() === $review->user_id)
                            <form action="{{ route('reviews.destroy', $review->id) }}"
                                  method="POST" class="mt-3">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 font-semibold">
                                    Delete Review
                                </button>
                            </form>
                        @endif
                    @endauth

                </div>
            @endforeach
        @endif

        <!-- Write a Review -->
        @auth
            <div class="bg-white rounded-lg shadow p-6 mt-8">

                <h3 class="text-xl font-bold mb-4">
                    Write a Review
                </h3>

                <form action="{{ route('reviews.store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="product_id"
                           value="{{ $product->id }}">

                    <label class="block font-semibold mb-2">
                        Rating
                    </label>

                    <select name="rating" required
                            class="w-full rounded-lg border-gray-300 mb-4">
                        <option value="">Choose a rating</option>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Very Good</option>
                        <option value="3">3 - Good</option>
                        <option value="2">2 - Fair</option>
                        <option value="1">1 - Poor</option>
                    </select>

                    <label class="block font-semibold mb-2">
                        Comment
                    </label>

                    <textarea name="comment"
                              rows="4"
                              maxlength="1000"
                              class="w-full rounded-lg border-gray-300 mb-4"
                              placeholder="Share your experience...">{{ old('comment') }}</textarea>

                    <button type="submit"
                        style="background-color: #15803d; color: white;"
                        class="px-6 py-3 rounded-lg font-bold">
                        <span style="color: white !important;">
                            Submit Review
                        </span>
                    </button>
                </form>

            </div>
        @else
            <p class="mt-6">
                <a href="{{ route('login') }}"
                   class="text-green-700 font-semibold">
                    Login to write a review
                </a>
            </p>
        @endauth

    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-6">
        <p>© {{ date('Y') }} PharmaCare. All rights reserved.</p>
    </footer>

</body>
</html>
