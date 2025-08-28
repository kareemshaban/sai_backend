<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\FriendRequest;

class FollowingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
      
        return [
            "id" => $this->reciever->id,
            "reference_id" => $this->reciever->reference_id,
            "name" => $this->reciever->name,
            "profile_img" => $this->reciever->profile_img,
            "is_follow" => auth()->user()->is_follow($this->reciever->id),
          "is_following" => auth()->user()->is_following($this->reciever->id),
          "is_friend" => auth()->user()->is_friend($this->reciever->id),

        ];
    }
}
