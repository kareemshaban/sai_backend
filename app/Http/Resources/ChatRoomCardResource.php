<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatRoomCardResource extends JsonResource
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
          "falg" => $this->owner->country != null ? $this->owner->country->image : null,
          "room_name" => $this->room_name,
          "general_notification_content" => $this->general_notification_content,
          "tag" => $this->chat_tag != null ? new TagResource($this->chat_tag) : null,
          "members_count" => $this->chatroom_members->where('active',1)->count(),
          "lock_code" => $this->chat_room_lock != null ? $this->chat_room_lock->lock_numbers : null,
	  // ammar4web
          "background_theme" => $this->chatroom_setting->background != null ? $this->chatroom_setting->background->image : null,
        ];
    }
}