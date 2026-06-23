<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request): array
    {
        // This controls exactly what fields Vue will receive
        // We pick only what Vue needs - nothing extra
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,

            // Count how many products are in this category
            // Only loads if we used ->withCount('products') in controller
            'products_count' => $this->whenLoaded(
                'products',
                fn() => $this->products->count()
            ),
        ];
    }
}
