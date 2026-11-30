
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-2xl text-green-800">
            PharmaCare Admin Dashboard
        </h2>
    </x-slot>

    <div style="background:#f0fdf4; min-height:100vh; padding:30px 15px;">

        <div style="max-width:1200px; margin:auto;">

            <!-- Welcome -->
            <div style="margin-bottom:30px;">
                <h1 style="font-size:28px; font-weight:bold; color:#14532d;">
                    Welcome, Administrator!
                </h1>
                <p style="color:#64748b; margin-top:5px;">
                    Manage your pharmacy store from one place.
                </p>
            </div>

            <!-- Navigation -->
            <div style="display:flex; flex-wrap:wrap; gap:15px; margin-bottom:35px;">

                <a href="{{ route('products.index') }}"
                   style="background:#15803d; color:white; padding:13px 22px; border-radius:9px; text-decoration:none; font-weight:bold;">
                    Manage Products
                </a>

                <a href="{{ route('categories.index') }}"
                   style="background:#2563eb; color:white; padding:13px 22px; border-radius:9px; text-decoration:none; font-weight:bold;">
                    Manage Categories
                </a>

                <a href="{{ route('brands.index') }}"
                   style="background:#7e22ce; color:white; padding:13px 22px; border-radius:9px; text-decoration:none; font-weight:bold;">
                    Manage Brands
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   style="background:#374151; color:white; padding:13px 22px; border-radius:9px; text-decoration:none; font-weight:bold;">
                    Manage Orders
                </a>

            </div>

            <!-- Statistics -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:20px;">

                <div style="background:white; padding:25px; border-radius:12px; border-left:6px solid #16a34a; box-shadow:0 3px 12px rgba(0,0,0,0.06);">
                    <p style="color:#64748b; font-weight:bold;">TOTAL PRODUCTS</p>
                    <h2 style="font-size:36px; font-weight:bold; color:#16a34a; margin-top:10px;">
                        {{ $productsCount }}
                    </h2>
                </div>

                <div style="background:white; padding:25px; border-radius:12px; border-left:6px solid #2563eb; box-shadow:0 3px 12px rgba(0,0,0,0.06);">
                    <p style="color:#64748b; font-weight:bold;">TOTAL CATEGORIES</p>
                    <h2 style="font-size:36px; font-weight:bold; color:#2563eb; margin-top:10px;">
                        {{ $categoriesCount }}
                    </h2>
                </div>

                <div style="background:white; padding:25px; border-radius:12px; border-left:6px solid #9333ea; box-shadow:0 3px 12px rgba(0,0,0,0.06);">
                    <p style="color:#64748b; font-weight:bold;">TOTAL BRANDS</p>
                    <h2 style="font-size:36px; font-weight:bold; color:#9333ea; margin-top:10px;">
                        {{ $brandsCount }}
                    </h2>
                </div>

                <div style="background:white; padding:25px; border-radius:12px; border-left:6px solid #374151; box-shadow:0 3px 12px rgba(0,0,0,0.06);">
                    <p style="color:#64748b; font-weight:bold;">TOTAL ORDERS</p>
                    <h2 style="font-size:36px; font-weight:bold; color:#374151; margin-top:10px;">
                        {{ $ordersCount }}
                    </h2>
                </div>

            </div>

            <!-- Recent Orders -->
            <div style="background:white; border-radius:12px; padding:25px; margin-top:35px; box-shadow:0 3px 12px rgba(0,0,0,0.06);">

                <h2 style="font-size:21px; font-weight:bold; color:#14532d; margin-bottom:20px;">
                    Recent Orders
                </h2>

                @forelse ($recentOrders as $order)

                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:18px 0; border-bottom:1px solid #e5e7eb;">

                        <div>
                            <p style="font-weight:bold; color:#1f2937;">
                                Order #{{ $order->id }}
                            </p>

                            <p style="font-size:14px; color:#64748b;">
                                {{ $order->user->name }}
                            </p>
                        </div>

                        <div style="text-align:right;">
                            <p style="font-weight:bold; color:#1f2937;">
                                {{ number_format($order->total_amount, 3) }} TND
                            </p>

                            <span style="display:inline-block; margin-top:5px; padding:5px 12px; border-radius:20px; background:#dcfce7; color:#166534; font-size:13px; font-weight:bold;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                    </div>

                @empty
                    <p style="color:#64748b;">No orders yet.</p>
                @endforelse

                <div style="margin-top:20px;">
                    <a href="{{ route('admin.orders.index') }}"
                       style="color:#15803d; font-weight:bold; text-decoration:none;">
                        View All Orders →
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
