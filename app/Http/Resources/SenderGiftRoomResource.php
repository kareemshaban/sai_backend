<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\User;
use App\Models\UserProduct;
class SenderGiftRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $badges = [];
        $user=User::where('reference_id',$this->reference_id)->first();
        if($user->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$user->id)->whereHas('product',function($q){
               $q->where('market_category_id','6');
            })->get();
  
            if($user_products != null)
            {    
                if($user_products->count() > 0){
  
                    array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');
                }
            }
        }
        return [
            'from_id'      => $this->from_id,
            'user_name'    => $this->getTranslatedUserName(),
            'user_image'   => $this->user_image ? url($this->user_image) : null, // تأكد أن الصورة كاملة
            'reference_id'   => $this->reference_id ? ($this->reference_id) : null,
            'gold_value'   => $this->gold_value ? ($this->gold_value) : null,

            'total_price'  => $this->formatNumber($this->total_price),
            'gifts_count'  => (int) $this->gifts_count,
            "badges" => $badges,
        ];
    }



    private function formatNumber($number)
    {
        if ($number >= 1000000) {
            return number_format($number / 1000000, 1) . 'M';
        } elseif ($number >= 1000) {
            return number_format($number / 1000, 1) . 'k';
        } else {
            return (string) $number;
        }
    }

    private function getTranslatedUserName()
    {
        $nameJson = json_decode($this->name, true);

        if (is_array($nameJson)) {
            return $nameJson['en'] ?? 'No Name';
        }

        return 'No Name';
    }
}