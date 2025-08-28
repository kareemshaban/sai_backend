<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Models\ChatRoom;
use Illuminate\Http\Resources\Json\JsonResource;

class FamouseRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $room = ChatRoom::find($this->id);

        return [
          "id" => $this->id,
          "room_reference_id" => $room->reference_id,
          "room_image" => $room->room_image,
          "falg" => $room->owner->country != null ? $room->owner->country->image : null,
          "room_name" => $room->room_name,
          "general_notification_content" => $room->general_notification_content,
          "tag" => $room->chat_tag != null ? new TagResource($room->chat_tag) : null,
          "members_count" => $room->chatroom_members->where('active',1)->count(),
          "lock_code" => $room->chat_room_lock != null ? $room->chat_room_lock->lock_numbers : null,
	  // ammar4web
          "background_theme" => $room->chatroom_setting->background != null ? $room->chatroom_setting->background->image : null,
        ];
    }
}