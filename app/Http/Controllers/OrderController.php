<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'delivery_address' => 'required|string|max:500',
    ]);

    $cart = auth()->user()->cart;

    if (!$cart || $cart->cartItems()->count() === 0) {
        return back()->with('error', 'Your cart is empty.');
    }

    DB::transaction(function () use ($cart, $validated) {

        $cartItems = $cart->cartItems()->get();

        if ($cartItems->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $total = 0;
        $products = [];

        // Check stock and calculate the total
        foreach ($cartItems as $item) {

            $product = Product::whereKey($item->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'stock' => 'Not enough stock for ' . $product->name . '. Available: ' . $product->stock,
                ]);
            }

            $total += $item->quantity * $product->price;

            $products[] = [
                'item' => $item,
                'product' => $product,
            ];
        }

        // Create the order
        $order = auth()->user()->orders()->create([
            'total_amount' => $total,
            'status' => 'pending',
            'delivery_address' => $validated['delivery_address'],
        ]);

        // Create order items and decrease stock
        foreach ($products as $data) {

            $item = $data['item'];
            $product = $data['product'];

            $order->orderItems()->create([
                'product_id' => $product->id,
                'quantity' => $item->quantity,
                'unit_price' => $product->price,
            ]);

            $product->decrement('stock', $item->quantity);
        }

        // Empty the cart after successful order
        $cart->cartItems()->delete();
    });

    return redirect()->route('orders.index')
        ->with('success', 'Your order has been placed successfully!');
}
    public function show(string $id)
    {
        $order = auth()->user()->orders()
            ->with('orderItems.product')
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }
    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Order status updated successfully.');
    }
}
