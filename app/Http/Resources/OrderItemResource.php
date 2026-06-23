<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'       => $this->id,
            'quantity' => $this->quantity,

            // Price at the time of ordering
            // (product price might change later, this saves original price)
            'price'    => $this->price,

            // quantity × price = subtotal for this item
            'subtotal' => $this->quantity * $this->price,

            // Product info inside each order item
            'product'  => $this->whenLoaded('product', function () {
                return [
                    'id'    => $this->product->id,
                    'name'  => $this->product->name,
                    'image' => $this->product->image
                        ? asset('storage/' . $this->product->image)
                        : null,
                ];
            }),
        ];
    }
}
