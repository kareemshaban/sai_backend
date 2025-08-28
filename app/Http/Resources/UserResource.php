<?php

namespace App\Http\Resources;
use App\Models\User;
use App\Models\UserProduct;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
        
        if($this->premium_category_user != null)
        {
            foreach($this->premium_category_user->premium_category->privileges as $p)
            {
                $name = $p->premium_privilege->getTranslation('name','en');

                $privilleges[$name] = new  UserPrivilegeResource($p);
            }

            $category_data = [
                "category_id" => $this->premium_category_user->premium_category->id,
                "category_name" => $this->premium_category_user->premium_category->name,
                "category_icon" => $this->premium_category_user->premium_category->badge,
                "data" => $privilleges
            ];
        }

        if( $this->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$this->id)->whereHas('product',function($q){
               $q->where('market_category_id','6');
            })->get();

            if($user_products != null)
            {    
                if($user_products->count() > 0){

                    // $arr = [];

                    array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');

                    // $badges["urls"] = $arr;
                }
            }
        }

        return [
          "id" => $this->id,
          "reference_id" => $this->reference_id,
          "name" => $this->name,
          "profile_img" => $this->profile_img,
          "description" => $this->profile_description,
          "profile_level" => User::where('id',$this->id)
                                 ->first()
                                 ->profile_level_value(),
          "privileges" => $category_data,   
          "badges" => $badges,   
          'profile'=>$this->profile_setting,
          'track'=>$this->track_setting,
          'comment'=>$this->comment_setting,
          'story'=>$this->story_setting,          
        ];
    }
}
