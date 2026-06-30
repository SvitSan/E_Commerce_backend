<?php $__env->startSection('title', 'Products'); ?>
<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>📦 Products</h3>
    <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Add Product
    </a>
</div>

<?php if(request('category')): ?>
    <div class="alert alert-info mb-3">
        <i class="bi bi-funnel"></i> Filtering by category:
        <strong><?php echo e($products->first()->category->name ?? 'Unknown'); ?></strong>
        <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-sm btn-outline-primary ms-2">
            <i class="bi bi-x-circle"></i> Clear Filter
        </a>
    </div>
<?php endif; ?>

<div class="card shadow">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 80px;">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th class="text-end" style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <?php $__env->startComponent('admin.components.product-image', ['product' => $product, 'size' => 'thumbnail']); ?>
                        <?php echo $__env->renderComponent(); ?>
                    </td>
                    <td>
                        <strong><?php echo e($product->name); ?></strong>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.products.index', ['category' => $product->category_id])); ?>"
                           class="text-decoration-none">
                            <?php echo e($product->category->name ?? '-'); ?>

                        </a>
                    </td>
                    <td>$<?php echo e(number_format($product->price, 2)); ?></td>
                    <td>
                        <span class="badge <?php echo e($product->stock > 0 ? 'bg-success' : 'bg-danger'); ?>">
                            <?php echo e($product->stock); ?>

                        </span>
                    </td>
                    <td class="text-end">
                        <a href="<?php echo e(route('admin.products.show', $product)); ?>"
                           class="btn btn-sm btn-info text-white"
                           title="View">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?php echo e(route('admin.products.edit', $product)); ?>"
                           class="btn btn-sm btn-warning"
                           title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST"
                              action="<?php echo e(route('admin.products.destroy', $product)); ?>"
                              class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this product? The image file will also be removed.')"
                                    title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No products yet.
                        <a href="<?php echo e(route('admin.products.create')); ?>">Add your first product →</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Showing <?php echo e($products->firstItem() ?? 0); ?> to <?php echo e($products->lastItem() ?? 0); ?> of <?php echo e($products->total()); ?> results
    </div>
    <div>
        <?php echo e($products->links('pagination::bootstrap-5')); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/products/index.blade.php ENDPATH**/ ?>