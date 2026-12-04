
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="font-bold text-2xl text-green-800">
                Order Management
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage and track customer orders.
            </p>
        </div>
    </x-slot>

    <div class="bg-gray-50 min-h-screen py-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Customer Orders
                    </h1>
                    <p class="text-gray-500 mt-2">
                        Review orders and manage their delivery progress.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center bg-green-700 hover:bg-green-800 text-white px-5 py-3 rounded-xl font-semibold transition">
                    ← Back to Dashboard
                </a>

            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-xl mb-6">
                    <div class="flex items-center gap-2">
                        <span class="text-xl">✓</span>
                        <p class="font-semibold">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 p-5 rounded-xl mb-6">
                    <p class="font-bold mb-2">
                        Unable to update order:
                    </p>

                    <ul class="list-disc pl-5 space-y-1 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @forelse($orders as $order)

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition p-6 mb-6">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-gray-100">

                        <div class="flex items-center gap-4">

                            <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                                🛍️
                            </div>

                            <div>
                                <h3 class="text-xl font-bold text-gray-800">
                                    Order #{{ $order->id }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $order->created_at->format('M d, Y - H:i') }}
                                </p>
                            </div>

                        </div>

                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'processing' => 'bg-blue-100 text-blue-700',
                                'shipped' => 'bg-indigo-100 text-indigo-700',
                                'delivered' => 'bg-green-100 text-green-700',
                                'cancelled' => 'bg-red-100 text-red-700',
                            ];
                        @endphp

                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold {{ $statusColors[strtolower($order->status)] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($order->status) }}
                        </span>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 py-6">

                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                                Customer
                            </p>

                            <p class="font-semibold text-gray-800">
                                {{ $order->user->name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                                Order Total
                            </p>

                            <p class="text-xl font-bold text-green-700">
                                {{ number_format($order->total_amount, 3) }} TND
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
                                Delivery Address
                            </p>

                            <p class="text-sm text-gray-700 leading-relaxed">
                                {{ $order->delivery_address }}
                            </p>
                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-xl p-5">

                        <p class="font-bold text-gray-800 mb-4">
                            Update Order Status
                        </p>

                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                              method="POST"
                              class="flex flex-col sm:flex-row gap-3">

                            @csrf
                            @method('PATCH')

                            <select name="status"
                                    required
                                    class="flex-1 border border-gray-200 rounded-xl px-4 py-3 bg-white text-gray-700 focus:ring-2 focus:ring-green-500 focus:border-green-500">

                                @if($order->status === 'pending')
                                    <option value="pending" selected>Pending</option>
                                    <option value="processing">Processing</option>
                                    <option value="cancelled">Cancelled</option>

                                @elseif($order->status === 'processing')
                                    <option value="processing" selected>Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="cancelled">Cancelled</option>

                                @elseif($order->status === 'shipped')
                                    <option value="shipped" selected>Shipped</option>
                                    <option value="delivered">Delivered</option>

                                @elseif($order->status === 'delivered')
                                    <option value="delivered" selected>Delivered</option>

                                @elseif($order->status === 'cancelled')
                                    <option value="cancelled" selected>Cancelled</option>
                                @endif

                            </select>

                            <button type="submit"
                                    class="bg-green-700 hover:bg-green-800 text-white px-6 py-3 rounded-xl font-bold transition">
                                Update Status
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">

                    <div class="text-6xl mb-5">📭</div>

                    <h3 class="text-xl font-bold text-gray-800">
                        No Orders Found
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Customer orders will appear here when someone makes a purchase.
                    </p>

                </div>

            @endforelse

            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</x-app-layout>
