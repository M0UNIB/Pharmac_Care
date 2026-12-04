
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-10">
                <div>
                    <span class="text-green-700 font-semibold text-sm uppercase tracking-wider">
                        Order Information
                    </span>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">
                        Order #{{ $order->id }}
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Review your purchase details.
                    </p>
                </div>

                <a href="{{ route('orders.index') }}"
                   class="bg-white border border-gray-200 hover:bg-gray-100 text-gray-700 font-semibold px-5 py-3 rounded-xl transition">
                    ← Back to My Orders
                </a>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-10">

                <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
                    <h2 class="text-xl font-bold text-gray-900">
                        Order Summary
                    </h2>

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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-xl">
                            📅
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 mb-1">Order Date</p>
                            <p class="font-bold text-gray-900">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-xl">
                            📍
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 mb-1">Delivery Address</p>
                            <p class="font-bold text-gray-900">
                                {{ $order->delivery_address }}
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-xl">
                            💰
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Amount</p>
                            <p class="text-xl font-extrabold text-green-700">
                                {{ number_format($order->total_amount, 3) }} TND
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-xl">
                            📦
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 mb-1">Order Number</p>
                            <p class="font-bold text-gray-900">
                                #{{ $order->id }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
            <div class="mb-5">
                <h2 class="text-2xl font-extrabold text-gray-900">
                    Purchased Products
                </h2>

                <p class="text-gray-500 mt-1">
                    {{ $order->orderItems->count() }} product(s) in this order
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                @foreach($order->orderItems as $item)

                    <div class="p-6 border-b border-gray-100 last:border-b-0 flex flex-wrap justify-between items-center gap-5">

                        <div class="flex items-center gap-4">

                            <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center text-2xl">
                                💊
                            </div>

                            <div>
                                <h3 class="font-bold text-lg text-gray-900">
                                    {{ $item->product->name }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Quantity: {{ $item->quantity }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Unit Price:
                                    {{ number_format($item->unit_price, 3) }} TND
                                </p>
                            </div>

                        </div>

                        <div class="text-right">
                            <p class="text-xs text-gray-500 mb-1">
                                Subtotal
                            </p>

                            <p class="font-extrabold text-green-700 text-lg">
                                {{ number_format($item->quantity * $item->unit_price, 3) }} TND
                            </p>
                        </div>

                    </div>

                @endforeach

                <div class="bg-green-50 p-6 md:p-8">
                    <div class="flex justify-between items-center gap-4">
                        <div>
                            <p class="text-gray-600 font-semibold">
                                Order Total
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                Thank you for shopping with PharmaCare!
                            </p>
                        </div>

                        <p class="text-2xl font-extrabold text-green-800 whitespace-nowrap">
                            {{ number_format($order->total_amount, 3) }} TND
                        </p>
                    </div>
                </div>

            </div>
            <div class="mt-8 text-center">
                <a href="{{ route('orders.index') }}"
                   class="inline-block text-green-700 hover:text-green-900 font-bold transition">
                    ← Return to My Orders
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
