<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { width: 220px; min-height: 100vh; background: #1a1a2e; }
        .sidebar .nav-link { color: #ccc; padding: 10px 15px; border-radius: 8px; }
        .sidebar .nav-link:hover { background: #16213e; color: white; }
        .main-content { flex: 1; background: #f8f9fa; padding: 30px; }
    </style>
</head>
<body>
<div class="d-flex">

    {{-- SIDEBAR --}}
    <div class="sidebar p-3">
        <h5 class="text-warning mb-4 text-center">🛒 Admin Panel</h5>
        <ul class="nav flex-column gap-1">
            <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a href="{{ route('admin.categories.index') }}" class="nav-link"><i class="bi bi-tags me-2"></i>Categories</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="nav-link"><i class="bi bi-box me-2"></i>Products</a></li>
            <li><a href="{{ route('admin.orders.index') }}" class="nav-link"><i class="bi bi-cart3 me-2"></i>Orders</a></li>
            <li><a href="{{ route('admin.users.index') }}" class="nav-link"><i class="bi bi-people me-2"></i>Users</a></li>
            <li class="mt-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 