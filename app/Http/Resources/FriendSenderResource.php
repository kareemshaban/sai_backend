<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Auth;
class FriendSenderResource extends JsonResource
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
          if($this->reciever)
          $user_id = $this->reciever->id;
      }
        return [
          "id" => $this->id,
          "reference_id" => $this->reciever->reference_id,
          "name" => $this->reciever->name,
          "profile_img" => $this->reciever->profile_img,  
          "profile_level" => $this->reciever->profile_level_value(),
          "description" => $this->reciever->profile_description,
          "friend_id" => $this->reciever->id,
          "is_friend_accepted" => $this->is_accepted,
          'is_friend'=>$user->is_friend($user_id)==1? true:false,
          'is_follow'=>($user->is_follow($user_id)==1 )? true:false,
          'is_following'=>($user->is_following($user_id)==1 )? true:false,

        ];
    }
}