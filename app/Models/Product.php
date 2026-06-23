<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'category_id', 'description', 'price', 'stock', 'image'
    ];

    // Product belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Product has many order items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
