<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Models\ChatRoom;
use Illuminate\Http\Resources\Json\JsonResource;

class HighRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $room = ChatRoom::find($this->chat_room_id);

        return [
            "name" => $room->room_name,
            "reference_id" => $room->owner->reference_id,
            "profile_img" => $room->room_image,
            "gender" => $room->owner->app_lang == "ar" ?  trans('api.'.$room->owner->gender,[],'ar') : trans('api.'.$room->owner->gender,[],'en'),
            "age" => $room->owner->age(),
            "profile_level" => $room->owner->profile_level_value(),
            "totla" => $this->total,
            "chat_room_id" => $this->chat_room_id,
            "lock_code" => $room->chat_room_lock != null ? $room->chat_room_lock->lock_numbers : null,
            "online_users_count" => $room->online_users_count,
          "background_theme" => $room->chatroom_setting->background != null ? $room->chatroom_setting->background->image : null,

        ];
    }
}