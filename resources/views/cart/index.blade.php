
<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12 px-4">

        <div class="max-w-6xl mx-auto">

            <div class="mb-10">
                <p class="text-green-700 font-bold text-sm uppercase tracking-wider">
                    Your Shopping
                </p>

                <h1 class="text-4xl font-extrabold text-slate-900 mt-2">
                    My Shopping Cart
                </h1>

                <p class="text-slate-500 mt-2">
                    Review your items before placing your order.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 border-l-4 border-green-600 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 border-l-4 border-red-600 p-4 rounded-lg mb-5">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 border-l-4 border-red-600 p-4 rounded-lg mb-5">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if($cartItems->isEmpty())

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">

                    <div class="text-7xl mb-5">🛒</div>

                    <h2 class="text-2xl font-bold text-slate-800">
                        Your cart is empty
                    </h2>

                    <p class="text-slate-500 mt-3 mb-7">
                        You haven't added any products yet. Explore our collection!
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="inline-block bg-green-700 hover:bg-green-800 text-white font-bold px-8 py-3 rounded-xl transition">
                        Explore Products
                    </a>

                </div>

            @else

                @php
                    $total = 0;
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-5">

                        @foreach($cartItems as $item)

                            @php
                                $subtotal = $item->quantity * $item->product->price;
                                $total += $subtotal;
                            @endphp

                            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">

                                <div class="flex flex-col sm:flex-row gap-6">

                                    <div class="w-full sm:w-36 h-36 bg-green-50 rounded-xl flex items-center justify-center overflow-hidden shrink-0">

                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                 alt="{{ $item->product->name }}"
                                                 class="w-full h-full object-contain p-3">
                                        @else
                                            <span class="text-5xl">💊</span>
                                        @endif

                                    </div>

                                    <div class="flex-1">

                                        <div class="flex justify-between items-start gap-3 flex-wrap">

                                            <div>
                                                <h2 class="text-xl font-bold text-slate-900">
                                                    {{ $item->product->name }}
                                                </h2>

                                                <p class="text-sm text-slate-500 mt-2">
                                                    {{ number_format($item->product->price, 3) }} TND each
                                                </p>
                                            </div>

                                            <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-2 rounded-full">
                                                In Cart
                                            </span>

                                        </div>

                                        <div class="flex flex-wrap justify-between items-end gap-4 mt-7">

                                            <form action="{{ route('cart.update', $item->id) }}"
                                                  method="POST"
                                                  class="flex items-end gap-2">
                                                @csrf
                                                @method('PUT')

                                                <div>
                                                    <label class="block text-sm font-semibold text-slate-600 mb-2">
                                                        Quantity
                                                    </label>

                                                    <input type="number"
                                                           name="quantity"
                                                           value="{{ $item->quantity }}"
                                                           min="1"
                                                           max="{{ $item->product->stock }}"
                                                           required
                                                           class="w-20 rounded-lg border-slate-300 focus:border-green-600 focus:ring-green-600">
                                                </div>

                                                <button type="submit"
                                                        class="bg-green-700 hover:bg-green-800 text-white px-4 py-2.5 rounded-lg font-semibold text-sm transition">
                                                    Update
                                                </button>
                                            </form>

                                            <div class="text-right">
                                                <p class="text-sm text-slate-500">
                                                    Subtotal
                                                </p>

                                                <p class="text-xl font-extrabold text-green-700 mt-1">
                                                    {{ number_format($subtotal, 3) }} TND
                                                </p>

                                                <form action="{{ route('cart.destroy', $item->id) }}"
                                                      method="POST"
                                                      class="mt-3">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-600 hover:text-red-800 text-sm font-semibold">
                                                        Remove item
                                                    </button>
                                                </form>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center gap-2 text-green-700 font-semibold hover:text-green-900 mt-3">
                            ← Continue Shopping
                        </a>

                    </div>

                    <div class="lg:col-span-1">

                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-7 sticky top-8">

                            <h2 class="text-xl font-extrabold text-slate-900 mb-6">
                                Order Summary
                            </h2>

                            <div class="flex justify-between text-slate-500 mb-4">
                                <span>Items</span>
                                <span>{{ $cartItems->sum('quantity') }}</span>
                            </div>

                            <div class="flex justify-between text-slate-500 mb-5">
                                <span>Delivery</span>
                                <span class="text-green-700 font-semibold">To be arranged</span>
                            </div>

                            <div class="border-t border-slate-200 pt-5">

                                <div class="flex justify-between items-center gap-3">
                                    <span class="font-bold text-slate-800">
                                        Total
                                    </span>

                                    <span class="text-2xl font-extrabold text-green-700">
                                        {{ number_format($total, 3) }} TND
                                    </span>
                                </div>

                            </div>

                            <form action="{{ route('orders.store') }}"
                                  method="POST"
                                  class="mt-7">
                                @csrf

                                <label for="delivery_address"
                                       class="block font-bold text-slate-800 mb-2">
                                    Delivery Address
                                </label>

                                <textarea
                                    name="delivery_address"
                                    id="delivery_address"
                                    rows="4"
                                    required
                                    maxlength="500"
                                    placeholder="Enter your full delivery address..."
                                    class="w-full rounded-xl border-slate-300 focus:border-green-600 focus:ring-green-600 text-sm"
                                >{{ old('delivery_address') }}</textarea>

                                @error('delivery_address')
                                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                @enderror

                                <button type="submit"
                                        class="w-full mt-5 bg-green-700 hover:bg-green-800 text-white font-bold py-4 rounded-xl transition">
                                    Place Order
                                </button>

                            </form>

                            <form action="{{ route('cart.clear') }}"
                                  method="POST"
                                  class="mt-5 text-center">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 text-sm font-semibold">
                                    Clear Entire Cart
                                </button>
                            </form>

                            <div class="mt-7 pt-5 border-t border-slate-100 text-center">
                                <p class="text-sm text-slate-500">
                                    🔒 Secure checkout
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            @endif

        </div>

    </div>
</x-app-layout>
