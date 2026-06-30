<?php $__env->startSection('title', 'Orders'); ?>
<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>🛒 All Orders</h3>
    
</div>

<div class="card shadow">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><strong>#<?php echo e($order->id); ?></strong></td>

                
                <td><?php echo e($order->user->name ?? 'Deleted User'); ?></td>
                <td><?php echo e($order->user->email ?? '-'); ?></td>

                <td>$<?php echo e(number_format($order->total_price, 2)); ?></td>

                
                <td>
                    <?php if($order->status === 'pending'): ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php elseif($order->status === 'processing'): ?>
                        <span class="badge bg-info">Processing</span>
                    <?php elseif($order->status === 'completed'): ?>
                        <span class="badge bg-success">Completed</span>
                    <?php elseif($order->status === 'cancelled'): ?>
                        <span class="badge bg-danger">Cancelled</span>
                    <?php endif; ?>
                </td>

                <td><?php echo e($order->created_at->format('d M Y')); ?></td>

                <td>
                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" 
                       class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> View
                    </a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    No orders yet
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div class="mt-3"><?php echo e($orders->links()); ?></div>

<?php $__env->stopSection(); ?> 
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>