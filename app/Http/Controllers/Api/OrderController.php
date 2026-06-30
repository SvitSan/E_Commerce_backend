<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Order, OrderItem, Cart};
use App\Http\Resources\OrderResource;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // GET /api/orders
    public function index(Request $request)
    {
        // User can only see THEIR OWN orders with optimized query
        $orders = Order::select('id', 'user_id', 'total_price', 'status', 'address', 'created_at')
            ->where('user_id', $request->user()->id)
            ->with('items:id,order_id,product_id,quantity,price')
            ->with('items.product:id,name,image')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Orders fetched',
            'data'    => OrderResource::collection($orders),
        ]);
    }

    // GET /api/orders/{id}
    public function show(Request $request, $id)
    {
        // Find order that belongs to logged in user only with optimized query
        $order = Order::select('id', 'user_id', 'total_price', 'status', 'address', 'created_at')
            ->where('user_id', $request->user()->id)
            ->with('items:id,order_id,product_id,quantity,price')
            ->with('items.product:id,name,image')
            ->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order fetched',
            'data'    => new OrderResource($order),
        ]);
    }

    // POST /api/checkout
    public function checkout(Request $request)
    {
        // Validate checkout data
        $validated = $request->validate([
            'address' => 'required|string|min:10|max:500',
        ]);

        $userId = $request->user()->id;

        // Get all items in user's cart with product data
        $cartItems = Cart::where('user_id', $userId)
            ->with('product:id,name,price,stock')
            ->get();

        // Cannot checkout with empty cart
        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty. Please add items before checkout.',
            ], 422);
        }

        // Validate stock availability for all items
        foreach ($cartItems as $cartItem) {
            if ($cartItem->product->stock < $cartItem->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => "Insufficient stock for {$cartItem->product->name}. Only {$cartItem->product->stock} available.",
                ], 422);
            }
        }

        // Calculate total price of all cart items
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        // Create the order
        $order = Order::create([
            'user_id'     => $userId,
            'total_price' => $totalPrice,
            'status'      => 'pending',
            'address'     => $validated['address'],
        ]);

        // Save each cart item as an order item
        // We save the CURRENT price because product price might change later
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity'   => $cartItem->quantity,
                'price'      => $cartItem->product->price,
            ]);

            // Update product stock
            $cartItem->product->decrement('stock', $cartItem->quantity);
        }

        // Clear the cart after successful checkout
        Cart::where('user_id', $userId)->delete();

        // Load relationships for response
        $order->load('items.product:id,name,image');

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'data'    => new OrderResource($order),
        ], 201);
    }
}
