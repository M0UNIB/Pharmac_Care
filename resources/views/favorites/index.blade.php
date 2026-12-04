
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-10">
                <span class="text-green-700 font-semibold text-sm uppercase tracking-wider">
                    Your Collection
                </span>

                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">
                    My Favorites
                    <span class="text-green-600">♥</span>
                </h1>

                <p class="text-gray-500 mt-2">
                    Keep track of the products you love.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($favorites->isEmpty())

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-4xl text-green-600">♥</span>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        Your favorites list is empty
                    </h2>

                    <p class="text-gray-500 mb-7">
                        You haven't saved any products yet. Explore our collection and find something you love!
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-7 py-3 rounded-xl transition shadow-sm">
                        Explore Products
                    </a>
                </div>

            @else

                <div class="flex items-center justify-between mb-6">
                    <p class="text-gray-600">
                        You have
                        <span class="font-bold text-green-700">{{ $favorites->total() }}</span>
                        favorite products.
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="text-green-700 hover:text-green-900 font-semibold text-sm">
                        Continue Shopping →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

                    @foreach($favorites as $product)

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-300">

                            <div class="h-52 bg-gray-50 flex items-center justify-center overflow-hidden relative">

                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-contain p-5">
                                @else
                                    <span class="text-6xl">💊</span>
                                @endif

                                <span class="absolute top-4 right-4 bg-red-50 text-red-600 rounded-full w-10 h-10 flex items-center justify-center text-xl shadow-sm">
                                    ♥
                                </span>
                            </div>

                            <div class="p-6">

                                <p class="text-sm text-gray-500 mb-2">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </p>

                                <h2 class="text-xl font-bold text-gray-900 mb-3">
                                    {{ $product->name }}
                                </h2>

                                <div class="flex items-center justify-between mb-5">
                                    <p class="text-xl font-extrabold text-green-700">
                                        {{ number_format($product->price, 3) }}
                                        <span class="text-sm font-semibold">TND</span>
                                    </p>

                                    @if($product->stock > 0)
                                        <span class="bg-green-50 text-green-700 text-xs font-bold px-3 py-2 rounded-full">
                                            In Stock
                                        </span>
                                    @else
                                        <span class="bg-red-50 text-red-600 text-xs font-bold px-3 py-2 rounded-full">
                                            Out of Stock
                                        </span>
                                    @endif
                                </div>

                                <a href="{{ route('products.show', $product->id) }}"
                                   class="block text-center bg-green-700 hover:bg-green-800 text-white font-bold py-3 rounded-xl transition mb-3">
                                    View Details
                                </a>

                                <form action="{{ route('favorites.destroy', $product->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="w-full border border-red-200 text-red-600 hover:bg-red-50 font-semibold py-3 rounded-xl transition">
                                        ♥ Remove from Favorites
                                    </button>
                                </form>

                            </div>
                        </div>

                    @endforeach

                </div>

                <div class="mt-10">
                    {{ $favorites->links() }}
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
