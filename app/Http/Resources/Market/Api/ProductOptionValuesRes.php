<?php

namespace App\Http\Resources\Market\Api;

use App\Http\Resources\UserResource;
use App\Models\Market;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductOptionValuesRes extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $val = json_encode($this->option_value_id);

        return [
            "id" => (int) $this->id,
            "qnt" => (int) $this->id,
            "buy_price" => $this->buy_price,
            "option_value_id" => array_keys(json_decode($val,true)),
            "min_order_qnt" => $this->min_order_qnt,
            "max_order_qnt" => $this->max_order_qnt,
        ];
    }
}
