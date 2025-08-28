<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Market\DeliveryArea;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $market_id = $request->has('market_id') ? $request->market_id : 0;

        return [
            "id" => (int) $this->id,
            "full_name" => $this->full_name,
            "country" => $this->country != null ? [
                "id" => (int) $this->country->id,
                "name" => $this->country->name,
            ] :  [],
            "street" => $this->street,
            "street_mark" => $this->street_mark,
            "phone" => $this->phone,
            "optional_phone" => $this->optional_phone,
            "is_default" => $this->is_default,
           
        ];
    }
}
