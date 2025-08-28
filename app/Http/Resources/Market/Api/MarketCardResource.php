<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Market\Address;
use App\Models\Market\DeliveryArea;
use App\Models\Market\MarketReview;
use App\Models\Market\MarketProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketCardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $rate_by_me = null;
        $is_my_favorite = null;
        $lat = $request->has('lat') ? $request->lat : 0;
        $lng = $request->has('lng') ? $request->lng : 0;
        $day_number = Carbon::now()->dayOfWeek;
        $opens = $this->market_open_times->where('day_id', $day_number)->first();
        $from_time = null;
        $to_time = null;
        $address = null;

        if ($opens) {
            $from_time = Carbon::parse($opens->from_time)->format("H:i a");
            $to_time = Carbon::parse($opens->to_time)->format("H:i a");
        }

        if (auth()->check()) {

            $address_id = $request->has('address_id') ? $request->address_id : 0;
            $address = Address::where('id', $address_id)
                ->where('user_id', auth()->user()->id)->first();
        }


        return [
            "id" => (int) $this->id,
            "name" => $this->name,
            "logo" => getImagePath($this->logo),
            "cover" => getImagePath($this->market_cover),
            "category" => MarketCategoryCardResource::collection($this->market_types),
            "preparation_time_range" => json_decode($this->preparation_time_range, true),
            "is_free_delivery" => (int) $this->is_free_delivery,
            "products_count" => (int) MarketProduct::where([
                "state" => 'online',
                "market_id" => $this->id
            ])->count(),
            "is_my_favorite" => $is_my_favorite,
            "is_rate_by_me" => $rate_by_me,
            "is_open_now" => $this->isOpenNow(),
            "open_time" => [
                "from" => $from_time,
                "to" => $to_time
            ],
            "count_view" => (int) $this->count_view,
            "delivery_cost" => ($address != null) ? DeliveryArea::where('area_id', $address->area_id)
                ->where('market_id', $this->id)
                ->first('price')?->price : null,

        ];
    }
}
