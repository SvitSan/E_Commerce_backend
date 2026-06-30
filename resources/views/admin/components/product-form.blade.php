{{-- Reusable Product Form Component --}}
{{-- Usage: @include('admin.components.product-form', ['product' => $product ?? null, 'categories' => $categories, 'action' => route('admin.products.store')]) --}}
@props([
    'product' => null,
    'categories' => [],
    'action' => '',
    'submitText' => 'Save Product',
    'submitIcon' => 'bi-check-lg',
    'submitClass' => 'btn-success'
])

@php
    $isEdit = $product !== null;
@endphp

<form method="POST" 
      action="{{ $action }}" 
      enctype="multipart/form-data">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    {{-- Product Name --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Product Name *</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $product->name ?? '') }}"
               placeholder="Enter product name"
               required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Category --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Category *</label>
        <select name="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
                required>
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label class="form-label fw-bold">Description</label>
        <textarea name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  rows="4"
                  placeholder="Enter product description">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Price and Stock --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Price ($) *</label>
            <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number"
                       name="price"
                       step="0.01"
                       class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $product->price ?? '') }}"
                       placeholder="0.00"
                       required>
            </div>
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Stock *</label>
            <input type="number"
                   name="stock"
                   class="form-control @error('stock') is-invalid @enderror"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   placeholder="0"
                   required>
            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn {{ $submitClass }}">
            <i class="bi {{ $submitIcon }}"></i> {{ $submitText }}
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> Cancel
        </a>
    </div>
</form>