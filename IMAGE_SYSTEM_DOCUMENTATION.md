# Product Image System Documentation

## Overview
The product image system supports three image sources with a unified accessor:
1. **Uploaded files** - Stored in `storage/app/public/products/`
2. **External URLs** - Any valid HTTP/HTTPS URL
3. **Default placeholder** - Local SVG when no image is provided

## Database Schema

### products table
- `image` (nullable) - Stores the file path relative to `storage/app/public/`
  - Example: `products/abc123.jpg`
  - NULL when using external URL or no image
  
- `image_url` (nullable) - Stores external image URLs
  - Example: `https://example.com/image.jpg`
  - NULL when using uploaded file or no image

**Important**: The placeholder URL is NEVER stored in the database. It's only returned by the accessor when both fields are NULL.

## Image Priority (Product Model Accessor)

The `getImageUrlAttribute()` method in `app/Models/Product.php` follows this order:

```php
1. Check 'image' field (uploaded file)
   - Normalize path to ensure 'products/' prefix
   - Verify file exists in storage/app/public/
   - Return Storage::url() if exists
   
2. Check 'image_url' field (external URL)
   - Return the URL as-is
   
3. Return default placeholder
   - asset('storage/products/placeholder.svg')
```

## File Upload Flow

### Creating a Product with Image Upload

1. **User Action**: Selects file in form (`<input type="file" name="image">`)
2. **Controller**: `ProductController::store()` calls `processImage()`
3. **Processing**:
   ```php
   $imagePath = $request->file('image')->store('products', 'public');
   // Stores in: storage/app/public/products/{random-filename}.jpg
   // Returns: "products/{random-filename}.jpg"
   ```
4. **Database**: Saves path to `image` column, sets `image_url` to NULL
5. **Display**: Accessor returns `http://localhost/storage/products/{filename}.jpg`

### Creating a Product with External URL

1. **User Action**: Enters URL in form (`<input type="url" name="image_url">`)
2. **Controller**: `processImage()` extracts the URL
3. **Database**: Saves URL to `image_url` column, sets `image` to NULL
4. **Display**: Accessor returns the external URL directly

### Creating a Product with No Image

1. **User Action**: Leaves both fields empty
2. **Database**: Both `image` and `image_url` are NULL
3. **Display**: Accessor returns local placeholder SVG

## Storage Configuration

### filesystems.php
```php
'public' => [
    'driver' => 'local',
    'root' => storage_path('app/public'),
    'url' => env('APP_URL') . '/storage',
    'visibility' => 'public',
]
```

### Symbolic Link
```bash
php artisan storage:link
# Creates: public/storage -> storage/app/public
```

This allows accessing files via: `http://localhost/storage/products/image.jpg`

## Blade Template Usage

### Reusable Component
```blade
@component('admin.components.product-image', [
    'product' => $product,
    'size' => 'thumbnail' // thumbnail, medium, large
])
@endcomponent
```

### Direct Accessor Usage
```blade
<img src="{{ $product->image_url }}" alt="{{ $product->name }}">
```

## Image Display Locations

1. **Product List** (`admin/products/index.blade.php`)
   - Uses thumbnail size (50x50)
   - Shows all products in table

2. **Product Detail** (`admin/products/show.blade.php`)
   - Uses large size (400x400)
   - Shows full product information

3. **Product Create/Edit** (`admin/products/create.blade.php`, `edit.blade.php`)
   - Shows current image preview
   - Allows upload or URL input
   - Real-time preview via JavaScript

## Validation Rules

```php
'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // 2MB max
'image_url' => 'nullable|url|max:2000',
```

**Important**: Users can only provide ONE image source (file OR URL, not both).

## Common Operations

### Update Product Image (Upload New File)
```php
// Old file is automatically deleted
$imagePath = $request->file('image')->store('products', 'public');
$product->update(['image' => $imagePath, 'image_url' => null]);
```

### Update Product Image (External URL)
```php
$product->update(['image_url' => 'https://...', 'image' => null]);
```

### Remove Product Image
```php
$product->deleteStoredImage(); // Deletes file from storage
$product->update(['image' => null, 'image_url' => null]);
```

### Delete Product
```php
$product->deleteStoredImage(); // Cleanup file
$product->delete(); // Delete database record
```

## Troubleshooting

### Image Not Showing
1. Check database: `SELECT id, image, image_url FROM products`
2. Verify file exists: `storage/app/public/products/{filename}`
3. Check symlink: `public/storage` should exist
4. Clear cache: `php artisan view:clear`

### Broken Image Icon
- **Cause**: File path in database but file missing from storage
- **Solution**: Accessor checks `file_exists()` and falls back to next option

### Placeholder Showing When It Shouldn't
- **Cause**: Both `image` and `image_url` are NULL in database
- **Solution**: Upload an image or provide external URL

## Security Notes

1. **File Uploads**: Validated as images only (jpg, jpeg, png, webp)
2. **URL Validation**: Must be valid URL format
3. **File Size**: Maximum 2MB per image
4. **Storage**: Files stored outside web root, accessed via symlink
5. **No Direct Execution**: Uploaded files in storage are not executable

## Best Practices

1. **Never store placeholder URLs in database** - Only the accessor should return placeholders
2. **Always clear old files** - `deleteStoredImage()` is called before updating
3. **Use the component** - Ensures consistent image rendering across all pages
4. **Check file existence** - Accessor validates file exists before returning URL
5. **Local placeholder** - No dependency on external services

## Testing the System

### Test 1: Verify Placeholder Works
```bash
curl http://localhost:8000/storage/products/placeholder.svg
# Should return SVG image
```

### Test 2: Check Database State
```bash
php artisan tinker --execute="echo DB::table('products')->select('id', 'image', 'image_url')->get()->toJson();"
# Should show: [{"id":4,"image":null,"image_url":null}]
```

### Test 3: Verify Accessor
```bash
php artisan tinker --execute="echo App\Models\Product::first()->image_url;"
# Should return: http://localhost/storage/products/placeholder.svg
```

### Test 4: Upload Image via Admin Panel
1. Go to: http://localhost:8000/admin/products/create
2. Fill product details
3. Upload image file
4. Submit form
5. Check database: `image` field should have path like `products/abc123.jpg`
6. Check storage: File should exist in `storage/app/public/products/`
7. View product list: Image should display

### Test 5: External URL
1. Go to: http://localhost:8000/admin/products/{id}/edit
2. Enter external URL: `https://example.com/image.jpg`
3. Submit form
4. Check database: `image_url` field should have the URL
5. View product: Should display external image

## Summary

The image system is now robust and follows Laravel best practices:
- ✅ Unified accessor handles all image sources
- ✅ Files stored securely in storage/app/public/
- ✅ Database only stores actual data (no placeholders)
- ✅ Local placeholder eliminates external dependencies
- ✅ Automatic cleanup of old files
- ✅ Consistent rendering across all views
- ✅ Proper validation and error handling