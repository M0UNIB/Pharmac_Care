
<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 px-4">

        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">
                Order #{{ $order->id }}
            </h1>

            <a href="{{ route('orders.index') }}"
               class="text-green-700 font-semibold">
                Back to My Orders
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6 mb-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-gray-500">Order Date</p>
                    <p class="font-semibold">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Status</p>
                    <p class="font-semibold text-yellow-700">
                        {{ ucfirst($order->status) }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Delivery Address</p>
                    <p class="font-semibold">
                        {{ $order->delivery_address }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Total Amount</p>
                    <p class="font-bold text-green-700 text-xl">
                        {{ number_format($order->total_amount, 3) }} TND
                    </p>
                </div>

            </div>

        </div>

        <h2 class="text-2xl font-bold mb-4">Purchased Products</h2>

        <div class="bg-white rounded-lg shadow overflow-hidden">

            @foreach($order->orderItems as $item)

                <div class="p-6 border-b flex flex-wrap justify-between gap-4">

                    <div>
                        <h3 class="font-bold text-lg">
                            {{ $item->product->name }}
                        </h3>

                        <p class="text-gray-500">
                            Quantity: {{ $item->quantity }}
                        </p>

                        <p class="text-gray-500">
                            Unit Price: {{ number_format($item->unit_price, 3) }} TND
                        </p>
                    </div>

                    <div class="font-bold text-green-700">
                        {{ number_format($item->quantity * $item->unit_price, 3) }} TND
                    </div>

                </div>

            @endforeach

            <div class="p-6 text-right">
                <p class="text-xl font-bold">
                    Total: {{ number_format($order->total_amount, 3) }} TND
                </p>
            </div>

        </div>

    </div>
</x-app-layout>
