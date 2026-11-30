
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | PharmaCare</title>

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
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-links a:hover {
            color: #bbf7d0;
        }

        main {
            max-width: 1150px;
            margin: auto;
            padding: 45px 20px;
            min-height: 75vh;
        }

        h1 {
            color: #14532d;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .add-button {
            display: inline-block;
            background: #15803d;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .add-button:hover {
            background: #166534;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }

        .category-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-top: 4px solid #16a34a;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 18px rgba(0,0,0,0.1);
        }

        .category-card h2 {
            color: #14532d;
            font-size: 22px;
            margin: 0 0 12px;
        }

        .product-count {
            color: #64748b;
            margin-bottom: 22px;
        }

        .view-button {
            display: block;
            background: #15803d;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 11px;
            border-radius: 8px;
            font-weight: bold;
        }

        .view-button:hover {
            background: #166534;
        }

        .actions {
            display: flex;
            gap: 16px;
            margin-top: 18px;
        }

        .actions a,
        .actions button {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            padding: 0;
        }

        .edit {
            color: #2563eb;
            text-decoration: none;
        }

        .delete {
            color: #dc2626;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 10px;
            color: #64748b;
        }

        footer {
            background: #14532d;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media(max-width: 600px) {
            nav {
                padding: 18px 20px;
            }

            .nav-links {
                gap: 14px;
            }

            h1 {
                font-size: 27px;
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

        @if(auth()->check())
            <a href="{{ route('profile.edit') }}">Profile</a>
        @endif
    </div>
</nav>

<main>

    <h1>Product Categories</h1>
    <p class="subtitle">
        Explore our products by category.
    </p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('categories.create') }}" class="add-button">
            + Add New Category
        </a>
    @endif

    @if($categories->count())

        <div class="category-grid">

            @foreach($categories as $category)

                <div class="category-card">

                    <h2>{{ $category->name }}</h2>

                    <p class="product-count">
                        {{ $category->products_count }}
                        {{ $category->products_count == 1 ? 'product' : 'products' }}
                    </p>

                    <a href="{{ route('categories.show', $category->id) }}"
                       class="view-button">
                        View Products
                    </a>

                    @if(auth()->check() && auth()->user()->role === 'admin')

                        <div class="actions">

                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="edit">
                                Edit
                            </a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete">
                                    Delete
                                </button>
                            </form>

                        </div>

                    @endif

                </div>

            @endforeach

        </div>

        <div style="margin-top:30px;">
            {{ $categories->links() }}
        </div>

    @else

        <div class="empty">
            No categories available yet.
        </div>

    @endif

</main>

<footer>
    PharmaCare © {{ date('Y') }}. All rights reserved.
</footer>

</body>
</html>
