<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
                'unique:reviews,product_id,NULL,id,user_id,' . auth()->id(),
            ],
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'product_id.unique' => 'You have already reviewed this product.',
        ]);

        auth()->user()->reviews()->create($validated);

        return back()->with('success', 'Review added successfully.');
    }

    public function destroy(string $id)
    {
        $review = auth()->user()->reviews()->findOrFail($id);

        $review->delete();

        return back()->with('success', 'Review deleted successfully.');
    }
}
