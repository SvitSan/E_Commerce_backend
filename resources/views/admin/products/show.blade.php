@extends('admin.layouts.app')
@section('title', 'Product Details')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📦 Product Details</h3>
    <div>
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    {{-- Product Image --}}
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <img src="{{ $product->image_display }}"
                     alt="{{ $product->name }}"
                     class="img-fluid rounded"
                     style="max-height: 400px; object-fit: cover;"
                     onerror="this.src='https://via.placeholder.com/400x400?text=No+Image'">

                <p class="text-muted small mt-2 mb-0">
                    @if($product->image)
                        <i class="bi bi-upload"></i> Uploaded file: <code>{{ $product->image }}</code>
                    @elseif($product->image_url)
                        <i class="bi bi-link-45deg"></i> External URL
                    @else
                        <i class="bi bi-image"></i> Default placeholder
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Product Information --}}
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">{{ $product->name }}</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="30%">Category:</th>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Slug:</th>
                        <td><code>{{ $product->slug }}</code></td>
                    </tr>
                    <tr>
                        <th>Price:</th>
                        <td><strong class="text-success">${{ number_format($product->price, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Stock:</th>
                        <td>
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ $product->stock }} units
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            @if($product->stock > 0)
                                <span class="text-success">✓ In Stock</span>
                            @else
                                <span class="text-danger">✗ Out of Stock</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td>{{ $product->created_at->format('F d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $product->updated_at->format('F d, Y H:i') }}</td>
                    </tr>
                </table>

                @if($product->description)
                    <hr>
                    <h6>Description:</h6>
                    <p class="text-muted">{{ $product->description }}</p>
                @endif

                @if($product->image_url)
                    <hr>
                    <h6>Image Source URL:</h6>
                    <p class="text-muted small">
                        <i class="bi bi-link-45deg"></i>
                        <a href="{{ $product->image_url }}" target="_blank" rel="noopener">
                            {{ $product->image_url }}
                        </a>
                    </p>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="card shadow mt-3">
            <div class="card-body">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Product
                    </a>
                    <form method="POST"
                          action="{{ route('admin.products.destroy', $product) }}"
                          class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
