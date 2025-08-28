<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Market\FavoriteProduct;
use App\Models\Market\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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

        if (auth()->check()) {
            $rate =  ProductReview::where('user_id', auth()->user()->id)
                ->where('product_id', $this->id)
                ->first();

            $rate_by_me = $rate ? 1 : 0;

            $favorite = FavoriteProduct::where('user_id', auth()->user()->id)
            ->where('product_id', $this->id)
            ->first();

            $is_my_favorite = $favorite ? 1 : 0;

        }

        return [
            "id" => (int) $this->id,
            "name" => $this->name,
            "market" => [
                "id" => (int) $this->market->id,
                "name" => $this->market->name,
                "logo" => getImagePath($this->market->logo),
            ],
            "category" => CategoryCardResource::make($this->category),
            "description" => $this->description,
            "quantity" => (int) $this->quantity,
            'min_order_qnt' => $this->min_order_qnt,
            'max_order_qnt' => $this->max_order_qnt,
            "code" => $this->code,
            "buy_price" => (float) $this->buy_price,
            "offer_price" => (float) $this->sale_price,
            "is_my_favorite" => $is_my_favorite,
            "is_rate_by_me" => $rate_by_me,
            "reviews_count" => ProductReview::where('product_id',$this->id)->count(),
            "review_val" => (float) ProductReview::where('product_id',$this->id)
                ->selectRaw('SUM(review_val)/COUNT(user_id) AS avg_rating')
                ->first()->avg_rating,
            "count_view" => (int) $this->count_view,
            "images" => ProductImageResource::collection($this->images),
            "options" => OptionResource::collection($this->options),
            "quantity_options" => ProductOptionsResource::collection($this->product_options),
        ];
    }
}
