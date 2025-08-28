<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => (int) $this->product->id,
            "name" => $this->product->name,
            "description" => $this->product->description,
            "quantity" => $this->quantity,
            "price" => $this->product_price,
            "image" => $this->product->images[0]->image_path,
        ];
    }
}
