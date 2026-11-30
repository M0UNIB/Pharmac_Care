
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-green-700">
                PharmaCare
            </a>
            <div class="flex gap-5">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('categories.index') }}">Categories</a>
                <a href="{{ route('brands.index') }}">Brands</a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto py-10 px-4">

        <h1 class="text-3xl font-bold mb-8">Product Categories</h1>
        @if(auth()->check() && auth()->user()->role === 'admin')
    <a href="{{ route('categories.create') }}"
       style="background:#15803d;color:white;padding:10px 16px;border-radius:8px;">
        + Add New Category
    </a> 
@endif

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif
        

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($categories as $category)
                <div class="bg-white rounded-lg shadow p-6">

                    <h2 class="text-xl font-bold text-gray-800">
                        {{ $category->name }}
                    </h2>

                    <p class="text-gray-500 mt-3">
                        {{ $category->products_count }}
                        {{ $category->products_count === 1 ? 'product' : 'products' }}
                    </p>

                    <a href="{{ route('categories.show', $category->id) }}"
                       style="background-color: #15803d; color: white;"
                       class="block text-center mt-5 py-2 rounded-lg font-semibold">
                        <span style="color: white !important;">View Products</span>
                    </a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <div class="flex gap-4 mt-4">
                                <a href="{{ route('categories.edit', $category->id) }}"
                                   class="text-blue-600 font-semibold">
                                    Edit
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600 font-semibold">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth

                </div>
            @empty
                <p class="text-gray-500">No categories available.</p>
            @endforelse

        </div>

        <div class="mt-8">
            {{ $categories->links() }}
        </div>

    </div>

    <footer class="bg-gray-900 text-white text-center py-6">
        © {{ date('Y') }} PharmaCare. All rights reserved.
    </footer>

</body>
</html>
