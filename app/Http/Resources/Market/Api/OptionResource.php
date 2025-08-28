<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OptionResource extends JsonResource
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
            "price" => $this->price,
            "values" => count($this->option_values)>0 ? OptionValueResource::collection($this->option_values) : null,
        ];
    }
}
