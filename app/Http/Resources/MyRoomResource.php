<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MyRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          "id" => $this->id,
          "room_reference_id" => $this->reference_id,
          "room_image" => $this->room_image,
          "room_name" => $this->room_name,
          "general_notification_content" => $this->general_notification_content,
          "tag" => $this->chat_tag != null ? new TagResource($this->chat_tag) : null,
          "members_count" => $this->myRooms,
          "profile_level" => $this->owner->profile_level_value(),
	  // ammar4web
          "background_theme" => $this->chatroom_setting->background != null ? $this->chatroom_setting->background->image : null,
        ];
    }
}