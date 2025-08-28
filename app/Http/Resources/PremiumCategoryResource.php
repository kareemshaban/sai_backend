<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PremiumCategoryResource extends JsonResource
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
          "badge" => $this->badge,
          "activation_price" => $this->activation_price,
          "renewal_price" => $this->renewal_price,
          "privileges" => $this->privileges->pluck('premium_privilege_id'),
          "count" => $this->privileges->count(),
        ];
    }
}