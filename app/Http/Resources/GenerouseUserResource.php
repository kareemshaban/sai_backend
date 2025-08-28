<?php

namespace App\Http\Resources;
use App\Models\User;
use App\Models\ChatRoomMember;
use App\Classes\Util;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GenerouseUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = User::find($this->from_id);
        $privilleges = null;
        $category_data = null;

        if($user->premium_category_user != null)
        {
            foreach($user->premium_category_user->premium_category->privileges as $p)
            {
                $name = $p->premium_privilege->getTranslation('name','en');

                $privilleges[$name] = new  UserPrivilegeResource($p);
            }

            $category_data = [
                "category_id" => $user->premium_category_user->premium_category->id,
                "category_name" => $user->premium_category_user->premium_category->name,
                "category_icon" => $user->premium_category_user->premium_category->badge,
                "data" => $privilleges
            ];
        }

        
        return [
          "gold_val" => Util::number_format_short($this->total),
          "user_id" =>$this->from_id,
          "user_name" => $user->name,
          "profile_img" => $user->profile_img,
          "type" => ChatRoomMember::where('chat_room_id',$this->chat_room_id)->where('user_id',$this->from_id)->first()->type,
          "privileges" => $category_data,
        ];
    }
}