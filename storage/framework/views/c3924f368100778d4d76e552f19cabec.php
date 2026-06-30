<?php $__env->startSection('title', 'Add Product'); ?>
<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>➕ Add New Product</h3>
</div>

<?php if($errors->any()): ?>
    <div class="alert alert-danger">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-2">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row">
    
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Product Information</h5>
            </div>
            <div class="card-body">
                <?php echo $__env->make('admin.components.product-form', [
                    'categories' => $categories,
                    'action' => route('admin.products.store'),
                    'submitText' => 'Save Product',
                    'submitIcon' => 'bi-check-lg',
                    'submitClass' => 'btn-success'
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">🖼️ Product Image</h5>
            </div>
            <div class="card-body">
                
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
                           class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           accept="image/jpeg,image/png,image/webp"
                           id="imageFile">
                    <div class="form-text text-muted">
                        <i class="bi bi-info-circle"></i> JPG, PNG, WEBP (Max: 2MB)
                    </div>
                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label fw-bold">Option 2: Image URL</label>
                    <input type="url"
                           name="image_url"
                           class="form-control <?php $__errorArgs = ['image_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="https://example.com/image.jpg"
                           value="<?php echo e(old('image_url')); ?>"
                           id="imageUrl">
                    <div class="form-text text-muted">
                        <i class="bi bi-link-45deg"></i> Paste external image link
                    </div>
                    <?php $__errorArgs = ['image_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/products/create.blade.php ENDPATH**/ ?>