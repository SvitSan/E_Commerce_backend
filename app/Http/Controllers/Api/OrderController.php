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
        // User can only see THEIR OWN orders
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items.product')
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
        // Find order that belongs to logged in user only
        $order = Order::where('user_id', $request->user()->id)
            ->with('items.product')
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
        $request->validate([
            'address' => 'required|string',
        ]);

        $userId = $request->user()->id;

        // Get all items in user's cart
        $cartItems = Cart::where('user_id', $userId)
            ->with('product')
            ->get();

        // Cannot checkout with empty cart
        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty',
            ], 422);
        }

        // Calculate total price of all cart items
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        // Create the order
        $order = Order::create([
            'user_id'     => $userId,
            'total_price' => $totalPrice,
            'status'      => 'pending', // starts as pending
            'address'     => $request->address,
        ]);

        // Save each cart item as an order item
        // We save the CURRENT price because product price might change later
        foreach ($cartItems as $cartItem) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity'   => $cartItem->quantity,
                'price'      => $cartItem->product->price, // save price at time of order
            ]);
        }

        // Clear the cart after successful checkout
        Cart::where('user_id', $userId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'data'    => new OrderResource($order->load('items.product')),
        ], 201);
    }
}
