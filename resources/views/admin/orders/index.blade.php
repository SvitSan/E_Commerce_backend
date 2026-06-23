@extends('admin.layouts.app')
@section('title', 'Orders')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>🛒 All Orders</h3>
    {{-- Admin can only VIEW orders, not create them --}}
</div>

<div class="card shadow">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><strong>#{{ $order->id }}</strong></td>

                {{-- $order->user comes from Order model relationship --}}
                <td>{{ $order->user->name ?? 'Deleted User' }}</td>
                <td>{{ $order->user->email ?? '-' }}</td>

                <td>${{ number_format($order->total_price, 2) }}</td>

                {{-- Color badge based on status --}}
                <td>
                    @if($order->status === 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @elseif($order->status === 'processing')
                        <span class="badge bg-info">Processing</span>
                    @elseif($order->status === 'completed')
                        <span class="badge bg-success">Completed</span>
                    @elseif($order->status === 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                    @endif
                </td>

                <td>{{ $order->created_at->format('d M Y') }}</td>

                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" 
                       class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    No orders yet
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination links --}}
<div class="mt-3">{{ $orders->links() }}</div>

@endsection 