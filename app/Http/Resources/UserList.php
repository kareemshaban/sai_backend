<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\FriendRequest;
use Auth;
class UserList extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
$is_follower=false;
$is_following=false;
$user=null;
$is_friend=false;

      $user=Auth::user();
      if($user){      
         $is_follower =  $user->is_follow($this->id)==1?true:false;

       $is_following =  $user->is_following($this->id)==1?true:false;
    
   $is_friend= $user->is_friend($this->id)==1?true:false;}

        return [
          "id" => $this->id,
        'reference_id'=>$this->reference_id,

          "name" => $this->name,
          "profile_img" => $this->profile_img,
          'is_friend'=>$user?$is_friend:false,
         'is_follow' => $is_follower,
         'is_following' => $is_following,
        ];
    }
}