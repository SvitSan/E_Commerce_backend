<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;

// Debug route - REMOVE AFTER TESTING
Route::get('/debug/product/{id}', function ($id) {
    $product = \App\Models\Product::findOrFail($id);
    
    return response()->json([
        'id' => $product->id,
        'name' => $product->name,
        'image_db' => $product->image,
        'image_url_db' => $product->image_url,
        'image_display' => $product->image_display,
        'has_image' => $product->hasImage(),
        'file_exists' => $product->image ? file_exists(public_path('storage/' . $product->image)) : false,
        'full_path' => $product->image ? public_path('storage/' . $product->image) : null,
    ]);
});

// Redirect root to admin login
Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {

    // ---- PUBLIC: No login needed ----
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // ---- PROTECTED: Must be admin ----
    Route::middleware('admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('users', [UserController::class, 'index'])->name('users.index');
    });
});