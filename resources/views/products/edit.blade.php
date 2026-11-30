
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | PharmaCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
<div class="max-w-3xl mx-auto p-8">
    <h1 class="text-3xl font-bold mb-6">Edit Product</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST"
          enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold">Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                   required class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-semibold">Category</label>
            <select name="category_id" required class="w-full border rounded p-2">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold">Brand</label>
            <select name="brand_id" required class="w-full border rounded p-2">
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}"
                        @selected(old('brand_id', $product->brand_id) == $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded p-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Price (TND)</label>
            <input type="number" name="price" step="0.001" min="0.001"
                   value="{{ old('price', $product->price) }}" required
                   class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-semibold">Stock</label>
            <input type="number" name="stock" min="0"
                   value="{{ old('stock', $product->stock) }}" required
                   class="w-full border rounded p-2">
        </div>

        @if($product->image)
            <div>
                <p class="font-semibold mb-2">Current Image</p>
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="w-32 h-32 object-cover rounded">
            </div>
        @endif

        <div>
            <label class="block font-semibold">Change Image (optional)</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border rounded p-2">
        </div>

        <button type="submit" style="background:#15803d;color:white"
                class="px-6 py-3 rounded font-bold">
            Update Product
        </button>

        <a href="{{ route('products.index') }}" class="ml-3 text-gray-600">Cancel</a>
    </form>
</div>
</body>
</html>
