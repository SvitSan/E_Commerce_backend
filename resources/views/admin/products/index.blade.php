@extends('admin.layouts.app')
@section('title', 'Products')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📦 Products</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Product
    </a>
</div>

<div class="card shadow">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th><th>Image</th><th>Name</th><th>Category</th>
                <th>Price</th><th>Stock</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             width="50" height="50" 
                             style="object-fit:cover; border-radius:5px;">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>
                    <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.products.edit', $product) }}" 
                       class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form method="POST" 
                          action="{{ route('admin.products.destroy', $product) }}" 
                          class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" 
                                onclick="return confirm('Delete this product?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">No products found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $products->links() }}</div>

@endsection