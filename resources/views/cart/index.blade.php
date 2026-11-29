
<x-app-layout>
    <div class="max-w-6xl mx-auto py-10 px-4">

        <h1 class="text-3xl font-bold mb-8">My Shopping Cart</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

        @if($cartItems->isEmpty())

            <div class="bg-white p-8 rounded shadow text-center">
                <p class="text-gray-600 mb-4">Your cart is empty.</p>
                <a href="{{ route('products.index') }}"
                   class="text-green-700 font-bold">
                    Continue Shopping
                </a>
            </div>

        @else

            @php
                $total = 0;
            @endphp

            <div class="bg-white rounded-lg shadow overflow-hidden">

                @foreach($cartItems as $item)

                    @php
                        $subtotal = $item->quantity * $item->product->price;
                        $total += $subtotal;
                    @endphp

                    <div class="p-6 border-b flex flex-wrap justify-between items-center gap-4">

                        <div>
                            <h2 class="font-bold text-lg">
                                {{ $item->product->name }}
                            </h2>

                            <p class="text-gray-600">
                                {{ number_format($item->product->price, 3) }} TND each
                            </p>

                            <p class="font-semibold mt-2">
                                Subtotal: {{ number_format($subtotal, 3) }} TND
                            </p>
                        </div>

                        <div class="flex items-center gap-3">

                            <form action="{{ route('cart.update', $item->id) }}"
                                  method="POST">
                                @csrf
                                @method('PUT')

                                <input type="number"
                                       name="quantity"
                                       value="{{ $item->quantity }}"
                                       min="1"
                                       max="{{ $item->product->stock }}"
                                       class="w-20 rounded border-gray-300">

                                <button type="submit"
        style="background-color: #15803d; color: white;"
        class="px-3 py-2 rounded font-bold cursor-pointer">
    <span style="color: white !important;">Update</span>
</button>
                            </form>

                            <form action="{{ route('cart.destroy', $item->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="bg-red-600 text-white px-3 py-2 rounded">
                                    Remove
                                </button>
                            </form>

                        </div>
                    </div>

                @endforeach

                <div class="p-6 text-right">
                    <h2 class="text-2xl font-bold">
                        Total: {{ number_format($total, 3) }} TND
                    </h2>

                    <form action="{{ route('cart.clear') }}" method="POST"
                          class="mt-4">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="text-red-600 underline">
                            Clear Cart
                        </button>
                    </form>
                    <form action="{{ route('orders.store') }}" method="POST" class="mt-6 text-left">
    @csrf

    <label for="delivery_address" class="block font-semibold mb-2">
        Delivery Address
    </label>

    <textarea
        name="delivery_address"
        id="delivery_address"
        rows="3"
        required
        maxlength="500"
        placeholder="Enter your full delivery address..."
        class="w-full rounded-lg border-gray-300"
    >{{ old('delivery_address') }}</textarea>

    @error('delivery_address')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    <button type="submit"
            style="background-color: #15803d; color: white;"
            class="w-full mt-4 py-3 rounded-lg font-bold">
        <span style="color: white !important;">Place Order</span>
    </button>
</form>
                </div>

            </div>

        @endif

    </div>
</x-app-layout>
