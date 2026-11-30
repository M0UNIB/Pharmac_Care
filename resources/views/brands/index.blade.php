
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brands | PharmaCare</title>

    <style>
        * { box-sizing: border-box; }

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

        .page-header {
            margin-bottom: 30px;
        }

        h1 {
            color: #14532d;
            font-size: 32px;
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

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }

        .brand-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-top: 4px solid #16a34a;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .brand-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 18px rgba(0,0,0,0.1);
        }

        .brand-card h2 {
            color: #14532d;
            font-size: 22px;
            margin: 0 0 12px;
        }

        .product-count {
            color: #64748b;
            margin-bottom: 22px;
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .actions a, .actions button {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            padding: 0;
        }

        .view { color: #15803d; }
        .edit { color: #2563eb; }
        .delete { color: #dc2626; }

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
            nav { padding: 18px 20px; }
            .nav-links { gap: 14px; }
            h1 { font-size: 27px; }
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

    <div class="page-header">
        <h1>Our Product Brands</h1>
        <p class="subtitle">
            Discover the brands available in our pharmacy.
        </p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('brands.create') }}" class="add-button">
            + Add New Brand
        </a>
    @endif

    @if($brands->count())

        <div class="grid">

            @foreach($brands as $brand)

                <div class="brand-card">

                    <h2>{{ $brand->name }}</h2>

                    <p class="product-count">
                        {{ $brand->products_count }}
                        {{ $brand->products_count == 1 ? 'product' : 'products' }}
                    </p>

                    <div class="actions">

                        <a href="{{ route('brands.show', $brand->id) }}"
                           class="view">
                            View Products
                        </a>

                        @if(auth()->check() && auth()->user()->role === 'admin')

                            <a href="{{ route('brands.edit', $brand->id) }}"
                               class="edit">
                                Edit
                            </a>

                            <form action="{{ route('brands.destroy', $brand->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this brand?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete">
                                    Delete
                                </button>
                            </form>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

        <div style="margin-top:30px;">
            {{ $brands->links() }}
        </div>

    @else

        <div class="empty">
            No brands available yet.
        </div>

    @endif

</main>

<footer>
    PharmaCare © {{ date('Y') }}. All rights reserved.
</footer>

</body>
</html>
