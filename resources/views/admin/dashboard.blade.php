
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            PharmaCare Admin Dashboard
        </h2>
    </x-slot>

<div class="flex flex-wrap gap-4 mb-8">
    <a href="{{ route('products.index') }}"
       class="bg-green-600 text-white px-5 py-3 rounded-lg font-bold">
        Manage Products
    </a>

    <a href="{{ route('categories.index') }}"
       class="bg-blue-600 text-white px-5 py-3 rounded-lg font-bold">
        Manage Categories
    </a>

    <a href="{{ route('brands.index') }}"
       class="bg-purple-600 text-white px-5 py-3 rounded-lg font-bold">
        Manage Brands
    </a>

    <a href="{{ route('admin.orders.index') }}"
       class="bg-gray-700 text-white px-5 py-3 rounded-lg font-bold">
        View Orders
    </a>
</div>


    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Products</h3>
                    <p class="text-3xl font-bold text-blue-600">
                        {{ $productsCount }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Categories</h3>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $categoriesCount }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Brands</h3>
                    <p class="text-3xl font-bold text-purple-600">
                        {{ $brandsCount }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-gray-500">Orders</h3>
                    <p class="text-3xl font-bold text-orange-600">
                        {{ $ordersCount }}
                    </p>
                </div>

            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow mt-8 p-6">

                <h3 class="text-lg font-semibold mb-4">
                    Recent Orders
                </h3>

                @forelse ($recentOrders as $order)
                    <div class="flex justify-between items-center border-b py-4">
                        <div>
                            <p class="font-semibold">
                                Order #{{ $order->id }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $order->user->name }}
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="font-semibold">
                                {{ number_format($order->total_amount, 3) }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ ucfirst($order->status) }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No orders yet.</p>
                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
