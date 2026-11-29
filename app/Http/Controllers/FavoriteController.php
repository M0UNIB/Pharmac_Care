<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class FavoriteController extends Controller
{
    /**
 * Display favorite products.
 */
public function index()
{
    $favorites = auth()->user()->favorites()->paginate(12);

    return view('favorites.index', compact('favorites'));
}

/**
 * Add a product to favorites.
 */
public function store(Request $request)
{
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
    ]);

    auth()->user()->favorites()->syncWithoutDetaching([
        $validated['product_id'],
    ]);

    return back()->with('success', 'Product added to favorites.');
}

/**
 * Remove a product from favorites.
 */
public function destroy(string $id)
{
    auth()->user()->favorites()->detach($id);

    return back()->with('success', 'Product removed from favorites.');
}
}
