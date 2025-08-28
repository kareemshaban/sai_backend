<?php

namespace App\Http\Resources\Market\Api;

use App\Models\FavoriteProduct;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductAttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {


        return [
            "id" => (int) $this->id,
            "name" => $this->name,
            "type" => $this->type,
            "unit" => $this->unit,
        ];
    }
}
