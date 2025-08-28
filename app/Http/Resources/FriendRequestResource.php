<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Auth;
class FriendRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
      $user_id=0;
      if (Auth::user()){
          $user = Auth::user();
          if($this->sender)
          $user_id = $this->sender->id;
      }
        return [
          "id" => $this->id,
          "reference_id" => $this->sender->reference_id,
          "name" => $this->sender->name,
          "profile_img" => $this->sender->profile_img,  
          "profile_level" => $this->sender->profile_level_value(),
          "description" => $this->sender->profile_description,
          "friend_id" => $this->sender->id,
          "is_friend_accepted" => $this->is_accepted,
          'is_friend'=>$user->is_friend($user_id)==1? true:false,
          'is_follow'=>($user->is_follow($user_id)==1)? true:false,
          'is_following'=>($user->is_following($user_id)==1)? true:false,
        ];
    }
}