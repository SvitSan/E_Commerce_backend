<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'total_price' => $this->total_price,
            'status'      => $this->status,
            'address'     => $this->address,
            'created_at'  => $this->created_at->format('d M Y, h:i A'),

            // Load all items inside this order
            // Each item uses OrderItemResource format
            'items' => OrderItemResource::collection(
                $this->whenLoaded('items')
            ),
        ];
    }
}
