<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Display the customer's cart.
     */
    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $cartItems = $cart->cartItems()
            ->with('product')
            ->get();

        return view('cart.index', compact('cart', 'cartItems'));
    }

    /**
     * Add a product to the cart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()->with('error', 'Insufficient stock.');
        }

        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $cartItem = $cart->cartItems()
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $validated['quantity'];

            if ($newQuantity > $product->stock) {
                return back()->with('error', 'Insufficient stock.');
            }

            $cartItem->update([
                'quantity' => $newQuantity,
            ]);
        } else {
            $cart->cartItems()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        return back()->with('success', 'Product added to cart.');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', auth()->id())->firstOrFail();

        $cartItem = $cart->cartItems()
            ->with('product')
            ->findOrFail($id);

        if ($validated['quantity'] > $cartItem->product->stock) {
            return back()->with('error', 'Insufficient stock.');
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove a product from the cart.
     */
    public function destroy(string $id)
    {
        $cart = Cart::where('user_id', auth()->id())->firstOrFail();

        $cartItem = $cart->cartItems()->findOrFail($id);

        $cartItem->delete();

        return back()->with('success', 'Product removed from cart.');
    }

    /**
     * Empty the entire cart.
     */
    public function clear()
    {
        $cart = Cart::where('user_id', auth()->id())->firstOrFail();

        $cart->cartItems()->delete();

        return back()->with('success', 'Cart cleared successfully.');
    }
}
