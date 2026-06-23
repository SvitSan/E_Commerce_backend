@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')

<h3 class="mb-4">📊 Dashboard</h3>

{{-- Stats Cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary p-3 shadow">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="mb-1">Total Products</p>
                    <h2>{{ $stats['products'] }}</h2>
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
                    <h2>{{ $stats['categories'] }}</h2>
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
                    <h2>{{ $stats['orders'] }}</h2>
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
                    <h2>{{ $stats['users'] }}</h2>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card p-3 shadow">
    <h5>💰 Total Revenue: ${{ number_format($stats['revenue'], 2) }}</h5>
</div>

@endsection