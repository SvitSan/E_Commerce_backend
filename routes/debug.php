<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::get('/debug/product/{id}', function ($id) {
    $product = Product::findOrFail($id);
    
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