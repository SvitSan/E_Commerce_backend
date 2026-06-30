<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - <?php echo $__env->yieldContent('title'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { width: 220px; min-height: 100vh; background: #1a1a2e; }
        .sidebar .nav-link { color: #ccc; padding: 10px 15px; border-radius: 8px; }
        .sidebar .nav-link:hover { background: #16213e; color: white; }
        .main-content { flex: 1; background: #f8f9fa; padding: 30px; }
        
        /* Product thumbnail styles */
        .product-thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid #e0e0e0;
            transition: transform 0.2s;
            background-color: #f8f9fa;
        }
        
        .product-thumbnail:hover {
            transform: scale(2.5);
            z-index: 1000;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            cursor: pointer;
        }
        
        .product-thumbnail[src*="placeholder"] {
            opacity: 0.7;
        }
        
        /* No image placeholder */
        .no-image-placeholder {
            width: 50px;
            height: 50px;
            background: #f0f0f0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 20px;
            border: 2px dashed #ddd;
        }
        
        .no-image-placeholder-large {
            width: 120px;
            height: 120px;
            background: #f0f0f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 40px;
            border: 2px dashed #ddd;
        }
        
        /* Pagination styling */
        .pagination {
            margin-bottom: 0;
        }
        
        .page-link {
            color: #0d6efd;
            border: 1px solid #dee2e6;
            margin: 0 2px;
            border-radius: 4px;
        }
        
        .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        
        .page-link:hover {
            color: #0a58ca;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }
        
        /* Card improvements */
        .card {
            border: none;
            border-radius: 10px;
        }
        
        .card-header {
            border-radius: 10px 10px 0 0 !important;
        }
        
        /* Table improvements */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table thead {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            transition: background-color 0.2s;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        /* Button improvements */
        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.875rem;
        }
        
        /* Tab improvements */
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
        }
        
        .nav-tabs .nav-link {
            color: #6c757d;
            border: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
        }
        
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            background: transparent;
        }
        
        .nav-tabs .nav-link:hover {
            border-bottom: 2px solid #0d6efd;
            color: #0d6efd;
            background: transparent;
        }
    </style>
</head>
<body>
<div class="d-flex">

    
    <div class="sidebar p-3">
        <h5 class="text-warning mb-4 text-center">🛒 Admin Panel</h5>
        <ul class="nav flex-column gap-1">
            <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a href="<?php echo e(route('admin.categories.index')); ?>" class="nav-link"><i class="bi bi-tags me-2"></i>Categories</a></li>
            <li><a href="<?php echo e(route('admin.products.index')); ?>" class="nav-link"><i class="bi bi-box me-2"></i>Products</a></li>
            <li><a href="<?php echo e(route('admin.orders.index')); ?>" class="nav-link"><i class="bi bi-cart3 me-2"></i>Orders</a></li>
            <li><a href="<?php echo e(route('admin.users.index')); ?>" class="nav-link"><i class="bi bi-people me-2"></i>Users</a></li>
            <li class="mt-4">
                <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

    
    <div class="main-content">
        
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Image preview script — works for BOTH create and edit pages.
    // Each preview element is optional; we just update whichever ones exist.
    document.addEventListener('DOMContentLoaded', function() {
        const imageFile = document.getElementById('imageFile');
        const currentImagePreview = document.getElementById('currentImagePreview');
        const currentPreviewImg   = document.getElementById('currentPreviewImg');
        const newImagePreview     = document.getElementById('newImagePreview');
        const newPreviewImg       = document.getElementById('newPreviewImg');

        function showFilePreview(src) {
            if (currentImagePreview && currentPreviewImg) {
                currentPreviewImg.src = src;
                currentImagePreview.style.display = 'block';
            }
            if (newImagePreview && newPreviewImg) {
                newPreviewImg.src = src;
                newImagePreview.style.display = 'block';
            }
        }

        function hideFilePreview() {
            if (currentImagePreview) currentImagePreview.style.display = 'none';
            if (newImagePreview)     newImagePreview.style.display     = 'none';
        }

        if (imageFile) {
            imageFile.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) { hideFilePreview(); return; }
                const reader = new FileReader();
                reader.onload = function(ev) { showFilePreview(ev.target.result); };
                reader.readAsDataURL(file);
            });
        }

        const imageUrl = document.getElementById('imageUrl');

        if (imageUrl) {
            let debounceTimer;
            imageUrl.addEventListener('input', function(e) {
                clearTimeout(debounceTimer);
                const url = e.target.value.trim();

                if (!url) {
                    hideFilePreview();
                    return;
                }

                if (!isValidUrl(url)) {
                    hideFilePreview();
                    return;
                }

                debounceTimer = setTimeout(function() {
                    showFilePreview(url);
                }, 400);
            });
        }
    });

    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }
</script>
</body>
</html>
<?php /**PATH C:\Users\bross\Desktop\E_Commerce_backend\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>