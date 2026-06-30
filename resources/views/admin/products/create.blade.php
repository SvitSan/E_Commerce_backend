@extends('admin.layouts.app')
@section('title', 'Add Product')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>➕ Add New Product</h3>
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
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Product Information</h5>
            </div>
            <div class="card-body">
                @include('admin.components.product-form', [
                    'categories' => $categories,
                    'action' => route('admin.products.store'),
                    'submitText' => 'Save Product',
                    'submitIcon' => 'bi-check-lg',
                    'submitClass' => 'btn-success'
                ])
            </div>
        </div>
    </div>

    {{-- Image Upload Section --}}
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">🖼️ Product Image</h5>
            </div>
            <div class="card-body">
                {{-- Live preview slot the layout JS targets --}}
                <div id="currentImagePreview" class="mb-4" style="display:none;">
                    <p class="text-muted small mb-1">Preview</p>
                    <img id="currentPreviewImg"
                         src=""
                         alt="Preview"
                         class="img-fluid rounded"
                         style="max-width: 100%; max-height: 220px; object-fit: cover; border: 2px solid #ddd;">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Option 1: Upload File</label>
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

                <hr>

                <div class="mb-3">
                    <label class="form-label fw-bold">Option 2: Image URL</label>
                    <input type="url"
                           name="image_url"
                           class="form-control @error('image_url') is-invalid @enderror"
                           placeholder="https://example.com/image.jpg"
                           value="{{ old('image_url') }}"
                           id="imageUrl">
                    <div class="form-text text-muted">
                        <i class="bi bi-link-45deg"></i> Paste external image link
                    </div>
                    @error('image_url')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <div class="alert alert-info">
                    <small>
                        <i class="bi bi-lightbulb"></i>
                        <strong>Tip:</strong> Leave both fields empty to use the default placeholder image.
                        Provide <strong>either</strong> a file upload <strong>or</strong> a URL — not both.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
