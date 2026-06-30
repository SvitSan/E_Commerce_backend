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
     * Safe against models that were never loaded from the DB
     * (e.g. cloned instances during tests).
     */
    public function getImageDisplayAttribute(): string
    {
        $image    = $this->attributes['image']    ?? null;
        $imageUrl = $this->attributes['image_url'] ?? null;

        if (!empty($image)) {
            return asset('storage/' . $image);
        }

        if (!empty($imageUrl)) {
            return $imageUrl;
        }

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
