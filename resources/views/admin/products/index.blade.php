@extends('admin.layouts.app')
@section('title', 'Products')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📦 Products</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Product
    </a>
</div>

@if(request('category'))
    <div class="alert alert-info mb-3">
        <i class="bi bi-funnel"></i> Filtering by category:
        <strong>{{ $products->first()->category->name ?? 'Unknown' }}</strong>
        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary ms-2">
            <i class="bi bi-x-circle"></i> Clear Filter
        </a>
    </div>
@endif

<div class="card shadow">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        <img src="{{ $product->image_display }}"
                             alt="{{ $product->name }}"
                             class="product-thumbnail"
                             loading="lazy"
                             onerror="this.src='https://via.placeholder.com/50x50?text=No+Image'">
                    </td>
                    <td>
                        <strong>{{ $product->name }}</strong>
                        @if($product->image)
                            <span class="badge bg-secondary" title="Uploaded file">
                                <i class="bi bi-upload"></i>
                            </span>
                        @elseif($product->image_url)
                            <span class="badge bg-secondary" title="External URL">
                                <i class="bi bi-link-45deg"></i>
                            </span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.products.index', ['category' => $product->category_id]) }}"
                           class="text-decoration-none">
                            {{ $product->category->name ?? '-' }}
                        </a>
                    </td>
                    <td>${{ number_format($product->price, 2) }}</td>
                    <td>
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.products.show', $product) }}"
                           class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST"
                              action="{{ route('admin.products.destroy', $product) }}"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this product? The image file will also be removed.')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No products yet.
                        <a href="{{ route('admin.products.create') }}">Add your first product →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results
    </div>
    <div>
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
