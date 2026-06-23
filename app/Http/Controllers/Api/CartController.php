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
        $cartItems = Cart::where('user_id', $request->user()->id)
            ->with('product.category')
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
        $request->validate([
            'quantity' => 'integer|min:1',
        ]);

        $product = Product::find($productId);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $quantity = $request->get('quantity', 1);

        // Check stock available
        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available',
            ], 422);
        }

        // If product already in cart → just increase quantity
        // firstOrCreate finds existing or creates new
        $cartItem = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            // Already in cart - add more quantity
            $cartItem->update([
                'quantity' => $cartItem->quantity + $quantity
            ]);
            $message = 'Cart quantity updated';
        } else {
            // New item - add to cart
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
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Item not in cart',
            ], 404);
        }

        // Check stock
        if ($cartItem->product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock',
            ], 422);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated',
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
