<?php $__env->startSection('title', 'Edit Product'); ?>
<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>✏️ Edit Product</h3>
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
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Product Information</h5>
            </div>
            <div class="card-body">
                <?php echo $__env->make('admin.components.product-form', [
                    'product' => $product,
                    'categories' => $categories,
                    'action' => route('admin.products.update', $product),
                    'submitText' => 'Update Product',
                    'submitIcon' => 'bi-check-lg',
                    'submitClass' => 'btn-primary'
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">🖼️ Product Image</h5>
            </div>
            <div class="card-body">
                
                <?php if($product->hasImage()): ?>
                    <div class="text-center mb-3">
                        <?php $__env->startComponent('admin.components.product-image', ['product' => $product, 'size' => 'medium']); ?>
                        <?php echo $__env->renderComponent(); ?>
                    </div>

                    
                    <div class="form-check mb-3">
                        <input class="form-check-input"
                               type="checkbox"
                               name="remove_image"
                               id="remove_image"
                               value="1"
                               <?php echo e(old('remove_image') ? 'checked' : ''); ?>>
                        <label class="form-check-label text-danger" for="remove_image">
                            <i class="bi bi-trash"></i> Remove current image
                        </label>
                    </div>

                    <hr>
                <?php endif; ?>

                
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

                <div class="mb-3">
                    <label class="form-label fw-bold">Or New Image URL</label>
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
                           value="<?php echo e(old('image_url', $product->image_url)); ?>"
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>