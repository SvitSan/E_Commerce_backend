<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
    public function index()
    {
        // Get all categories from database
        // withCount('products') adds products_count field automatically
        $categories = Category::withCount('products')->get();

        // Return as JSON using CategoryResource format
        return response()->json([
            'success' => true,
            'message' => 'Categories fetched successfully',
            'data'    => CategoryResource::collection($categories),
        ]);
    }
}
