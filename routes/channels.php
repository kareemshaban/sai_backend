<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;
use App\Models\ChatRoomMember;
use App\Models\ChatRoom;
use App\Models\Message;
use App\Models\UserProduct;
use App\Http\Resources\UserPrivilegeResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\StatisticUserResource;
use App\Http\Resources\HighRoomResource;
use Carbon\Carbon;


/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });


Broadcast::channel('live-{room_id}', function ($user,$room_id) {
    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'room_id' => $room_id,
    ]);
});


// Broadcast::channel('chat-{usre_id}', function ($user) {
    
//     $auth_user = Auth::user();
    
//     $chat = Chat::where('from_id',$auth_user->id)->orWhere('to_id',$auth_user->id)->first();
    
//     return $chat->id == $chat_id;
// });


Broadcast::channel('chat-{from_id}-{to_id}', function ($user,$from_id,$to_id) {
    return ( $user->id == $from_id ) || ( $user->id == $to_id );
});

Broadcast::channel('channel.{chat_room_id}', function (User $user,int $chat_room_id) {
     
      $member = ChatRoomMember::where("chat_room_id",$chat_room_id)->where("user_id",$user->id)->first();
      
      $privilleges = [];
      $category_data = [];
      $badges = [];

      if($member->user->premium_category_user != null)
      {
          foreach($member->user->premium_category_user->premium_category->privileges as $p)
          {
              $name = $p->premium_privilege->getTranslation('name','en');

              $privilleges[$name] = new  UserPrivilegeResource($p);
          }

          $category_data = [
              "category_id" => $member->user->premium_category_user->premium_category->id,
              "category_name" => $member->user->premium_category_user->premium_category->name,
              "category_icon" => $member->user->premium_category_user->premium_category->badge,
              "data" => $privilleges
          ];

          if( $member->user->user_products != null )
          {
              $user_products = UserProduct::where('user_id',$member->user->id)->whereHas('product',function($q){
                 $q->where('market_category_id','6');
              })->get();

              if($user_products != null)
              {    
                if($user_products->count() > 0){

                    $arr = [];

                    array_push($arr,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');

                    $badges["urls"] = $arr;
                }
              }
          }
      }

      if($member){
         return [
                 "user_id" => $member->user_id,
                 "reference_id" => $member->user->reference_id,
                 "user_name" => $member->user->name,
                 "profile_img" => $member->user->profile_img,
                 "type" => $member->type,
                 "badges" => $badges,
                 "privileges" => $category_data,
                 
             ];
      }else{
          return [];
      }
    //   else{
    //       $auth_user = Auth::user();
          
    //       return [
    //           "user_id" => $auth_user->id,
    //           "reference_id" => $auth_user->reference_id,
    //          "user_name" => $auth_user->name,
    //          "profile_img" => $auth_user->profile_img
    //       ]; 
    //   }
    //   return $user->id == Auth::user()->id;
    
    // return true;

});

Broadcast::channel('room.admins.{room_id}', function (User $user,int $room_id) {
    
     $room = ChatRoom::find($room_id);
     $members =  $room->chatroom_admins->pluck('user_id');
     
     if($user->id == $room->owner->id)
     {
         return true;
     }
     
  
    return count($members) > 0 ? $members->contains($user->id) : false;

    // return true;
});


Broadcast::channel('test', function ($user) {
    return $user;
});


Broadcast::channel('room.user.{id}', function ($user, $id) {
    return ["id" => auth()->user()->id];
});


Broadcast::channel('user.{id}', function ($user, $id) {
    $auth_user = auth()->user();
    return [
        "id" => $auth_user->id, 
        "gold_value" => $auth_user->gold_value, 
        "user_level" =>  $auth_user->profile_level_value(),
        "message_count" => Message::where('statue','sent')->where('to_id','=',$auth_user->id)->count(),
    ];
});

Broadcast::channel('global.app',function() {
    return true;
});

Broadcast::channel('statistics.global', function () {

    $auth_user = auth()->user();

    $arr_1 = DB::table('user_recharge_golds')->where('user_recharge_golds.created_at', '>=', Carbon::now()->subDays(30))
                        ->select('user_id',DB::raw('max(gold_value) as total'))
                        ->groupBy('user_id')
                        ->orderBy('total','desc')
                        ->take(3)
                        ->get(); 

    $arr_2 = DB::table('user_gifts')->where('user_gifts.created_at', '>=', Carbon::now()->subDays(30))
                            ->join('gifts','user_gifts.gift_id','=','gifts.id')
                            ->select('user_gifts.from_id as user_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                            ->groupBy('user_gifts.from_id')
                            ->orderBy('total','desc')
                            ->take(3)
                            ->get(); 


    $arr_3 = DB::table('user_gifts')->where('user_gifts.created_at', '>=', Carbon::now()->subDays(30))
                ->join('gifts','user_gifts.gift_id','=','gifts.id')
                ->select('chat_room_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
                ->groupBy('chat_room_id')
                ->orderBy('total','desc')
                ->take(3)
                ->get();

    return [
        "top_billionares" => StatisticUserResource::collection($arr_1),
        "top_senders" => StatisticUserResource::collection($arr_2) ,
        "top_rooms" => HighRoomResource::collection($arr_3) ,
    ];

});


Broadcast::channel('system-channel', function ($user) {
    return true;
});
