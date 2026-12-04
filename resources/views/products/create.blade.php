
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-green-700">
            PharmaCare
        </a>

        <div class="flex items-center gap-5 text-sm font-medium">
            <a href="{{ route('home') }}" class="hover:text-green-700">Home</a>
            <a href="{{ route('products.index') }}" class="text-green-700">Products</a>
            <a href="{{ route('categories.index') }}" class="hover:text-green-700">Categories</a>
            <a href="{{ route('brands.index') }}" class="hover:text-green-700">Brands</a>

            @auth
                <a href="{{ route('admin.dashboard') }}" class="hover:text-green-700">Dashboard</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:text-red-700">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<section class="bg-gradient-to-r from-green-800 to-green-600 text-white">
    <div class="max-w-5xl mx-auto px-6 py-10">
        <p class="text-green-100 font-semibold text-sm mb-2">PRODUCT MANAGEMENT</p>
        <h1 class="text-3xl md:text-4xl font-bold mb-2">Add New Product</h1>
        <p class="text-green-50">Add a new item to your PharmaCare collection.</p>
    </div>
</section>

<main class="max-w-5xl mx-auto px-6 py-10">

    <div class="mb-6">
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 text-green-700 font-semibold hover:text-green-900">
            <span>←</span> Back to Products
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="p-6 md:p-8 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-900">Product Information</h2>
            <p class="text-sm text-gray-500 mt-1">
                Complete the fields below to create a new product.
            </p>
        </div>

        <div class="p-6 md:p-8">

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
                    <p class="font-bold mb-2">Please correct the following errors:</p>
                    @foreach($errors->all() as $error)
                        <p class="text-sm">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('products.store') }}" method="POST"
                  enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <h3 class="text-sm font-bold text-green-700 uppercase tracking-wider mb-4">
                        Basic Information
                    </h3>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Product Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name') }}" required
                               placeholder="Enter product name"
                               class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Category <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" id="category_id" required
                                class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                            <option value="">Select category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="brand_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            Brand <span class="text-red-500">*</span>
                        </label>
                        <select name="brand_id" id="brand_id" required
                                class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                            <option value="">Select brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}"
                                    @selected(old('brand_id') == $brand->id)>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4"
                              placeholder="Write a short product description..."
                              class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">{{ old('description') }}</textarea>
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-bold text-green-700 uppercase tracking-wider mb-4">
                        Pricing & Inventory
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">
                                Price (TND) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="price" id="price"
                                       step="0.001" min="0.001"
                                       value="{{ old('price') }}" required
                                       placeholder="0.000"
                                       class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                            </div>
                        </div>

                        <div>
                            <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">
                                Stock Quantity <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="stock" id="stock"
                                   min="0" value="{{ old('stock', 0) }}" required
                                   placeholder="0"
                                   class="w-full rounded-xl border-gray-300 focus:border-green-600 focus:ring-green-600">
                        </div>

                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-bold text-green-700 uppercase tracking-wider mb-4">
                        Product Image
                    </h3>

                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                        Upload Image
                    </label>

                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full rounded-xl border border-gray-300 bg-gray-50 p-3 text-sm
                                  file:mr-4 file:rounded-lg file:border-0 file:bg-green-100
                                  file:px-4 file:py-2 file:font-semibold file:text-green-800
                                  hover:file:bg-green-200">

                    <p class="text-xs text-gray-500 mt-2">
                        Choose an image that clearly represents your product.
                    </p>
                </div>

                <div class="border-t border-gray-100 pt-6 flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                            class="bg-green-700 text-white px-7 py-3 rounded-xl font-bold hover:bg-green-800 transition">
                        Save Product
                    </button>

                    <a href="{{ route('products.index') }}"
                       class="bg-gray-100 text-gray-700 px-7 py-3 rounded-xl font-semibold text-center hover:bg-gray-200 transition">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</main>

<footer class="bg-gray-900 text-gray-300 mt-12">
    <div class="max-w-7xl mx-auto px-6 py-8 text-center">
        <p class="text-xl font-bold text-white mb-2">PharmaCare</p>
        <p class="text-sm">Your health, our priority.</p>
        <p class="text-xs text-gray-500 mt-4">
            © {{ date('Y') }} PharmaCare. All rights reserved.
        </p>
    </div>
</footer>

</body>
</html>
