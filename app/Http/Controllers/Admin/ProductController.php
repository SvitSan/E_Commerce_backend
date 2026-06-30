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

    /**
     * Handle image upload/URL processing for a product
     * Returns array: [$imagePath, $imageUrl, $error]
     */
    private function processImage(Request $request, ?Product $product = null): array
    {
        $imagePath = $product?->image;
        $imageUrl  = $product?->image_url;
        $error = null;

        // Handle explicit image removal
        if ($request->boolean('remove_image')) {
            if ($product) {
                $product->deleteStoredImage();
            }
            return [null, null, null];
        }

        // Reject both image file AND image_url supplied at the same time
        if ($request->hasFile('image') && !empty($request->input('image_url'))) {
            return [null, null, 'Please choose only ONE image source: upload a file OR provide a URL, not both.'];
        }

        // Handle new file upload
        if ($request->hasFile('image')) {
            // Delete old image if updating
            if ($product) {
                $product->deleteStoredImage();
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $imageUrl  = null;
        }
        // Handle URL input
        elseif (!empty($request->input('image_url'))) {
            $imageUrl  = $request->input('image_url');
            $imagePath = null;
        }

        return [$imagePath, $imageUrl, $error];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        // Process image
        [$imagePath, $imageUrl, $error] = $this->processImage($request);

        if ($error) {
            return back()->withErrors(['image' => $error])->withInput();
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
                         ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules(), $this->messages());

        // Process image
        [$imagePath, $imageUrl, $error] = $this->processImage($request, $product);

        if ($error) {
            return back()->withErrors(['image' => $error])->withInput();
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
                         ->with('success', 'Product updated successfully!');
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
