<?php $__env->startSection('title', 'Product Details'); ?>
<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📦 Product Details</h3>
    <div>
        <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <?php $__env->startComponent('admin.components.product-image', ['product' => $product, 'size' => 'large']); ?>
                <?php echo $__env->renderComponent(); ?>
            </div>
        </div>
    </div>

    
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo e($product->name); ?></h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="30%">Category:</th>
                        <td><?php echo e($product->category->name ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Slug:</th>
                        <td><code><?php echo e($product->slug); ?></code></td>
                    </tr>
                    <tr>
                        <th>Price:</th>
                        <td><strong class="text-success">$<?php echo e(number_format($product->price, 2)); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Stock:</th>
                        <td>
                            <span class="badge <?php echo e($product->stock > 0 ? 'bg-success' : 'bg-danger'); ?> fs-6">
                                <?php echo e($product->stock); ?> units
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <?php if($product->stock > 0): ?>
                                <span class="text-success">✓ In Stock</span>
                            <?php else: ?>
                                <span class="text-danger">✗ Out of Stock</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td><?php echo e($product->created_at->format('F d, Y H:i')); ?></td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td><?php echo e($product->updated_at->format('F d, Y H:i')); ?></td>
                    </tr>
                </table>

                <?php if($product->description): ?>
                    <hr>
                    <h6>Description:</h6>
                    <p class="text-muted"><?php echo e($product->description); ?></p>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card shadow mt-3">
            <div class="card-body">
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Product
                    </a>
                    <form method="POST"
                          action="<?php echo e(route('admin.products.destroy', $product)); ?>"
                          class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/products/show.blade.php ENDPATH**/ ?>