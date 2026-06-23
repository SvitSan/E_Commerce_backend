<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // These fields can be saved to database
    protected $fillable = ['name', 'slug', 'description'];

    // One category has many products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}