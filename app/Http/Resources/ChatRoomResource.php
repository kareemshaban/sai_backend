<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use App\Models\ChatRoomMember;
use App\Models\UserProduct;
use App\Models\Setting;
use App\Models\UserGift;
use App\Models\FriendRequest;
use App\Models\MicStatue;
use Carbon\Carbon;
use App\Classes\Util;
use Illuminate\Support\Facades\DB;

// ammar4web
use ZEGO\ZegoServerAssistant;
use ZEGO\ZegoErrorCodes;
// end ammar4web

class ChatRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $is_block = 0;
        $gold_value = 0;
        $role = "guest";
        $is_fiered = false;
        $is_locked = false;
        $special_id = false;

        $privilleges = null;
        $category_data = null;
        $badges = [];
        $mic_list = $this->mic_list;
        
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
                   $is_block = $member->is_blocked;
               }
            }
            // }
            
            
            // $fiers  = $this->user_fiers->pluck('user_id');
            // if($fiers->contains($auth_user->id))
            // {
            //     $is_fiered = true;
            // }
            
            $fiered_user =  $this->user_fiers->where('user_id',$auth_user->id)->first();
            if($fiered_user)
            {
                if( $fiered_user->type == "temporary" )
                {
                    if(Carbon::now()->subHours(2)->toDateTimeString() >= $fiered_user->created_at->toDateTimeString())
                    {
                        $is_fiered = false;
                        $fiered_user->delete();
                    }else{
                       $is_fiered = true;
                    }
                }
                else{
                    $is_fiered = true;
                }
            }


            
           if($this->owner->premium_category_user != null)
           {
               foreach($this->owner->premium_category_user->premium_category->privileges as $p)
               {
                   $name = $p->premium_privilege->getTranslation('name','en');
   
                   $privilleges[$name] = new  UserPrivilegeResource($p);
               }

               $category_data = [
                   "category_id" => $this->owner->premium_category_user->premium_category->id,
                   "category_name" => $this->owner->premium_category_user->premium_category->name,
                   "category_icon" => $this->owner->premium_category_user->premium_category->badge,
                   "data" => $privilleges
               ];
           }

    

        if( $this->owner->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$this->owner->id)->whereHas('product',function($q){
               $q->where('market_category_id','6');
            })->get();

            if($user_products != null)
            {    
                if($user_products->count() > 0){

                    array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');

                }
            }
        }

        }


        $user_message = Setting::where('setting_key',"User Room Message")->first()->value;
        $arr = json_decode($user_message,true);
        $user_message_en = $arr['en'];
        $user_message_ar = $arr['ar'];

        $user_message = "";
        $hello_message = "";

        $hello_message = json_decode(Setting::where('setting_key',"Hello Message")->first()->value,true);
        $hello_message_en = $hello_message['en'];
        $hello_message_ar = $hello_message['ar'];

        if(auth()->check() )
        {
           if($request->header('Accept-Language') == "ar")
           {
            $user_message = Auth::user()->name.$user_message_ar;
            $hello_message = $hello_message_ar;
           }else{
            $user_message = Auth::user()->name.$user_message_en;
            $hello_message = $hello_message_en;
           }
        }else{
            $user_message = $user_message_ar;
        }

        $data = DB::table('user_gifts')
        ->where('chat_room_id',$this->id)
        ->where('user_gifts.created_at', '>=', Carbon::now()->subDays(7))
        ->join('gifts','user_gifts.gift_id','=','gifts.id')
        ->select(DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'));

        $total_gold = $data->first('total')->total == null ? 0 : $data->first('total')->total;
        
    
        // ammar4web
        $appId = env('ZEGO_APP_ID');
        $userId = auth()->user()->id;
        $secret = env('ZEOG_SECRET_KEY');
        $payload = json_encode(array([
            "room_id" =>$this->id
        ]));
        $token = ZegoServerAssistant::generateToken04($appId, $userId, $secret, 3600, $payload);

        $zegoToken = null;
        if ($token->code == ZegoErrorCodes::success) {
            $zegoToken = $token->token;
        }

        return [
            "id" => $this->id,
            "maxuser" => $this->maxusers,
            "reference_id" => $this->reference_id,
            "owner_id" => $this->owner_id,
            "total_gold" => Util::number_format_short(UserGift::join('gifts', 'user_gifts.gift_id', '=', 'gifts.id')
    ->where('user_gifts.chat_room_id', $this->id)
    ->selectRaw('SUM(gifts.gold_value * user_gifts.gift_count) as total')
    ->value('total')),
            "room_image" => $this->room_image,
            "room_name" => $this->room_name,
            "general_notification_content" => $this->general_notification_content,
            "hello_mesaage" => $hello_message,
            "user_message" => $user_message,
            "microphones_count" => $this->microphones_count,
            "is_blocked" => $is_block,
            "is_fierd" => $is_fiered,
            "settings" => new ChatRoomSettingResource($this->chatroom_setting),
            "membership_fee" => $this->membership_fee,
            "role" => $role,
            "gold_value" => $gold_value,
            "share_links" => [],
            "background_theme" => $this->chatroom_setting->background != null ? $this->chatroom_setting->background->image : null,
            "chat_box" => null,
            "mic_list" => $mic_list->count() > 0 ? MicRoomResource::collection($mic_list) : [],
            "mic_statues" => MicStatue::where('chat_room_id',$this->id)->where('is_lock',1)->pluck('mic_id'),
            'mute_list' => $this->mute_users->count() > 0 ? MuteUserResource::collection($this->mute_users) : [],
            "lock_code" => $this->chat_room_lock != null ? $this->chat_room_lock->lock_numbers : null,
            "privileges" => $category_data,
            "badges" => $badges, 
            // ammar4web
            "zego-token" => $zegoToken,
            // end ammar4web
        
        ];
    }
}