<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $auth_user = auth()->user();
        $user_product = $auth_user->user_products->where('product_id',$this->id)->first();
        $category_id  = $this->market_category->id;
        $expiration_date = null;
        
        if($user_product)
        {
           $expiration_date = $category_id == '3' ? Carbon::now()->addDays($this->duration) : Carbon::now()->addMonths($this->duration);
        }
        
        return [
          "id" => $this->id,
          "name" => $this->name != null ? $this->name : null,
          "gold_price" => $this->gold_price,
          "duration" => $this->duration != null ? $this->duration : null,
          "expiration_date" => $expiration_date,
          "image" => $this->image != null ? $this->image : null,
          "category" => $this->market_category->getTranslation('name','en'),
          "product_id" => $this->product_id != null ? $this->product_id : null,
          "is_buy" => $user_product ? true : false,
          "is_selected" => ($user_product && $user_product->is_selected == 1) ? true : false,
        ];
    }
}