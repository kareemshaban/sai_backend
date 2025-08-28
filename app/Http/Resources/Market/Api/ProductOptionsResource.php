<?php

namespace App\Http\Resources\Market\Api;

use App\Http\Resources\UserResource;
use App\Models\Market;
use App\Models\Option;
use App\Models\OptionValue;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductOptionsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $product_options = json_encode($this->option_value_id);
        $data =  collect(json_decode($product_options,true));
        $result = [];

        foreach($data as $key=>$val){

            $result[$key]["option"] = $val;
            $result[$key]["value"] = $key;

        }


        return [
            "quantity_option_id" => (int) $this->id,
            "option_value_id" => $result,
            "qnt" => (int) $this->qnt,
            "buy_price" => (float) $this->buy_price,
            "min_order_qnt" => $this->min_order_qnt,
            "max_order_qnt" => $this->max_order_qnt,
        ];
    }
}
