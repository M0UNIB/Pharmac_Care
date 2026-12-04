
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-10">
                <span class="text-green-700 font-semibold text-sm uppercase tracking-wider">
                    Your Purchases
                </span>

                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">
                    My Orders
                    <span class="text-green-600">📦</span>
                </h1>

                <p class="text-gray-500 mt-2">
                    View your orders and keep track of their status.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($orders->isEmpty())

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">

                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-4xl">🛍️</span>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-3">
                        No orders yet
                    </h2>

                    <p class="text-gray-500 mb-7">
                        You haven't placed any orders yet. Start exploring our products!
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-7 py-3 rounded-xl transition shadow-sm">
                        Browse Products
                    </a>
                </div>

            @else

                <div class="mb-6">
                    <p class="text-gray-600">
                        You have
                        <span class="font-bold text-green-700">{{ $orders->total() }}</span>
                        order(s).
                    </p>
                </div>

                <div class="space-y-6">

                    @foreach($orders as $order)

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition duration-300">

                            <div class="p-6 flex flex-wrap justify-between items-center gap-4">

                                <div>
                                    <p class="text-sm text-gray-500 font-medium mb-1">
                                        ORDER NUMBER
                                    </p>

                                    <h2 class="text-2xl font-extrabold text-gray-900">
                                        #{{ $order->id }}
                                    </h2>

                                    <p class="text-gray-500 text-sm mt-2">
                                        <span class="mr-1">📅</span>
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>

                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'processing' => 'bg-blue-100 text-blue-800',
                                        'shipped' => 'bg-purple-100 text-purple-800',
                                        'delivered' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                    ];

                                    $statusClass = $statusColors[strtolower($order->status)] ?? 'bg-gray-100 text-gray-700';
                                @endphp

                                <span class="px-5 py-2 rounded-full font-bold text-sm {{ $statusClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>

                            </div>

                            <div class="border-t border-gray-100 bg-gray-50 p-6">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-2">
                                            Delivery Address
                                        </p>

                                        <p class="text-gray-800 font-medium">
                                            📍 {{ $order->delivery_address }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-gray-500 font-bold mb-2">
                                            Order Total
                                        </p>

                                        <p class="text-2xl font-extrabold text-green-700">
                                            {{ number_format($order->total_amount, 3) }}
                                            <span class="text-sm">TND</span>
                                        </p>
                                    </div>

                                </div>

                                <div class="mt-6 pt-5 border-t border-gray-200 flex flex-wrap justify-between items-center gap-4">

                                    <p class="text-sm text-gray-500">
                                        Thank you for shopping with PharmaCare!
                                    </p>

                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-6 py-3 rounded-xl transition">
                                        View Order Details →
                                    </a>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <div class="mt-10">
                    {{ $orders->links() }}
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
