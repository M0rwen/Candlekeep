<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        // Check if user has purchased this product
        $hasPurchased = auth()->user()->orders()
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasPurchased) {
            return redirect()->back()->with('error', 'You must purchase this product before leaving a review.');
        }

        // Check if user already reviewed this product
        $existingReview = Review::where([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ])->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already reviewed this product.');
        }

        // Validate input
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['product_id'] = $product->id;

        Review::create($validated);

        return redirect()->back()->with('success', 'Review submitted successfully.');
    }

    public function destroy(Product $product, Review $review)
    {
        // Check if this review belongs to the product and user is authorized
        if ($review->product_id !== $product->id) {
            return redirect()->back()->with('error', 'Invalid review.');
        }

        if ($review->user_id !== auth()->id() && !auth()->user()->roles()->where('name', 'admin')->exists()) {
            return redirect()->back()->with('error', 'Unauthorized.');
        }

        $review->delete();

        return redirect()->back()->with('success', 'Review deleted successfully.');
    }
}
