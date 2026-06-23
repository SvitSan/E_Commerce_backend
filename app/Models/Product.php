<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug',
        'description', 'price', 'stock', 'image'
    ];

    // Product belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ✅ THIS WAS MISSING - Add this!
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}