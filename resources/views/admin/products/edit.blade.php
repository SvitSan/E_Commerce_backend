@extends('admin.layouts.app')
@section('title', 'Edit Product')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>✏️ Edit Product</h3>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Product Information</h5>
            </div>
            <div class="card-body">
                <form method="POST"
                      action="{{ route('admin.products.update', $product) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Product Name *</label>
                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}"
                               placeholder="Enter product name"
                               required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Category *</label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Enter product description">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Price ($) *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number"
                                       name="price"
                                       step="0.01"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price) }}"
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
                                   value="{{ old('stock', $product->stock) }}"
                                   placeholder="0"
                                   required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Update Product
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">🖼️ Product Image</h5>
            </div>
            <div class="card-body">

                {{-- Current image preview --}}
                @if($product->hasImage())
                    <div class="text-center mb-3">
                        <img src="{{ $product->image_display }}"
                             alt="{{ $product->name }}"
                             class="img-fluid rounded"
                             style="max-width: 100%; max-height: 220px; object-fit: cover; border: 2px solid #ddd;"
                             onerror="this.src='https://via.placeholder.com/300x300?text=Image+Missing'">

                        <p class="text-muted small mt-2 mb-0">
                            Current image
                            @if($product->image)
                                <span class="badge bg-secondary">uploaded file</span>
                            @elseif($product->image_url)
                                <span class="badge bg-secondary">external URL</span>
                            @endif
                        </p>
                    </div>

                    {{-- Explicit "remove" toggle so users can clear the image deliberately --}}
                    <div class="form-check mb-3">
                        <input class="form-check-input"
                               type="checkbox"
                               name="remove_image"
                               id="remove_image"
                               value="1"
                               {{ old('remove_image') ? 'checked' : '' }}>
                        <label class="form-check-label text-danger" for="remove_image">
                            <i class="bi bi-trash"></i> Remove current image
                        </label>
                    </div>

                    <hr>
                @endif

                {{-- New image preview (revealed by JS when user picks a file or URL) --}}
                <div id="newImagePreview" class="mb-3" style="display:none;">
                    <p class="text-muted small mb-1">New image preview</p>
                    <img id="newPreviewImg"
                         src=""
                         alt="Preview"
                         class="img-fluid rounded"
                         style="max-width: 100%; max-height: 220px; object-fit: cover; border: 2px solid #28a745;">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Upload New File</label>
                    <input type="file"
                           name="image"
                           class="form-control @error('image') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/webp"
                           id="imageFile">
                    <div class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> JPG, PNG, WEBP (Max: 2MB)
                    </div>
                    @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Or New Image URL</label>
                    <input type="url"
                           name="image_url"
                           class="form-control @error('image_url') is-invalid @enderror"
                           placeholder="https://example.com/image.jpg"
                           value="{{ old('image_url', $product->image_url) }}"
                           id="imageUrl">
                    <div class="form-text text-muted">
                        <i class="bi bi-link-45deg"></i> Paste external image link
                    </div>
                    @error('image_url')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="alert alert-warning">
                    <small>
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Note:</strong> Submitting <strong>no change</strong> keeps the current image.
                        Tick <em>Remove current image</em> if you want to clear it instead.
                        Provide <strong>either</strong> a file <strong>or</strong> a URL — not both.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
