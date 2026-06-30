<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<h3 class="mb-4">📊 Dashboard</h3>


<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary p-3 shadow">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="mb-1">Total Products</p>
                    <h2><?php echo e($stats['products']); ?></h2>
                </div>
                <i class="bi bi-box fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success p-3 shadow">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="mb-1">Categories</p>
                    <h2><?php echo e($stats['categories']); ?></h2>
                </div>
                <i class="bi bi-tags fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning p-3 shadow">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="mb-1">Total Orders</p>
                    <h2><?php echo e($stats['orders']); ?></h2>
                </div>
                <i class="bi bi-cart3 fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info p-3 shadow">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="mb-1">Total Users</p>
                    <h2><?php echo e($stats['users']); ?></h2>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card p-3 shadow">
    <h5>💰 Total Revenue: $<?php echo e(number_format($stats['revenue'], 2)); ?></h5>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>