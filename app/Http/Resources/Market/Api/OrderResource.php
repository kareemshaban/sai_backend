<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            "market" => [
                "id" => $this->market->id,
                "name" => $this->market->name,
                "logo" => $this->market->logo,
            ],
            "statue" => $this->status,
            "statue_translate" => trans('market.'.$this->status),
            "order_datetime" => Carbon::parse($this->created_at)->format('a h:i d/m/y'),
            "product_count" => $this->items->count(),
            "products" => OrderItemResource::collection($this->items),
            "delivery_type" => $this->delivery_type,
            "delivery_type_translate" => trans('market.'.$this->delivery_type),
            "address" => ($this->order_address!='' ||$this->order_address=null) ?$this->order_address:null,
            "part_cost" => $this->part_price,
            "discount_percent" => $this->discount,
            "discount_cost" => $this->discount,
            "delivery_cost" => $this->delivery_cost,
            "total_cost" => $this->total_cost,
        ];
    }
}
