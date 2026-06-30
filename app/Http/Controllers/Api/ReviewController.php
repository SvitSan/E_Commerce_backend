<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // GET /api/products/{id}/reviews
    // Public - anyone can read reviews
    public function index($productId)
    {
        // Validate product exists
        $product = Product::findOrFail($productId);

        // Get reviews with optimized query
        $reviews = Review::select('id', 'user_id', 'product_id', 'rating', 'comment', 'created_at')
            ->where('product_id', $productId)
            ->with('user:id,name')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Reviews fetched successfully',
            'data'    => $reviews->map(function ($review) {
                return [
                    'id'      => $review->id,
                    'rating'  => $review->rating,
                    'comment' => $review->comment,
                    'date'    => $review->created_at->format('d M Y'),
                    'user'    => $review->user->name,
                ];
            }),
        ]);
    }

    // POST /api/products/{productId}/reviews
    // Protected - must be logged in
    public function store(Request $request, $productId)
    {
        // Validate review data
        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Validate product exists
        $product = Product::findOrFail($productId);

        // Check if user already reviewed this product
        $alreadyReviewed = Review::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->exists();

        if ($alreadyReviewed) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this product. Each user can only review a product once.',
            ], 409);
        }

        // Create review
        $review = Review::create([
            'user_id'    => $request->user()->id,
            'product_id' => $productId,
            'rating'     => $validated['rating'],
            'comment'    => $validated['comment'],
        ]);

        // Load user relationship for response
        $review->load('user:id,name');

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
            'data'    => [
                'id'      => $review->id,
                'rating'  => $review->rating,
                'comment' => $review->comment,
                'date'    => $review->created_at->format('d M Y'),
                'user'    => $review->user->name,
            ],
        ], 201);
    }
}
