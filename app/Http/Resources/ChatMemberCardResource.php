<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatMemberCardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          "id" => $this->chatroom->id,
          "room_reference_id" => $this->chatroom->reference_id,
          "room_image" => $this->chatroom->owner->profile_img,
          "falg" => $this->chatroom->owner->country != null ? $this->chatroom->owner->country->image : null,
          "room_name" => $this->chatroom->room_name,
          "general_notification_content" => $this->chatroom->general_notification_content,
          "tag" => $this->chatroom->chat_tag != null ? new TagResource($this->chatroom->chat_tag) : null,
          "members_count" => $this->chatroom->chatroom_members->where('active',1)->count(),
	  // ammar4web
          "background_theme" => $this->chatroom->chatroom_setting->background != null ? $this->chatroom->chatroom_setting->background->image : null,
        ];
    }
}