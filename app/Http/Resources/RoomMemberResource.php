<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\UserProduct;

class RoomMemberResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

      $privilleges = null;
      $category_data = null;
      $badges = [];
      if($this->user->user_products != null )
      {
          $user_products = UserProduct::where('user_id',$this->user->id)->whereHas('product',function($q){
             $q->where('market_category_id','6');
          })->get();

          if($user_products != null)
          {    
              if($user_products->count() > 0){

                  array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');
              }
          }
      }

      if($this->user->premium_category_user != null)
      {
          foreach($this->user->premium_category_user->premium_category->privileges as $p)
          {
              $name = $p->premium_privilege->getTranslation('name','en');

              $privilleges[$name] = new  UserPrivilegeResource($p);
          }

          $category_data = [
              "category_id" => $this->user->premium_category_user->premium_category->id,
              "category_name" => $this->user->premium_category_user->premium_category->name,
              "category_icon" => $this->user->premium_category_user->premium_category->badge,
              "data" => $privilleges,
          ];
      }


        return [
          "id" => $this->user->id,
          "reference_id" => $this->user->reference_id,
          "name" => $this->user->name,
          "profile_img" => $this->user->profile_img,
          "type" => $this->type,
          "level" => $this->user->profile_level_value(),
          "privileges" => $category_data,
          "badges" => $badges,
        ];
    }
}