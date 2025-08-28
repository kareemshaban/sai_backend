<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketSubcategoryResource extends JsonResource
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
          "patterns" => $this->subcategory_models()->count() > 0 ? SubcategoryModelResource::collection($this->subcategory_models()) : [],
        ];
    }
}