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
        // Get all wishlist items for logged in user with optimized query
        // with('product.category') loads product AND its category
        $wishlist = Wishlist::select('id', 'user_id', 'product_id')
            ->where('user_id', $request->user()->id)
            ->with('product:id,name,price,image,category_id')
            ->with('product.category:id,name')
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
        // Validate product exists
        $product = Product::findOrFail($productId);

        // Check if already in wishlist - prevent duplicates
        $exists = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Product is already in your wishlist',
            ], 409); // 409 = Conflict
        }

        // Add to wishlist
        Wishlist::create([
            'user_id'    => $request->user()->id,
            'product_id' => $productId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist successfully',
        ], 201);
    }

    // DELETE /api/wishlist/{productId}
    public function destroy(Request $request, $productId)
    {
        // Find and delete wishlist item
        // Must belong to logged in user - security check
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
            'message' => 'Product removed from wishlist',
        ]);
    }
}
