@extends('admin.layouts.app')
@section('title', 'Order Detail')
@section('content')

{{-- Back button --}}
<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>
</div>

<h3 class="mb-4">📋 Order #{{ $order->id }} Detail</h3>

<div class="row g-4">

    {{-- LEFT: Customer Info --}}
    <div class="col-md-4">
        <div class="card shadow p-4">
            <h5 class="mb-3">👤 Customer Info</h5>
            <p><strong>Name:</strong> {{ $order->user->name ?? 'Deleted User' }}</p>
            <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>
            <p><strong>Address:</strong> {{ $order->address ?? 'Not provided' }}</p>
            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>

            {{-- Status Badge --}}
            <p>
                <strong>Status:</strong>
                @if($order->status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @elseif($order->status === 'processing')
                    <span class="badge bg-info">Processing</span>
                @elseif($order->status === 'completed')
                    <span class="badge bg-success">Completed</span>
                @elseif($order->status === 'cancelled')
                    <span class="badge bg-danger">Cancelled</span>
                @endif
            </p>

            {{-- Total --}}
            <hr>
            <h5 class="text-success">
                Total: ${{ number_format($order->total_price, 2) }}
            </h5>
        </div>
    </div>

    {{-- RIGHT: Order Items --}}
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">🛍️ Items Ordered</h5>
            </div>
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- 
                        $order->items comes from Order model:
                        public function items() { return $this->hasMany(OrderItem::class); }
                        Each item->product comes from OrderItem model relationship
                    --}}
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                     width="50" height="50"
                                     style="object-fit:cover; border-radius:5px;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->product->name ?? 'Product Deleted' }}</td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        {{-- Subtotal = price × quantity --}}
                        <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Grand Total:</td>
                        <td class="fw-bold text-success">
                            ${{ number_format($order->total_price, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>

@endsection