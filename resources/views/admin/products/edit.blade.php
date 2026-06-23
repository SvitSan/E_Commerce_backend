@extends('admin.layouts.app')
@section('title', 'Edit Product')
@section('content')

<h3 class="mb-4">✏️ Edit Product</h3>

<div class="card shadow p-4" style="max-width: 650px;">

    {{-- 
        enctype="multipart/form-data" is REQUIRED when form has file upload
        @method('PUT') tells Laravel this is an UPDATE request not POST
    --}}
    <form method="POST" 
          action="{{ route('admin.products.update', $product) }}" 
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Product Name --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Product Name *</label>
            {{-- old('name', $product->name) means: 
                 if validation failed show old input, 
                 otherwise show current product name --}}
            <input type="text" 
                   name="name" 
                   class="form-control @error('name') is-invalid @enderror" 
                   value="{{ old('name', $product->name) }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Category Dropdown --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Category *</label>
            <select name="category_id" 
                    class="form-select @error('category_id') is-invalid @enderror">
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{-- Mark current category as selected --}}
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" 
                      class="form-control" 
                      rows="3">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Price and Stock side by side --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Price ($) *</label>
                <input type="number" 
                       name="price" 
                       step="0.01"
                       class="form-control @error('price') is-invalid @enderror" 
                       value="{{ old('price', $product->price) }}">
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Stock *</label>
                <input type="number" 
                       name="stock"
                       class="form-control @error('stock') is-invalid @enderror" 
                       value="{{ old('stock', $product->stock) }}">
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Current Image Preview --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Current Image</label><br>
            @if($product->image)
                {{-- Show existing image --}}
                <img src="{{ asset('storage/' . $product->image) }}" 
                     width="120" 
                     height="120"
                     style="object-fit:cover; border-radius:8px; border:1px solid #ddd;"
                     class="mb-2">
                <p class="text-muted small">Upload new image below to replace this one</p>
            @else
                <p class="text-muted small">No image uploaded yet</p>
            @endif
        </div>

        {{-- New Image Upload --}}
        <div class="mb-3">
            <label class="form-label fw-bold">Upload New Image (optional)</label>
            <input type="file" 
                   name="image" 
                   class="form-control" 
                   accept="image/*">
            @error('image')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Update Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection