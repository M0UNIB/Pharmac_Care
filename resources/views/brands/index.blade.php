
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap justify-between items-end gap-5 mb-10">
                <div>
                    <span class="text-green-700 font-semibold text-sm uppercase tracking-wider">
                        Trusted Names
                    </span>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">
                        Our Product Brands
                        <span class="text-green-600">✦</span>
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Discover the brands available in our pharmacy.
                    </p>
                </div>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('brands.create') }}"
                       class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-6 py-3 rounded-xl transition shadow-sm">
                        + Add New Brand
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

            @if($brands->count())

                <div class="mb-6">
                    <p class="text-gray-600">
                        Showing
                        <span class="font-bold text-green-700">{{ $brands->total() }}</span>
                        available brands.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

                    @foreach($brands as $brand)

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-300">

                            <div class="bg-green-50 p-7 flex items-center gap-4">
                                <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center">
                                    <span class="text-3xl font-extrabold text-green-700">
                                        {{ strtoupper(substr($brand->name, 0, 1)) }}
                                    </span>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-xl font-extrabold text-gray-900 break-words">
                                        {{ $brand->name }}
                                    </h2>

                                    <p class="text-sm text-gray-500 mt-1">
                                        Pharmacy Brand
                                    </p>
                                </div>
                            </div>

                            <div class="p-6">

                                <div class="flex items-center justify-between mb-6">
                                    <span class="text-gray-500 text-sm">
                                        Available Products
                                    </span>

                                    <span class="bg-green-100 text-green-800 font-bold text-sm px-4 py-2 rounded-full">
                                        {{ $brand->products_count }}
                                        {{ $brand->products_count == 1 ? 'Product' : 'Products' }}
                                    </span>
                                </div>

                                <a href="{{ route('brands.show', $brand->id) }}"
                                   class="block text-center bg-green-700 hover:bg-green-800 text-white font-bold py-3 rounded-xl transition mb-4">
                                    View Products →
                                </a>

                                @if(auth()->check() && auth()->user()->role === 'admin')

                                    <div class="flex items-center justify-center gap-5 pt-4 border-t border-gray-100">

                                        <a href="{{ route('brands.edit', $brand->id) }}"
                                           class="text-blue-600 hover:text-blue-800 font-semibold text-sm transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('brands.destroy', $brand->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this brand?')">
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
                    {{ $brands->links() }}
                </div>

            @else

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">

                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-4xl">🏷️</span>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        No Brands Available
                    </h2>

                    <p class="text-gray-500 mb-7">
                        There are no brands registered in our pharmacy yet.
                    </p>

                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('brands.create') }}"
                           class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-7 py-3 rounded-xl transition">
                            + Add Your First Brand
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
