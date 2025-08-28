<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatRoomSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "request_mic" => $this->request_mic,
            "admin_lock_mic" => $this->admin_lock_mic,
            "admin_request_mic" => $this->admin_request_mic,
            "guest_join_room" => $this->guest_join_room,
           
        ];
    }
}