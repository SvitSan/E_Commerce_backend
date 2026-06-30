<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Product, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /** Validation rules shared by store and update */
    private function rules(int $ignoreId = null): array
    {
        return [
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:5000',
            'price'       => 'required|numeric|min:0|max:999999.99',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_url'   => 'nullable|url|max:2000',
            'remove_image'=> 'nullable|boolean',
        ];
    }

    private function messages(): array
    {
        return [
            'image.image'   => 'The uploaded file must be an image.',
            'image.mimes'   => 'Only JPG, PNG, and WEBP images are allowed.',
            'image.max'     => 'The image may not be larger than 2MB.',
            'image_url.url' => 'Please provide a valid URL (starting with http:// or https://).',
        ];
    }

    public function index(Request $request)
    {
        $query = Product::select('id', 'name', 'slug', 'price', 'stock', 'category_id', 'created_at', 'image', 'image_url')
            ->with('category:id,name')
            ->orderBy('created_at', 'desc');

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(10)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        // Reject both image file AND image_url supplied at the same time
        if ($request->hasFile('image') && !empty($data['image_url'])) {
            return back()->withErrors([
                'image' => 'Please choose only ONE image source: upload a file OR provide a URL, not both.',
            ])->withInput();
        }

        $imagePath = null;
        $imageUrl  = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif (!empty($data['image_url'])) {
            $imageUrl = $data['image_url'];
        }

        Product::create([
            'name'        => $data['name'],
            'slug'        => Str::slug($data['name']),
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'stock'       => $data['stock'],
            'image'       => $imagePath,
            'image_url'   => $imageUrl,
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('image') && !empty($data['image_url'])) {
            return back()->withErrors([
                'image' => 'Please choose only ONE image source: upload a file OR provide a URL, not both.',
            ])->withInput();
        }

        // Start from existing
        $imagePath = $product->image;
        $imageUrl  = $product->image_url;

        if ($request->boolean('remove_image')) {
            // Explicit "remove current image" -> drop the file from disk
            $product->deleteStoredImage();
            $imagePath = null;
            $imageUrl  = null;
        } elseif ($request->hasFile('image')) {
            // New file uploaded -> purge the old file from storage, save new path
            $product->deleteStoredImage();
            $imagePath = $request->file('image')->store('products', 'public');
            $imageUrl  = null;
        } elseif (!empty($data['image_url'])) {
            // Only the URL changed
            $imageUrl = $data['image_url'];
            if ($imagePath) {
                $product->deleteStoredImage();
                $imagePath = null;
            }
        }

        $product->update([
            'name'        => $data['name'],
            'slug'        => Str::slug($data['name']),
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'stock'       => $data['stock'],
            'image'       => $imagePath,
            'image_url'   => $imageUrl,
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated!');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        // Delete the file from storage along with the row
        $product->deleteStoredImage();
        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product deleted!');
    }
}
