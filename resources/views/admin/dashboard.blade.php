
<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-green-800">
                    Admin Dashboard
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    PharmaCare Management Center
                </p>
            </div>

            <span class="hidden sm:inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                Administrator
            </span>
        </div>
    </x-slot>

    <div class="bg-gray-50 min-h-screen py-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="relative overflow-hidden bg-gradient-to-r from-green-800 to-emerald-600 rounded-3xl p-8 md:p-10 text-white shadow-lg mb-10">

                <div class="relative z-10">
                    <p class="text-green-100 font-semibold text-sm uppercase tracking-wider">
                        Administration
                    </p>

                    <h1 class="text-3xl md:text-4xl font-bold mt-3">
                        Welcome, Administrator!
                    </h1>

                    <p class="text-green-50 mt-3 max-w-xl">
                        Manage your pharmacy store, monitor orders,
                        and keep your PharmaCare business running smoothly.
                    </p>
                </div>

                <div class="absolute right-8 bottom-0 text-8xl opacity-20 hidden md:block">
                    💊
                </div>

            </div>

            <div class="mb-10">

                <div class="mb-5">
                    <h2 class="text-xl font-bold text-gray-800">
                        Quick Management
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Access your store management sections.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <a href="{{ route('products.index') }}"
                       class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg hover:border-green-200 transition">

                        <div class="w-12 h-12 flex items-center justify-center bg-green-100 text-2xl rounded-xl mb-4 group-hover:scale-110 transition">
                            📦
                        </div>

                        <h3 class="font-bold text-gray-800 group-hover:text-green-700">
                            Manage Products
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Add, edit and organize products.
                        </p>

                        <p class="text-green-700 font-semibold text-sm mt-4">
                            Open Products →
                        </p>
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg hover:border-green-200 transition">

                        <div class="w-12 h-12 flex items-center justify-center bg-emerald-100 text-2xl rounded-xl mb-4 group-hover:scale-110 transition">
                            🗂️
                        </div>

                        <h3 class="font-bold text-gray-800 group-hover:text-green-700">
                            Manage Categories
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Organize your product categories.
                        </p>

                        <p class="text-green-700 font-semibold text-sm mt-4">
                            Open Categories →
                        </p>
                    </a>

                    <a href="{{ route('brands.index') }}"
                       class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg hover:border-green-200 transition">

                        <div class="w-12 h-12 flex items-center justify-center bg-teal-100 text-2xl rounded-xl mb-4 group-hover:scale-110 transition">
                            🏷️
                        </div>

                        <h3 class="font-bold text-gray-800 group-hover:text-green-700">
                            Manage Brands
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Manage your pharmacy brands.
                        </p>

                        <p class="text-green-700 font-semibold text-sm mt-4">
                            Open Brands →
                        </p>
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                       class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg hover:border-green-200 transition">

                        <div class="w-12 h-12 flex items-center justify-center bg-lime-100 text-2xl rounded-xl mb-4 group-hover:scale-110 transition">
                            🛒
                        </div>

                        <h3 class="font-bold text-gray-800 group-hover:text-green-700">
                            Manage Orders
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Track and process customer orders.
                        </p>

                        <p class="text-green-700 font-semibold text-sm mt-4">
                            Open Orders →
                        </p>
                    </a>

                </div>
            </div>

            <div class="mb-10">

                <div class="mb-5">
                    <h2 class="text-xl font-bold text-gray-800">
                        Store Overview
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        A quick look at your store statistics.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-semibold text-gray-500">
                                    Total Products
                                </p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                                    {{ $productsCount }}
                                </h3>
                            </div>
                            <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center text-2xl">
                                📦
                            </div>
                        </div>
                        <div class="mt-5 h-1.5 bg-green-100 rounded-full">
                            <div class="h-1.5 bg-green-600 rounded-full w-full"></div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-semibold text-gray-500">
                                    Total Categories
                                </p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                                    {{ $categoriesCount }}
                                </h3>
                            </div>
                            <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-2xl">
                                🗂️
                            </div>
                        </div>
                        <div class="mt-5 h-1.5 bg-emerald-100 rounded-full">
                            <div class="h-1.5 bg-emerald-600 rounded-full w-full"></div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-semibold text-gray-500">
                                    Total Brands
                                </p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                                    {{ $brandsCount }}
                                </h3>
                            </div>
                            <div class="w-14 h-14 bg-teal-100 rounded-2xl flex items-center justify-center text-2xl">
                                🏷️
                            </div>
                        </div>
                        <div class="mt-5 h-1.5 bg-teal-100 rounded-full">
                            <div class="h-1.5 bg-teal-600 rounded-full w-full"></div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm font-semibold text-gray-500">
                                    Total Orders
                                </p>
                                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                                    {{ $ordersCount }}
                                </h3>
                            </div>
                            <div class="w-14 h-14 bg-lime-100 rounded-2xl flex items-center justify-center text-2xl">
                                🛒
                            </div>
                        </div>
                        <div class="mt-5 h-1.5 bg-lime-100 rounded-full">
                            <div class="h-1.5 bg-lime-600 rounded-full w-full"></div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-6 border-b border-gray-100">

                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            Recent Orders
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Keep track of your latest customer orders.
                        </p>
                    </div>

                    <a href="{{ route('admin.orders.index') }}"
                       class="inline-flex items-center justify-center bg-green-700 hover:bg-green-800 text-white px-5 py-2.5 rounded-xl font-semibold text-sm transition">
                        View All Orders →
                    </a>

                </div>

                <div class="p-6">

                    @forelse ($recentOrders as $order)

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-5 border-b border-gray-100 last:border-0">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-xl">
                                    🛍️
                                </div>

                                <div>
                                    <p class="font-bold text-gray-800">
                                        Order #{{ $order->id }}
                                    </p>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $order->user->name }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </p>
                                </div>

                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3">

                                <p class="font-bold text-gray-800">
                                    {{ number_format($order->total_amount, 3) }} TND
                                </p>

                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'processing' => 'bg-blue-100 text-blue-700',
                                        'shipped' => 'bg-indigo-100 text-indigo-700',
                                        'delivered' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $statusColors[strtolower($order->status)] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($order->status) }}
                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-12">
                            <div class="text-5xl mb-4">📭</div>

                            <h3 class="text-lg font-bold text-gray-800">
                                No orders yet
                            </h3>

                            <p class="text-gray-500 text-sm mt-2">
                                Customer orders will appear here.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="text-center text-sm text-gray-400 mt-8">
                PharmaCare Admin Panel · Manage your store with confidence.
            </div>

        </div>
    </div>

</x-app-layout>
