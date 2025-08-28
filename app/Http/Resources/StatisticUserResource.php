<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\UserProduct;


class StatisticUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = User::find($this->user_id);

        $privilleges = null;
        $category_data = null;

        if($user->premium_category_user != null)
        {
            foreach($user->premium_category_user->premium_category->privileges as $p)
            {
                $name = $p->premium_privilege->getTranslation('name','en');

                $privilleges[$name] = new  UserPrivilegeResource($p);
            }

            $category_data = [
                "category_id" => $user->premium_category_user->premium_category->id,
                "category_name" => $user->premium_category_user->premium_category->name,
                "category_icon" => $user->premium_category_user->premium_category->badge,
                "data" => $privilleges
            ];
        }

        $badges = [];
         if( $user->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$user->id)->whereHas('product',function($q){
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
            "name" => $user->name,
            "user_id" => $user->id,
            "reference_id" => $user->reference_id,
            "profile_img" => $user->profile_img,
            "gender" => $user->app_lang == "ar" ?  trans('api.'.$user->gender,[],'ar') : trans('api.'.$user->gender,[],'en'),
            "age" => $user->age(),
            "profile_level" => $user->profile_level_value(),
            "totla" =>(string) $this->total,
            "privileges" => $category_data,
            "badges"=>$badges,
        ];
    }
}