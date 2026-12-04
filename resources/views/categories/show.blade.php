
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="mb-8">
            <a href="{{ route('categories.index') }}"
               class="text-green-700 hover:text-green-900 font-medium">
                ← Back to Categories
            </a>
        </div>

        <div class="bg-gradient-to-r from-green-700 to-emerald-500 rounded-3xl p-8 md:p-12 text-white mb-10 shadow-lg">
            <div class="flex items-center gap-5">
                <div class="bg-white/20 rounded-2xl p-5 text-5xl">
                    @switch($category->name)
                        @case('Medicines')
                            💊
                            @break
                        @case('Vitamins & Supplements')
                            🌿
                            @break
                        @case('Personal Care')
                            🧴
                            @break
                        @case('Medical Equipment')
                            🩺
                            @break
                        @default
                            🏷️
                    @endswitch
                </div>

                <div>
                    <p class="text-green-100 text-sm font-semibold uppercase tracking-wider">
                        PharmaCare Category
                    </p>

                    <h1 class="text-3xl md:text-4xl font-bold mt-2">
                        {{ $category->name }}
                    </h1>

                    <p class="text-green-50 mt-3">
                        {{ $category->products->count() }}
                        {{ $category->products->count() === 1 ? 'product' : 'products' }}
                        available in this category
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Products</h2>
                <p class="text-gray-500 mt-1">Explore products in this category.</p>
            </div>
        </div>

        @if($category->products->isEmpty())

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
                <div class="text-5xl mb-4">📦</div>
                <h3 class="text-xl font-bold text-gray-800">No products yet</h3>
                <p class="text-gray-500 mt-2">
                    There are currently no products in this category.
                </p>

                <a href="{{ route('products.index') }}"
                   class="inline-block mt-6 bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-xl font-semibold transition">
                    Browse All Products
                </a>
            </div>

        @else

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                @foreach($category->products as $product)

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition overflow-hidden">

                        <a href="{{ route('products.show', $product->id) }}">
                            <div class="h-52 bg-gray-50 flex items-center justify-center p-4">

                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="h-full w-full object-contain">
                                @else
                                    <div class="text-6xl">💊</div>
                                @endif

                            </div>
                        </a>

                        <div class="p-5">

                            <a href="{{ route('products.show', $product->id) }}"
                               class="text-lg font-bold text-gray-800 hover:text-green-700 transition">
                                {{ $product->name }}
                            </a>

                            <p class="text-gray-500 text-sm mt-2 line-clamp-2">
                                {{ $product->description ?? 'Quality product available at PharmaCare.' }}
                            </p>

                            <div class="flex items-center justify-between mt-5">
                                <span class="text-xl font-bold text-green-700">
                                    {{ number_format($product->price, 3) }} TND
                                </span>

                                @if($product->stock > 0)
                                    <span class="text-xs font-semibold bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        In Stock
                                    </span>
                                @else
                                    <span class="text-xs font-semibold bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                        Out of Stock
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('products.show', $product->id) }}"
                               class="block text-center mt-5 bg-green-700 hover:bg-green-800 text-white py-3 rounded-xl font-semibold transition">
                                View Product
                            </a>

                        </div>
                    </div>

                @endforeach

            </div>

        @endif

    </div>
</x-app-layout>
