<?php

namespace App\Http\Resources;
use App\Models\ChatRoom;
use Illuminate\Http\Resources\Json\JsonResource;

class OnlineUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $room = ChatRoom::where('id',$this->room_exist_id)->first();

        return [
            "id" => $this->id,
            "name" => $this->name,
            "profile_img" => $this->profile_img,
            "online_room" => [
               "id" => $this->room_exist_id,
               "room_reference_id" => $room->reference_id,
               "lock_code" => $room->chat_room_lock != null ? $room->chat_room_lock->lock_numbers : null,
            ],
        ];
    }
}
