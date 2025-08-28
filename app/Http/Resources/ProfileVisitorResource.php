<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use App\Models\FriendRequest;
use Auth;

class ProfileVisitorResource extends JsonResource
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
      $is_friend = false;
       $is_follow=false;
       $is_following=false;

  if(auth()->check())
        {
           $auth_user = Auth::user();

           $is_follow =$auth_user->is_follow($this->user->id)==1? true:false;
          $is_friend =$auth_user->is_friend($this->user->id)==1? true:false;
          $is_following =$auth_user->is_following($this->user->id)==1? true:false;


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
              "data" => $privilleges
          ];
      }

    

        return [
          "id" => $this->user->id,
          "reference_id" => $this->user->reference_id,
          "name" => $this->user->name,
          "profile_img" => $this->user->profile_img,
          "description" => $this->user->profile_description,
          "profile_level" => $this->user->profile_level_value(),
          "created_at" => $this->user->created_at->format('h:i m/y'),
          "gender" => $this->user->gender,
          "country" => new CountryResource($this->user->country),
          "privileges" => $category_data,
          "is_follow" => $is_follow,
          "is_following" => $is_following,
          "is_friend" => $is_friend,
        ];
    }
}