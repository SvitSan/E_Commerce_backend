{{-- Reusable Product Image Component --}}
{{-- Usage: @component('admin.components.product-image', ['product' => $product, 'size' => 'thumbnail']) --}}
@props([
    'product',
    'size' => 'thumbnail', // thumbnail, medium, large
    'class' => '',
    'showBadge' => false
])

@php
    // Use the model's unified accessor which handles both uploaded files and external URLs
    $imageUrl = $product->image_url;
    $placeholder = match($size) {
        'thumbnail' => 'https://via.placeholder.com/50x50/e0e0e0/999999?text=No+Image',
        'medium' => 'https://via.placeholder.com/200x200/e0e0e0/999999?text=No+Image',
        'large' => 'https://via.placeholder.com/400x400/e0e0e0/999999?text=No+Image',
        default => 'https://via.placeholder.com/50x50/e0e0e0/999999?text=No+Image'
    };

    $imageClass = match($size) {
        'thumbnail' => 'product-thumbnail',
        'medium' => 'img-fluid rounded',
        'large' => 'img-fluid rounded',
        default => 'product-thumbnail'
    };

    $imageStyle = match($size) {
        'thumbnail' => '',
        'medium' => 'max-height: 200px; object-fit: cover; border: 2px solid #ddd;',
        'large' => 'max-height: 400px; object-fit: cover;',
        default => ''
    };
@endphp

<div class="product-image-wrapper {{ $class }}">
    <img src="{{ $imageUrl }}"
         alt="{{ $product->name }}"
         class="{{ $imageClass }}"
         style="{{ $imageStyle }}"
         loading="lazy"
         onerror="this.onerror=null; this.src='{{ $placeholder }}'; this.classList.add('image-error');">
    
    @if($showBadge)
        @if($product->image)
            <span class="badge bg-secondary mt-1" title="Uploaded file">
                <i class="bi bi-upload"></i> File
            </span>
        @elseif($product->image_url)
            <span class="badge bg-secondary mt-1" title="External URL">
                <i class="bi bi-link-45deg"></i> URL
            </span>
        @endif
    @endif
</div>
