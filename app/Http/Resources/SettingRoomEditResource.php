<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Models\Tag;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingRoomEditResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
           "profile_image" => $this->room_image,
           "room_name" => $this->room_name,
           "notification_content" => $this->general_notification_content,
           "tag_id" => $this->tag_id,
           "tags" => TagResource::collection(Tag::where('is_active',1)->orderBy('created_at','desc')->get()),
           "membership_fee" => $this->membership_fee,
           "microphones_count" => $this->microphones_count,
            "request_mic" => $this->chatroom_setting->request_mic,
            "admin_lock_mic" => $this->chatroom_setting->admin_lock_mic,
            "admin_request_mic" => $this->chatroom_setting->admin_request_mic,
            "guest_join_room" => $this->chatroom_setting->guest_join_room,
           
        ];
    }
}