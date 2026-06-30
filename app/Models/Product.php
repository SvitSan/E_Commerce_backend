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
     * Order: uploaded file -> external URL -> default placeholder
     *
     * Handles various path formats and ensures file exists before returning URL.
     */
    public function getImageUrlAttribute(): string
    {
        $image    = $this->attributes['image']    ?? null;
        $imageUrl = $this->attributes['image_url'] ?? null;

        // Try uploaded file first
        if (!empty($image)) {
            // Normalize path - ensure it has 'products/' prefix
            $path = $image;
            if (!str_starts_with($path, 'products/')) {
                $path = 'products/' . ltrim($path, '/');
            }
            
            // Check if file exists in storage
            $fullPath = storage_path('app/public/' . $path);
            if (file_exists($fullPath)) {
                return Storage::url($path);
            }
            
            // If file doesn't exist, clear the invalid path
            // This prevents showing broken images
        }

        // Try external URL
        if (!empty($imageUrl)) {
            return $imageUrl;
        }

        // Default placeholder
        return 'https://via.placeholder.com/600x600/e0e0e0/999999?text=No+Image';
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
}
