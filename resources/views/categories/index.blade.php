
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap justify-between items-end gap-5 mb-10">
                <div>
                    <span class="text-green-700 font-semibold text-sm uppercase tracking-wider">
                        Find What You Need
                    </span>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">
                        Product Categories
                        <span class="text-green-600">✦</span>
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Explore our products and discover what suits your needs.
                    </p>
                </div>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('categories.create') }}"
                       class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-6 py-3 rounded-xl transition shadow-sm">
                        + Add New Category
                    </a>
                @endif
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($categories->count())

                <div class="mb-6">
                    <p class="text-gray-600">
                        Explore
                        <span class="font-bold text-green-700">{{ $categories->total() }}</span>
                        product categories.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

                    @foreach($categories as $category)

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-300">

                            <div class="bg-green-50 p-7 flex items-center gap-4">

                                <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center">
                                    <span class="text-3xl">
                                        @switch(strtolower($category->name))
                                            @case('medicines')
                                                💊
                                                @break

                                            @case('vitamins & supplements')
                                                🌿
                                                @break

                                            @case('personal care')
                                                🧴
                                                @break

                                            @case('medical equipment')
                                                🩺
                                                @break

                                            @default
                                                🏷️
                                        @endswitch
                                    </span>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-xl font-extrabold text-gray-900 break-words">
                                        {{ $category->name }}
                                    </h2>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Product Category
                                    </p>
                                </div>

                            </div>

                            <div class="p-6">

                                <div class="flex items-center justify-between mb-6">
                                    <span class="text-gray-500 text-sm">
                                        Available Products
                                    </span>

                                    <span class="bg-green-100 text-green-800 font-bold text-sm px-4 py-2 rounded-full">
                                        {{ $category->products_count }}
                                        {{ $category->products_count == 1 ? 'Product' : 'Products' }}
                                    </span>
                                </div>

                                <a href="{{ route('categories.show', $category->id) }}"
                                   class="block text-center bg-green-700 hover:bg-green-800 text-white font-bold py-3 rounded-xl transition mb-4">
                                    View Products →
                                </a>

                                @if(auth()->check() && auth()->user()->role === 'admin')

                                    <div class="flex items-center justify-center gap-5 pt-4 border-t border-gray-100">

                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="text-blue-600 hover:text-blue-800 font-semibold text-sm transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this category?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 font-semibold text-sm transition">
                                                Delete
                                            </button>
                                        </form>

                                    </div>

                                @endif

                            </div>
                        </div>

                    @endforeach

                </div>

                <div class="mt-10">
                    {{ $categories->links() }}
                </div>

            @else

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">

                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-4xl">🏷️</span>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        No Categories Available
                    </h2>

                    <p class="text-gray-500 mb-7">
                        There are no product categories registered yet.
                    </p>

                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('categories.create') }}"
                           class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-7 py-3 rounded-xl transition">
                            + Add Your First Category
                        </a>
                    @else
                        <a href="{{ route('products.index') }}"
                           class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-7 py-3 rounded-xl transition">
                            Explore Products
                        </a>
                    @endif

                </div>

            @endif

        </div>
    </div>
</x-app-layout>
