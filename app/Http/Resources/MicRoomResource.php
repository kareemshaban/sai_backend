<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\ChatRoomMember;

class MicRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

      $privilleges = null;
      $category_data = null;

      if($this->user->premium_category_user != null)
      {
          foreach($this->user->premium_category_user->premium_category->privileges as $p)
          {
              $name = $p->premium_privilege->getTranslation('name','en');

              $privilleges[$name] = new  UserPrivilegeResource($p);
          }

          $category_data = [
              "category_id" => $this->user->premium_category_user->premium_category->id,
              "category_name" => $this->user->premium_category_user->premium_category->name,
              "category_icon" => $this->user->premium_category_user->premium_category->badge,
              "data" => $privilleges
          ];
      }

        return [
          "user_id" => $this->user_id,
          "user_ref_id" => $this->user->reference_id,
          "name" => $this->user->name,
          "profile_img" => $this->user->profile_img,
          "mic_id" => $this->mic_id,
          "type" => ChatRoomMember::where('user_id',$this->user_id)->where('chat_room_id',$this->chat_room_id)->first()->type,
          "privileges" => $category_data,
        ];
    }
}