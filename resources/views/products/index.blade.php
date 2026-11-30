
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | PharmaCare</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0fdf4;
            color: #1f2937;
        }

        nav {
            background: #166534;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .nav-links a:hover {
            color: #bbf7d0;
        }

        main {
            max-width: 1250px;
            margin: auto;
            padding: 45px 20px;
            min-height: 75vh;
        }

        .page-header {
            margin-bottom: 30px;
        }

        h1 {
            color: #14532d;
            font-size: 34px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
        }

        .add-button {
            display: inline-block;
            background: #15803d;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 18px;
        }

        .add-button:hover {
            background: #166534;
        }

        .filter-box {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            margin-bottom: 35px;
        }

        .filter-box h2 {
            color: #14532d;
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: white;
            font-size: 14px;
            color: #374151;
        }

        input:focus, select:focus {
            outline: 2px solid #86efac;
            border-color: #16a34a;
        }

        .filter-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .apply-button, .reset-button {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .apply-button {
            background: #15803d;
            color: white;
        }

        .apply-button:hover {
            background: #166534;
        }

        .reset-button {
            background: #e5e7eb;
            color: #374151;
        }

        .reset-button:hover {
            background: #d1d5db;
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .results-header h2 {
            color: #14532d;
            font-size: 22px;
            margin: 0;
        }

        .results-count {
            color: #64748b;
            font-size: 14px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 23px;
        }

        .product-card {
            background: white;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 18px rgba(0,0,0,0.1);
        }

        .product-image {
            width: 100%;
            height: 205px;
            object-fit: cover;
            display: block;
            background: #dcfce7;
        }

        .no-image {
            width: 100%;
            height: 205px;
            background: #dcfce7;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #64748b;
        }

        .product-info {
            padding: 20px;
        }

        .category-name {
            color: #15803d;
            font-size: 13px;
            font-weight: bold;
        }

        .product-info h3 {
            color: #14532d;
            font-size: 19px;
            margin: 9px 0 6px;
        }

        .brand-name {
            color: #64748b;
            font-size: 14px;
        }

        .price {
            font-size: 21px;
            font-weight: bold;
            color: #166534;
            margin: 16px 0 8px;
        }

        .stock {
            font-size: 13px;
            color: #64748b;
        }

        .out-stock {
            color: #dc2626;
            font-weight: bold;
        }

        .view-button {
            display: block;
            background: #15803d;
            color: white;
            text-decoration: none;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 17px;
        }

        .view-button:hover {
            background: #166534;
        }

        .admin-actions {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .edit-button, .delete-button {
            border: none;
            color: white;
            padding: 9px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        .edit-button {
            background: #2563eb;
        }

        .delete-button {
            background: #dc2626;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 10px;
            color: #64748b;
            grid-column: 1 / -1;
        }

        .pagination {
            margin-top: 35px;
        }

        footer {
            background: #14532d;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media(max-width: 850px) {
            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            nav {
                padding: 18px 20px;
            }

            .nav-links {
                gap: 14px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('home') }}" class="logo">PharmaCare</a>

    <div class="nav-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('products.index') }}">Products</a>
        <a href="{{ route('categories.index') }}">Categories</a>
        <a href="{{ route('brands.index') }}">Brands</a>

        @auth
            <a href="{{ route('cart.index') }}">Cart</a>
            <a href="{{ route('favorites.index') }}">Favorites</a>
            <a href="{{ route('orders.index') }}">My Orders</a>
            <a href="{{ route('profile.edit') }}">Profile</a>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>

<main>

    <div class="page-header">
        <h1>Our Products</h1>

        <p class="subtitle">
            Discover our healthcare and wellness products.
        </p>

        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="add-button">
                + Add New Product
            </a>
        @endif
    </div>

    <!-- Search and Filters -->
    <form action="{{ route('products.index') }}"
          method="GET"
          class="filter-box">

        <h2>Find Your Products</h2>

        <div class="filter-grid">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search products..."
            >

            <select name="category_id">
                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="brand_id">
                <option value="">All Brands</option>

                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}"
                        {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>

            <select name="sort">
                <option value="">Latest</option>

                <option value="name"
                    {{ request('sort') == 'name' ? 'selected' : '' }}>
                    Name
                </option>

                <option value="price_low"
                    {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                    Price: Low to High
                </option>

                <option value="price_high"
                    {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                    Price: High to Low
                </option>
            </select>

        </div>

        <div class="filter-actions">
            <button type="submit" class="apply-button">
                Apply Filters
            </button>

            <a href="{{ route('products.index') }}" class="reset-button">
                Reset
            </a>
        </div>

    </form>

    <!-- Products -->
    <div class="results-header">
        <h2>Available Products</h2>

        <p class="results-count">
            {{ $products->total() }} products found
        </p>
    </div>

    <div class="product-grid">

        @forelse($products as $product)

            <div class="product-card">

                @if($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="product-image"
                    >
                @else
                    <div class="no-image">
                        No image available
                    </div>
                @endif

                <div class="product-info">

                    <p class="category-name">
                        {{ $product->category->name }}
                    </p>

                    <h3>{{ $product->name }}</h3>

                    <p class="brand-name">
                        {{ $product->brand->name }}
                    </p>

                    <p class="price">
                        {{ number_format($product->price, 3) }} TND
                    </p>

                    <p class="stock {{ $product->stock == 0 ? 'out-stock' : '' }}">
                        @if($product->stock > 0)
                            Stock: {{ $product->stock }}
                        @else
                            Out of stock
                        @endif
                    </p>

                    <a href="{{ route('products.show', $product->id) }}"
                       class="view-button">
                        View Details
                    </a>

                    @if(auth()->check() && auth()->user()->role === 'admin')

                        <div class="admin-actions">

                            <a href="{{ route('products.edit', $product->id) }}"
                               class="edit-button">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Delete
                                </button>
                            </form>

                        </div>

                    @endif

                </div>

            </div>

        @empty

            <div class="empty">
                No products found. Try changing your search or filters.
            </div>

        @endforelse

    </div>

    <div class="pagination">
        {{ $products->links() }}
    </div>

</main>

<footer>
    PharmaCare © {{ date('Y') }}. All rights reserved.
</footer>

</body>
</html>
