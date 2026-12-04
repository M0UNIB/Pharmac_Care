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

        if (!$cart) {
            return back()->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($cart, $validated) {

            // Lock the cart to prevent simultaneous checkout requests
            $cart = $cart->newQuery()
                ->whereKey($cart->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartItems = $cart->cartItems()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty or your order has already been placed.',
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

        DB::transaction(function () use ($id, $validated) {

            $order = Order::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentStatus = $order->status;
            $newStatus = $validated['status'];

            // Same status: no changes needed
            if ($currentStatus === $newStatus) {
                return;
            }

            // Allowed transitions
            $allowedTransitions = [
                'pending' => ['processing', 'cancelled'],
                'processing' => ['shipped', 'cancelled'],
                'shipped' => ['delivered'],
                'delivered' => [],
                'cancelled' => [],
            ];

            if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [])) {
                throw ValidationException::withMessages([
                    'status' => "Cannot change order status from {$currentStatus} to {$newStatus}.",
                ]);
            }

            // Restore stock only when cancelling
            if ($newStatus === 'cancelled') {

                $orderItems = $order->orderItems()->get();

                foreach ($orderItems as $item) {

                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $product->increment('stock', $item->quantity);
                }
            }

            $order->update([
                'status' => $newStatus,
            ]);
        });

        return back()->with('success', 'Order status updated successfully.');
    }

}
