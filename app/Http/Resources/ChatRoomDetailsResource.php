<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Models\ChatRoomMember;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

class ChatRoomDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $role = "guest";
        
        $gold_value = 0;
        
        if(auth()->check())
        {
            $is_block = 0;
            $auth_user = Auth::user();
            $members = $this->chatroom_members->pluck('user_id');
            $gold_value = $auth_user->gold_value;
            
            
            if($this->owner_id == $auth_user->id)
            {
               $role = "owner"; 
            }
            
            // if(count($members) > 0){
                
            if($members->contains($auth_user->id) || $auth_user->id != $this->owner_id)
            {
               $member = ChatRoomMember::where('user_id',$auth_user->id)->where('chat_room_id',$this->id)->first();
               if($member){
                   $role = $member->type;
               }
            }
            
            

        }
         
         
        return [
          "id" => $this->id,
          "room_reference_id" => $this->reference_id,
          "room_image" => $this->room_image,
          "falg" => $this->owner->country != null ? $this->owner->country->image : null,
          "room_name" => $this->room_name,
          "general_notification_content" => $this->general_notification_content,
          "tag" => $this->chat_tag != null ? new TagResource($this->chat_tag) : null,
          "role" => $role,
          "room_fees" => $this->membership_fee,
          "gold_value" => $gold_value,
        ];
    }
}