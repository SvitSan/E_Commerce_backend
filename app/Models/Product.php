<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug',
        'description', 'price', 'stock', 'image', 'image_url'
    ];

    /**
     * Image source types for tracking
     */
    const IMAGE_SOURCE_NONE = 'none';
    const IMAGE_SOURCE_UPLOAD = 'upload';
    const IMAGE_SOURCE_URL = 'url';

    // Product belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the image source type (upload, url, or none)
     * Useful for displaying badges or conditional logic in views
     */
    public function getImageSourceAttribute(): string
    {
        if (!empty($this->attributes['image'])) {
            return self::IMAGE_SOURCE_UPLOAD;
        }
        
        if (!empty($this->attributes['image_url'])) {
            return self::IMAGE_SOURCE_URL;
        }
        
        return self::IMAGE_SOURCE_NONE;
    }

    /**
     * Whether this product has an image source of any kind
     */
    public function hasImage(): bool
    {
        return !empty($this->image) || !empty($this->image_url);
    }

    /**
     * Remove all image data on the model (does NOT save)
     */
    public function clearImage(): void
    {
        $this->image = null;
        $this->image_url = null;
    }

    /**
     * Get the product image URL (unified accessor)
     * Priority: uploaded file -> external URL -> default placeholder
     *
     * This accessor ensures images always display correctly:
     * 1. Checks for uploaded file in storage/app/public/
     * 2. Validates file exists before returning URL
     * 3. Falls back to external URL if provided
     * 4. Returns local placeholder as last resort
     *
     * Database storage:
     * - 'image' field: stores relative path like "products/abc123.jpg"
     * - 'image_url' field: stores external URL like "https://example.com/image.jpg"
     * - Both fields: NULL when no image (placeholder used)
     */
    public function getImageUrlAttribute(): string
    {
        $image    = $this->attributes['image']    ?? null;
        $imageUrl = $this->attributes['image_url'] ?? null;

        // Priority 1: Try uploaded file first
        if (!empty($image)) {
            // Normalize path - ensure it has 'products/' prefix
            $path = $image;
            if (!str_starts_with($path, 'products/')) {
                $path = 'products/' . ltrim($path, '/');
            }
            
            // Check if file actually exists in storage
            $fullPath = storage_path('app/public/' . $path);
            if (file_exists($fullPath)) {
                // File exists, return public URL
                return Storage::url($path);
            }
            
            // File doesn't exist - invalid path, skip to next option
            // This prevents broken image icons
        }

        // Priority 2: Try external URL
        if (!empty($imageUrl)) {
            // Return external URL as-is (could be https://example.com/image.jpg)
            return $imageUrl;
        }

        // Priority 3: Default placeholder (local SVG, no external dependency)
        return asset('storage/products/placeholder.svg');
    }

    /**
     * Delete the uploaded file from storage if it exists.
     * Should be called before saving the model with a new path
     * (or before deletion) to avoid orphan files.
     */
    public function deleteStoredImage(): void
    {
        if (!empty($this->attributes['image'])) {
            Storage::disk('public')->delete($this->attributes['image']);
        }
    }

    /**
     * Get the full storage path for the uploaded image
     * Useful for debugging or file operations
     */
    public function getImageStoragePath(): ?string
    {
        if (empty($this->attributes['image'])) {
            return null;
        }
        
        $path = $this->attributes['image'];
        if (!str_starts_with($path, 'products/')) {
            $path = 'products/' . ltrim($path, '/');
        }
        
        return storage_path('app/public/' . $path);
    }

    /**
     * Check if the uploaded image file actually exists in storage
     */
    public function imageFileExists(): bool
    {
        return !empty($this->attributes['image']) 
            && file_exists($this->getImageStoragePath());
    }
}
