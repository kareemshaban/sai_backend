<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderCardResource extends JsonResource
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
            "product_count" => $this->items->count(),
            "statue" => $this->status,
            "statue_translate" => trans('market.'.$this->status),
            "order_datetime" => Carbon::parse($this->created_at)->format('h:i a d/m/y'),
        ];
    }
}
