<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          "id" => $this->id,
          "name" => $this->name,
          "category_icon" => $this->category_icon,
          "category_description" => $this->category_description,
          "subcategories" => $this->market_subcategories->count() > 0 ? MarketSubcategoryResource::collection($this->market_subcategories) : [],
        ];
    }
}