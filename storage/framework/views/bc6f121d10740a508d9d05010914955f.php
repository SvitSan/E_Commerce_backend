

<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'product',
    'size' => 'thumbnail', // thumbnail, medium, large
    'class' => '',
    'showBadge' => false
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'product',
    'size' => 'thumbnail', // thumbnail, medium, large
    'class' => '',
    'showBadge' => false
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Use the model's unified accessor which handles both uploaded files and external URLs
    $imageUrl = $product->image_url;
    $placeholder = match($size) {
        'thumbnail' => asset('storage/products/placeholder.svg'),
        'medium' => asset('storage/products/placeholder.svg'),
        'large' => asset('storage/products/placeholder.svg'),
        default => asset('storage/products/placeholder.svg')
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
?>

<div class="product-image-wrapper <?php echo e($class); ?>">
    <img src="<?php echo e($imageUrl); ?>"
         alt="<?php echo e($product->name); ?>"
         class="<?php echo e($imageClass); ?>"
         style="<?php echo e($imageStyle); ?>"
         loading="lazy"
         onerror="this.onerror=null; this.src='<?php echo e($placeholder); ?>'; this.classList.add('image-error');">
    
    <?php if($showBadge): ?>
        <?php if($product->image): ?>
            <span class="badge bg-secondary mt-1" title="Uploaded file">
                <i class="bi bi-upload"></i> File
            </span>
        <?php elseif($product->image_url): ?>
            <span class="badge bg-secondary mt-1" title="External URL">
                <i class="bi bi-link-45deg"></i> URL
            </span>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/components/product-image.blade.php ENDPATH**/ ?>