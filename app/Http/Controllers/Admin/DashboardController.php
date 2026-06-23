<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Count all data for dashboard cards
        $stats = [
            'products'   => Product::count(),
            'categories' => Category::count(),
            'orders'     => Order::count(),
            'users'      => User::where('is_admin', false)->count(),
            'revenue'    => Order::where('status', 'completed')->sum('total_price'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}