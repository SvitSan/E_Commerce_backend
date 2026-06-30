<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/products
    // GET /api/products?category_id=1
    // GET /api/products?min_price=10&max_price=100
    public function index(Request $request)
    {
        // Start building query with select to optimize
        // withAvg = calculate average rating from reviews table
        // withCount = count how many reviews this product has
        $query = Product::select('id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'category_id', 'created_at')
            ->with('category:id,name')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        // Filter by category if Vue sends ?category_id=1
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by min price if Vue sends ?min_price=10
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Filter by max price if Vue sends ?max_price=100
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // paginate(12) means show 12 products per page
        // Vue can send ?page=2 to get next page
        $products = $query->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'Products fetched successfully',
            'data'    => ProductResource::collection($products),

            // Pagination info so Vue knows total pages
            'pagination' => [
                'total'        => $products->total(),
                'per_page'     => $products->perPage(),
                'current_page' => $products->currentPage(),
                'last_page'    => $products->lastPage(),
            ],
        ]);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        // Find product by ID with optimized select
        // with('category') loads category relationship
        // withAvg loads average star rating
        $product = Product::select('id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'category_id', 'created_at')
            ->with('category:id,name')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->find($id);

        // If product not found return 404
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product fetched successfully',
            'data'    => new ProductResource($product),
        ]);
    }

    // GET /api/products/search?q=iphone
    public function search(Request $request)
    {
        // Validate search query
        $request->validate([
            'q' => 'required|string|min:2|max:100',
        ]);

        $keyword = $request->get('q');

        // Search in name and description with optimized query
        $products = Product::select('id', 'name', 'slug', 'description', 'price', 'stock', 'image', 'category_id', 'created_at')
            ->with('category:id,name')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where(function ($query) use ($keyword) {
                $query->where('name', 'LIKE', "%{$keyword}%")
                      ->orWhere('description', 'LIKE', "%{$keyword}%");
            })
            ->paginate(12);

        return response()->json([
            'success' => true,
            'message' => "Search results for: {$keyword}",
            'data'    => ProductResource::collection($products),
        ]);
    }
}
