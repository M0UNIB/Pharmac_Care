
<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">

        <h1 class="text-3xl font-bold mb-8">My Orders</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($orders->isEmpty())

            <div class="bg-white p-8 rounded shadow text-center">
                <p class="text-gray-600 mb-4">You haven't placed any orders yet.</p>

                <a href="{{ route('products.index') }}"
                   class="font-bold text-green-700">
                    Browse Products
                </a>
            </div>

        @else

            <div class="space-y-6">

                @foreach($orders as $order)

                    <div class="bg-white rounded-lg shadow p-6">

                        <div class="flex flex-wrap justify-between items-center gap-4">

                            <div>
                                <h2 class="text-xl font-bold">
                                    Order #{{ $order->id }}
                                </h2>

                                <p class="text-gray-500 text-sm mt-1">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-800 font-semibold">
                                {{ ucfirst($order->status) }}
                            </span>

                        </div>

                        <div class="mt-4 border-t pt-4">

                            <p class="text-gray-600">
                                Delivery Address: {{ $order->delivery_address }}
                            </p>

                            <p class="text-lg font-bold mt-3">
                                Total: {{ number_format($order->total_amount, 3) }} TND
                            </p>

                            <a href="{{ route('orders.show', $order->id) }}"
                               style="background-color: #15803d; color: white;"
                               class="inline-block mt-4 px-5 py-2 rounded font-bold">
                                <span style="color: white !important;">
                                    View Order Details
                                </span>
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        @endif

    </div>
</x-app-layout>
