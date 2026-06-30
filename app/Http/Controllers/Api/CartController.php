<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // GET /api/cart
    public function index(Request $request)
    {
        $cartItems = Cart::select('id', 'user_id', 'product_id', 'quantity')
            ->where('user_id', $request->user()->id)
            ->with('product:id,name,price,stock,image,category_id')
            ->with('product.category:id,name')
            ->get();

        // Build cart response with subtotals
        $items = $cartItems->map(function ($item) {
            return [
                'id'       => $item->id,
                'quantity' => $item->quantity,
                'subtotal' => $item->quantity * $item->product->price,
                'product'  => [
                    'id'    => $item->product->id,
                    'name'  => $item->product->name,
                    'price' => $item->product->price,
                    'stock' => $item->product->stock,
                    'image' => $item->product->image
                        ? asset('storage/' . $item->product->image)
                        : null,
                ],
            ];
        });

        // Calculate grand total of all items in cart
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return response()->json([
            'success' => true,
            'message' => 'Cart fetched',
            'data'    => [
                'items' => $items,
                'total' => $total, // Vue shows this as cart total
            ],
        ]);
    }

    // POST /api/cart/{productId}
    public function store(Request $request, $productId)
    {
        // Validate request data
        $validated = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $quantity = $validated['quantity'] ?? 1;

        // Find product or return 404
        $product = Product::findOrFail($productId);

        // Check if product is in stock
        if ($product->stock <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Product is out of stock',
            ], 422);
        }

        // Check if requested quantity is available
        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => "Only {$product->stock} items available in stock",
            ], 422);
        }

        // Check if product already in cart
        $cartItem = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            // Calculate new total quantity
            $newQuantity = $cartItem->quantity + $quantity;

            // Check if new quantity exceeds stock
            if ($newQuantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot add more. Only {$product->stock} items available. You already have {$cartItem->quantity} in cart",
                ], 422);
            }

            // Update existing cart item
            $cartItem->update(['quantity' => $newQuantity]);
            $message = 'Cart quantity updated';
        } else {
            // Create new cart item
            Cart::create([
                'user_id'    => $request->user()->id,
                'product_id' => $productId,
                'quantity'   => $quantity,
            ]);
            $message = 'Added to cart';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ], 201);
    }

    // PUT /api/cart/{productId}
    public function update(Request $request, $productId)
    {
        // Validate request data
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        // Find cart item or return 404
        $cartItem = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->firstOrFail();

        $newQuantity = $validated['quantity'];

        // Check stock availability
        if ($cartItem->product->stock < $newQuantity) {
            return response()->json([
                'success' => false,
                'message' => "Only {$cartItem->product->stock} items available in stock",
            ], 422);
        }

        // Update cart item
        $cartItem->update(['quantity' => $newQuantity]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
        ]);
    }

    // DELETE /api/cart/{productId}
    public function destroy(Request $request, $productId)
    {
        $deleted = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found in cart',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
        ]);
    }
}
