
<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">

        <h1 class="text-3xl font-bold mb-8">My Favorites</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($favorites->isEmpty())

            <div class="bg-white p-8 rounded shadow text-center">
                <p class="text-gray-600 mb-4">
                    You haven't added any favorites yet.
                </p>

                <a href="{{ route('products.index') }}"
                   class="font-bold text-green-700">
                    Explore Products
                </a>
            </div>

        @else

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @foreach($favorites as $product)

                    <div class="bg-white rounded-lg shadow p-6">

                        <h2 class="text-xl font-bold mb-2">
                            {{ $product->name }}
                        </h2>

                        <p class="text-gray-500 mb-2">
                            {{ $product->category->name }}
                        </p>

                        <p class="text-green-700 font-bold text-lg mb-4">
                            {{ number_format($product->price, 3) }} TND
                        </p>

                        <a href="{{ route('products.show', $product->id) }}"
                           style="background-color: #15803d; color: white;"
                           class="block text-center py-2 rounded mb-3 font-bold">
                            <span style="color: white !important;">
                                View Details
                            </span>
                        </a>

                        <form action="{{ route('favorites.destroy', $product->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    style="background-color: #dc2626; color: white;"
                                    class="w-full py-2 rounded font-bold">
                                <span style="color: white !important;">
                                    Remove from Favorites
                                </span>
                            </button>
                        </form>

                    </div>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $favorites->links() }}
            </div>

        @endif

    </div>
</x-app-layout>
