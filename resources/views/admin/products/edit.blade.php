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
    {{-- Product Form --}}
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Product Information</h5>
            </div>
            <div class="card-body">
                @include('admin.components.product-form', [
                    'product' => $product,
                    'categories' => $categories,
                    'action' => route('admin.products.update', $product),
                    'submitText' => 'Update Product',
                    'submitIcon' => 'bi-check-lg',
                    'submitClass' => 'btn-primary'
                ])
            </div>
        </div>
    </div>

    {{-- Image Management Section --}}
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">🖼️ Product Image</h5>
            </div>
            <div class="card-body">
                {{-- Current image preview --}}
                @if($product->hasImage())
                    <div class="text-center mb-3">
                        @component('admin.components.product-image', ['product' => $product, 'size' => 'medium'])
                        @endcomponent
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
