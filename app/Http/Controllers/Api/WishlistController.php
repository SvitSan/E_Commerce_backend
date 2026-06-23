<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    // GET /api/wishlist
    public function index(Request $request)
    {
        // Get all wishlist items for logged in user
        // with('product.category') loads product AND its category
        $wishlist = Wishlist::where('user_id', $request->user()->id)
            ->with('product.category')
            ->get();

        // Extract just the products from wishlist
        $products = $wishlist->map(function ($item) {
            return new ProductResource($item->product);
        });

        return response()->json([
            'success' => true,
            'message' => 'Wishlist fetched',
            'data'    => $products,
        ]);
    }

    // POST /api/wishlist/{productId}
    public function store(Request $request, $productId)
    {
        // Check product exists
        $product = Product::find($productId);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        // Check if already in wishlist - prevent duplicates
        $exists = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Product already in wishlist',
            ], 409); // 409 = Conflict
        }

        // Add to wishlist
        Wishlist::create([
            'user_id'    => $request->user()->id,
            'product_id' => $productId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Added to wishlist',
        ], 201);
    }

    // DELETE /api/wishlist/{productId}
    public function destroy(Request $request, $productId)
    {
        // Find and delete wishlist item
        // Must belong to logged in user - cannot delete other user's wishlist!
        $deleted = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found in wishlist',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Removed from wishlist',
        ]);
    }
}
