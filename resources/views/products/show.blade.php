
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center flex-wrap gap-4">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold text-green-700">
                PharmaCare<span class="text-green-500">.</span>
            </a>

            <div class="flex gap-5 items-center flex-wrap text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>
                <a href="{{ route('products.index') }}" class="text-green-700">Products</a>
                <a href="{{ route('categories.index') }}" class="hover:text-green-700">Categories</a>
                <a href="{{ route('brands.index') }}" class="hover:text-green-700">Brands</a>

                @auth
                    <a href="{{ route('cart.index') }}" class="hover:text-green-700">Cart</a>
                    <a href="{{ route('favorites.index') }}" class="hover:text-green-700">Favorites</a>
                    <a href="{{ route('orders.index') }}" class="hover:text-green-700">My Orders</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-green-700">Login</a>
                    <a href="{{ route('register') }}"
                       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 pt-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 border-l-4 border-green-600 p-4 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 border-l-4 border-red-600 p-4 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 border-l-4 border-red-600 p-4 rounded-lg mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

    </div>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 text-green-700 font-semibold hover:text-green-900 mb-7">
            ← Back to Products
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-10">

            <div class="bg-green-50 rounded-2xl overflow-hidden flex items-center justify-center min-h-80">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-96 object-contain p-6">
                @else
                    <div class="h-96 flex flex-col items-center justify-center text-green-700">
                        <span class="text-8xl">💊</span>
                        <p class="mt-4 text-slate-500">No product image available</p>
                    </div>
                @endif
            </div>

            <div class="flex flex-col justify-center">

                <span class="inline-block bg-green-100 text-green-800 text-sm font-bold px-4 py-2 rounded-full w-fit">
                    {{ $product->category->name }}
                </span>

                <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-5">
                    {{ $product->name }}
                </h1>

                <p class="text-slate-500 mt-3">
                    Brand: <span class="font-semibold text-slate-700">{{ $product->brand->name }}</span>
                </p>

                @if($product->reviews->count() > 0)
                    <div class="flex items-center gap-3 mt-5">
                        <span class="text-2xl font-bold text-slate-800">
                            {{ number_format($product->reviews->avg('rating'), 1) }}
                        </span>

                        <span style="color: #eab308; font-size: 23px;">
                            @for($i = 1; $i <= 5; $i++)
                                {{ $i <= round($product->reviews->avg('rating')) ? '★' : '☆' }}
                            @endfor
                        </span>

                        <span class="text-sm text-slate-500">
                            ({{ $product->reviews->count() }} reviews)
                        </span>
                    </div>
                @else
                    <p class="text-sm text-slate-400 mt-5">No reviews yet</p>
                @endif

                <p class="text-3xl font-extrabold text-green-700 mt-7">
                    {{ number_format($product->price, 3) }} TND
                </p>

                <div class="border-t border-slate-100 my-6"></div>

                <h3 class="font-bold text-slate-800 mb-2">Product Description</h3>

                <p class="text-slate-600 leading-7">
                    {{ $product->description ?: 'No description available for this product.' }}
                </p>

                <div class="mt-6">
                    @if($product->stock > 0)
                        <span class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-bold">
                            <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                            {{ $product->stock }} available
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-bold">
                            <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                            Out of stock
                        </span>
                    @endif
                </div>

                @auth
                    @if($product->stock > 0)
                        <form action="{{ route('cart.store') }}" method="POST" class="mt-7">
                            @csrf

                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <label class="block font-bold mb-2">Quantity</label>

                            <input type="number"
                                   name="quantity"
                                   value="1"
                                   min="1"
                                   max="{{ $product->stock }}"
                                   required
                                   class="w-full rounded-xl border-slate-300 focus:border-green-600 focus:ring-green-600">

                            <button type="submit"
                                    class="w-full mt-4 bg-green-700 hover:bg-green-800 text-white font-bold py-4 rounded-xl transition">
                                Add to Cart
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('favorites.store') }}" method="POST" class="mt-3">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <button type="submit"
                                class="w-full border-2 border-green-700 text-green-700 hover:bg-green-50 font-bold py-3 rounded-xl transition">
                            ♡ Add to Favorites
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="block mt-7 text-center bg-green-700 hover:bg-green-800 text-white font-bold py-4 rounded-xl transition">
                        Login to Purchase
                    </a>
                @endauth

            </div>
        </div>

        <section class="mt-16">

            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900">
                    Customer Reviews
                </h2>
                <p class="text-slate-500 mt-2">
                    See what customers think about this product.
                </p>
            </div>

            @if($product->reviews->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center text-slate-500">
                    No reviews yet. Be the first to review this product!
                </div>
            @else

                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-7">
                    <div class="flex items-center gap-4 flex-wrap">
                        <span class="text-4xl font-extrabold text-slate-900">
                            {{ number_format($product->reviews->avg('rating'), 1) }}
                        </span>

                        <div>
                            <div style="color: #eab308; font-size: 25px;">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= round($product->reviews->avg('rating')) ? '★' : '☆' }}
                                @endfor
                            </div>

                            <p class="text-sm text-slate-500">
                                Based on {{ $product->reviews->count() }} customer reviews
                            </p>
                        </div>
                    </div>
                </div>

                @foreach($product->reviews as $review)
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-4">

                        <div class="flex justify-between items-center gap-4 flex-wrap">
                            <div>
                                <h3 class="font-bold text-slate-900">
                                    {{ $review->user->name }}
                                </h3>

                                <p class="text-sm text-slate-400 mt-1">
                                    {{ $review->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <span style="color: #eab308; font-size: 22px;">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            </span>
                        </div>

                        @if($review->comment)
                            <p class="text-slate-600 mt-5 leading-7">
                                {{ $review->comment }}
                            </p>
                        @endif

                        @auth
                            @if(auth()->id() === $review->user_id)
                                <form action="{{ route('reviews.destroy', $review->id) }}"
                                      method="POST" class="mt-5">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-semibold text-sm">
                                        Delete Review
                                    </button>
                                </form>
                            @endif
                        @endauth

                    </div>
                @endforeach

            @endif

            @auth
                @if(!$product->reviews->contains('user_id', auth()->id()))

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-7 mt-10">

                        <h3 class="text-2xl font-bold text-slate-900 mb-2">
                            Write a Review
                        </h3>

                        <p class="text-slate-500 mb-6">
                            Share your experience with this product.
                        </p>

                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf

                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <label class="block font-semibold mb-2">Rating</label>

                            <select name="rating" required
                                    class="w-full rounded-xl border-slate-300 mb-5 focus:border-green-600 focus:ring-green-600">
                                <option value="">Choose a rating</option>
                                <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 - Excellent</option>
                                <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 - Very Good</option>
                                <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 - Good</option>
                                <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 - Fair</option>
                                <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 - Poor</option>
                            </select>

                            <label class="block font-semibold mb-2">Comment</label>

                            <textarea name="comment"
                                      rows="4"
                                      maxlength="1000"
                                      class="w-full rounded-xl border-slate-300 mb-5 focus:border-green-600 focus:ring-green-600"
                                      placeholder="Share your experience...">{{ old('comment') }}</textarea>

                            <button type="submit"
                                    class="bg-green-700 hover:bg-green-800 text-white px-8 py-3 rounded-xl font-bold transition">
                                Submit Review
                            </button>
                        </form>

                    </div>

                @else
                    <p class="text-slate-500 mt-8">
                        You have already reviewed this product.
                    </p>
                @endif

            @else
                <p class="mt-8 text-slate-600">
                    <a href="{{ route('login') }}" class="text-green-700 font-bold hover:underline">
                        Login to write a review
                    </a>
                </p>
            @endauth

        </section>

    </main>

    <footer class="bg-green-950 text-green-100 text-center py-7 mt-10">
        <p>© {{ date('Y') }} PharmaCare. All rights reserved.</p>
    </footer>

</body>
</html>
