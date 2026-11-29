<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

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

            $cartItems = $cart->cartItems()->with('product')->get();

            $total = 0;

            foreach ($cartItems as $item) {
                if ($item->quantity > $item->product->stock) {
                    throw new \Exception(
                        'Insufficient stock for ' . $item->product->name
                    );
                }

                $total += $item->quantity * $item->product->price;
            }

            $order = auth()->user()->orders()->create([
                'total_amount' => $total,
                'status' => 'pending',
                'delivery_address' => $validated['delivery_address'],
            ]);

            foreach ($cartItems as $item) {
                $order->orderItems()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $cart->cartItems()->delete();
        });

        return redirect()->route('orders.index')
            ->with('success', 'Order placed successfully.');
    }
    public function show(string $id)
    {
        $order = auth()->user()->orders()
            ->with('orderItems.product')
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }
}
