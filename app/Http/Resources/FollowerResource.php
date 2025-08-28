<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\FriendRequest;

class FollowerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
      
      $is_following = FriendRequest::where('sender_id',auth()->user()->id)
      ->where('reciever_id',$this->sender->id)
      ->first() ? true : false;

        return [
          "id" => $this->sender->id,
          "reference_id" => $this->sender->reference_id,
          "name" => $this->sender->name,
          "profile_img" => $this->sender->profile_img,
          "is_follow" => auth()->user()->is_follow($this->sender->id),
          "is_following" => auth()->user()->is_following($this->sender->id),
          "is_friend" => auth()->user()->is_friend($this->sender->id),

        ];
    }
}
