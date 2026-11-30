
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brands | PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">

<nav class="bg-green-700 text-white px-8 py-4 flex justify-between">
    <a href="{{ route('home') }}" class="text-2xl font-bold">PharmaCare</a>
    <div class="flex gap-6">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('products.index') }}">Products</a>
        <a href="{{ route('categories.index') }}">Categories</a>
        <a href="{{ route('brands.index') }}">Brands</a>
    </div>
</nav>

<main class="max-w-6xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-8">Product Brands</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('brands.create') }}"
           style="background-color:#15803d;color:white;"
           class="inline-block px-5 py-3 rounded-lg font-bold mb-8">
            Add New Brand
        </a>
    @endif

    @if($brands->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($brands as $brand)
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-xl font-bold">{{ $brand->name }}</h2>
                    <p class="text-gray-600 mt-2">
                        {{ $brand->products_count }} products
                    </p>

                    <div class="flex gap-4 mt-5">
                        <a href="{{ route('brands.show', $brand->id) }}"
                           class="text-green-700 font-semibold">
                            View Products
                        </a>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <a href="{{ route('brands.edit', $brand->id) }}"
                               class="text-blue-600">Edit</a>

                            <form action="{{ route('brands.destroy', $brand->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Delete this brand?')"
                                        class="text-red-600">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $brands->links() }}
        </div>
    @else
        <p class="text-gray-600">No brands available yet.</p>
    @endif
</main>

<footer class="bg-gray-900 text-white text-center py-6">
    PharmaCare © {{ date('Y') }}. All rights reserved.
</footer>

</body>
</html>
