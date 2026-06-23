<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,

            // Convert image path to full URL
            // Without this: "products/abc.jpg"
            // With this: "http://localhost:8000/storage/products/abc.jpg"
            'image' => $this->image
                ? asset('storage/' . $this->image)
                : null,

            // Show category info inside product
            // Only loads if we used ->with('category') in controller
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id'   => $this->category->id,
                    'name' => $this->category->name,
                ];
            }),

            // Average star rating from all reviews
            'rating_avg' => $this->reviews_avg_rating
                ? round($this->reviews_avg_rating, 1)
                : null,

            // How many people reviewed this product
            'reviews_count' => $this->reviews_count ?? 0,

            'created_at' => $this->created_at->format('d M Y'),
        ];
    }
}
