<?php

namespace App\Http\Resources\Market\Api;

use App\Models\Market\FavoriteProduct;
use App\Models\Market\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $buy_price = $this->buy_price != null ? $this->buy_price : 0;
        $sale_price = $this->sale_price != null ? $this->sale_price : 0;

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
            "category" => CategoryCardResource::make($this->category),
            "buy_price" => (float) $buy_price,
            "offer_price" => (float) $sale_price,
            "is_my_favorite" => $is_my_favorite,
            "is_rate_by_me" => $rate_by_me,
            "image" => isset($this->images[0]) ? $this->images[0]->image_path : null,
            "review_val" => (float) ProductReview::where('product_id',$this->id)
                        ->selectRaw('SUM(review_val)/COUNT(user_id) AS avg_rating')
                        ->first()->avg_rating,
            "reviews_count" => (int) ProductReview::where('product_id',$this->id)->count(),      

            "has_options" => $this->select_options !=null ?  $this->select_options->count() : 0,
        ];
    }
}
