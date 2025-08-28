<?php

namespace App\Http\Controllers\Api;

use App\Events\LiveAgoraEvent;
use App\Events\AddToMemberEvent;
use App\Events\UpdateRoleEvent;
use App\Events\MessageEvent;
use App\Events\RequestMicEvent;
use App\Events\UpdateSettingRoomEvent;
use App\Events\InvitationMicRequest;
use App\Events\InvitationMemberRequest;
use App\Events\AcceptInvitationMic;
use App\Events\GiftSendEvent;
use App\Events\UpdateMicEvent;
use App\Events\GeneralSendEvent;
use App\Events\PresenceChannelEvent;
use App\Http\Controllers\Controller;
use App\Models\ChatRoom;
use App\Models\User;
use App\Models\Gift;
use App\Models\FriendRequest;
use App\Models\MicStatue;
use App\Models\UserGift;
use App\Models\RoomMic;
use App\Models\MuteUser;
use App\Models\Chat;
use App\Models\RoomFiredUser;
use App\Models\ProfileLevel;
use App\Models\ChatRoomMember;
use App\Models\Product;
use App\Models\Setting;
use App\Models\UserProduct;
use App\Models\ChatRoomSetting;
use App\Models\ShippingUnit;
use App\Http\Resources\UserResource;
use App\Http\Resources\ChatRoomResource;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\RoomMemberResource;
use App\Http\Resources\SettingRoomEditResource;
use App\Http\Resources\FierdUserResource;
use App\Http\Resources\ShippingUnitResource;
use App\Http\Resources\ChatRoomDetailsResource;
use App\Http\Resources\UserPrivilegeResource;
use App\Http\Resources\MicRoomResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Classes\Util;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatRoomController extends Controller
{
    //
    
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
        
        $authorizationHeader = request()->header('Authorization');
        
        if(isset($authorizationHeader)) {
            $this->middleware('auth:sanctum');
            $this->middleware('user.active');
        }
    }


    function random_number()
    {
        $number = mt_rand(10000000, 99999999);

        $exclude =  Product::where('market_category_id','5')->pluck('product_id');

        if($exclude->count() > 0){

            if($exclude->contains($number))
            {
                $this->random_number();
            } else {
                return $number;
            }
        }else{
            return $number;
        }
    }


    public function createChatRoom(Request $request)
    {
        
        $validator = Validator::make($request->all(),[
            'room_image' => 'mimes:png,jpg,jpeg,gif|max:8000000',
            'room_name' => 'required|min:1|max:24',
        ],[
            'room_image.mimes' => trans('api.room_image_mimes'),
            'room_image.mimes' => trans('api.room_image_size'),
            'room_name.required' => trans('api.room_name_required'),
            'room_name.min' => trans('api.room_name_min'),
            'room_name.max' => trans('api.room_name_max'),
        ]);
        
        if($validator->fails()){
            return $this->helper->sendError($validator->errors(),'validation errors', $code = 200);
        }
        
        $room_name = strip_tags($request->room_name);
        $auth_user = Auth::user();
        $setting_notification_content = "";
        $general_message = json_decode(Setting::where('setting_key',"General room notification")->first()->value,true);

        $general_message_en = $general_message['en'];
        $general_message_ar = $general_message['ar'];

       
        if($auth_user->app_lang == "ar")
        {
            $setting_notification_content = $general_message_ar;
        }else{
            $setting_notification_content = $general_message_en;
        }
       
        $general_notification_content = $request->general_notification_content ?? $setting_notification_content;
        $room_referenced_id =  $auth_user->reference_id; 
        
        $room_image = $auth_user->getRawOriginal('profile_img');
        
        if ($request->has('room_image')) {
            
            if(is_file($request->room_image)){
                $image = $request->file('room_image');
                $image_name = $request->room_image->hashName();

                $file_name = 'users/'.date("Y").'/'.date("m").'/'.$image_name; 
                $s3 = Storage::disk('s3');
                $s3->put($file_name, file_get_contents($image));
                $room_image = $file_name;
            }
            
            //    $auth_user->update([
            //       "profile_img" => $room_image,   
            //     ]);
            
        }
        
        $chat_room = ChatRoom::create([
            "room_name" => $room_name,
            "reference_id" => $room_referenced_id,
            "maxusers" => 5,
            "owner_id" => Auth::user()->id,
            "general_notification_content" => $general_notification_content,	
            "membership_fee" => 0,
            "microphones_count" => 8,
            "room_level_id" => 1,
            "room_image" => $room_image,
        ]);
        
        if($chat_room)
        {
          $chat_setting =  ChatRoomSetting::create([
              "chat_room_id" => $chat_room->id,
              "request_mic" => "all",
              "admin_lock_mic" => 1,
              "admin_request_mic" => 1,
              "guest_join_room" => 1,
            ]);
            
            //add owner
            $owner =   ChatRoomMember::create([
                 "user_id" => Auth::user()->id,
                 "chat_room_id" =>  $chat_room->id,
                 "type" => "owner",
            ]);
        }

        broadcast(new LiveAgoraEvent($chat_room))->toOthers();
        
        
        
        $notify_data = [
             "title_en" => trans('api.create_room_title'),
             "title_ar" => trans('api.create_room_title'),
             "message_en" => trans('api.create_room_message').$chat_room->room_name,
             "message_ar" => trans('api.create_room_message').$chat_room->room_name,
             "type" => "admin_room",
             "id" => $chat_room->id,
        ];

        $this->helper->sendAdminNotification($notify_data);
        
        return $this->helper->sendResponse([
           "room_id"  => $chat_room->id,
           "room_reference_id" => $chat_room->reference_id,
        ],'successfully create room');
        
    }
    
    public function getRoomDetails($chatroom_id)
    {
        $chat_room = ChatRoom::where('id',$chatroom_id)->first();
         if($chat_room)
        {
            // $setting = $chat_room->chatroom_setting;
            //SettingRoomEditResource
            
           return $this->helper->sendResponse(new ChatRoomDetailsResource($chat_room) ,'room info');
        }
        else{
             return $this->helper->sendResponseWithSuccess(null,'this info not found',false);  
        }
    }
    
    public function getRoomSettings($chatroom_id)
    {
        $chat_room = ChatRoom::where('id',$chatroom_id)->where('owner_id',Auth::user()->id)->first();
        
        if($chat_room)
        {
            // $setting = $chat_room->chatroom_setting;
            //SettingRoomEditResource
            
           return $this->helper->sendResponse(new SettingRoomEditResource($chat_room) ,'settings info');
        }
        else{
             return $this->helper->sendResponseWithSuccess(null,'this info not found',false);  
        }
    }
    
    public function updateSettingRoom(Request $request,$chatroom_id)
    {
        
        $validator = Validator::make($request->all(),[
            'profile_img' => 'mimes:png,jpg,jpeg|max:8000000',
            'room_name' => 'required',
            'general_notification' => 'required|min:10|max:100',
            'membership_fee' => 'required|min:0|max:500',
            'miccount' => 'numeric|required',
        ],[
            'name.required' => trans('validation.name.required'),
            'profile_img.mimes' =>  trans('validation.image.mimes'),
            'profile_img.max' =>  trans('validation.image.max'),
        ]);
        
        if($validator->fails()){
            return $this->helper->sendError($validator->errors(),'validation errors', $code = 200);
        }
        
       
        
        $user = Auth::user();
         $logo_path = env('LOGO_PATH');
        
        $chat_room = ChatRoom::find($chatroom_id);
        
        $reserved_mic_count = $chat_room->mic_list->count();
        
        $microphones_count = $chat_room->microphones_count;
        
        if($reserved_mic_count > $request->miccount)
        {
            return $this->helper->sendResponseWithSuccess(null,'cannot update miccount',false);  
        }
        
        if($chat_room){
            if($chat_room->owner_id == $user->id)
            {
                
                if ($request->has('profile_img')) {
                    
                    if(is_file($request->profile_img)){

                        $image = $request->file('profile_img');
                        $image_name = $request->profile_img->hashName();
                        $file_name = 'users/'.date("Y").'/'.date("m").'/'.$image_name; 
                        $s3 = Storage::disk('s3');
                        $s3->put($file_name, file_get_contents($image));
                        $logo_path = $file_name;

                    }else{
                        $logo_path = $user->profile_img;
                    }
                    
                    // $user->update([
                    //  'profile_img' => $logo_path,
                    // ]);
                    
                    $chat_room->update([
                        'room_image' => $logo_path,
                    ]);
                }
            
                  $chat_room->chatroom_setting->update([
                        'request_mic' => $request->request_mic ?? $chat_room->chatroom_setting->request_mic,
                        'admin_lock_mic' => $request->admin_lock_mic ?? $chat_room->chatroom_setting->admin_lock_mic,
                        'admin_request_mic' => $request->admin_request_mic ?? $chat_room->chatroom_setting->admin_request_mic,
                        'guest_join_room' => $request->guest_join_room ?? $chat_room->chatroom_setting->guest_join_room,
                  ]); 
                  
                   $chat_room->update([
                        "microphones_count" => $request->miccount ?? $chat_room->microphones_count,  
                        "membership_fee" =>  $request->membership_fee ?? 0,   
                        "room_name" => $request->room_name,
                        "tag_id" => $request->tag_id != null ? $request->tag_id : $chat_room->tag_id,
                        "general_notification_content" => $request->general_notification ?? $chat_room->general_notification_content,
                   ]);
                   
                   $chat_room = ChatRoom::find($chatroom_id);
                   $data =  new SettingRoomEditResource($chat_room);
                   
                   $data["event_name"] = "update.room.settings";
                   $data["chat_room_id"] = $chat_room->id;
                   
                   broadcast(new UpdateSettingRoomEvent($data))->toOthers();
                   
                  return $this->helper->sendResponseWithSuccess(new ChatRoomResource($chat_room),'successfully update your setting',true); 
            }
            else{
                
               return $this->helper->sendResponseWithSuccess(null,'cannot update room setting',false);  
            }
        }
    }
    
    public function joinChatRoom($chatroom_id)
    {
        $chatroom = ChatRoom::find($chatroom_id);
        $mic_list = $chatroom->mic_list;
        
        if(auth()->check()){
            
            $auth_user = Auth::user();
            $role = "guest";
            
            $members = $chatroom->chatroom_members->pluck('user_id');
            
            // if(count($members) > 0){
             if($auth_user->id == $chatroom->owner_id)
             {
                $role = "owner";
             }
                 
            if($members->contains($auth_user->id) || $auth_user->id != $chatroom->owner_id )
            {
               $member = ChatRoomMember::where('user_id',$auth_user->id)->where('chat_room_id',$chatroom->id)->first();
                
            
               if($member){
                   $role = $member->type;
                   $member->active=1;
                   $member->save();
               }
            }
            
                
            if(!$members->contains($auth_user->id)){
                
                if($auth_user->id != $chatroom->owner_id )
                {
                    $member=ChatRoomMember::create([
                        "user_id" => $auth_user->id,
                        "chat_room_id" => $chatroom->id,
                        "type" => "guest",
                    ]);
                }
            }

           
        

            $category_data = null;
            $privilleges = null;
            $badges = [];

            if($auth_user->premium_category_user != null)
            {
                foreach($auth_user->premium_category_user->premium_category->privileges as $p)
                {
                    $name = $p->premium_privilege->getTranslation('name','en');
    
                    $privilleges[$name] = new  UserPrivilegeResource($p);
                }

                $category_data = [
                    "category_id" => $auth_user->premium_category_user->premium_category->id,
                    "category_name" => $auth_user->premium_category_user->premium_category->name,
                    "category_icon" => $auth_user->premium_category_user->premium_category->badge,
                    "data" => $privilleges
                ];
            }

            if( $auth_user->user_products != null )
            {
                $user_products = UserProduct::where('user_id',$auth_user->id)->whereHas('product',function($q){
                $q->where('market_category_id','6');
                })->get();

                if($user_products != null)
                {    
                   
                    if($user_products->count() > 0){

                        array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');

                    }
                }
            }

            
            $data = [ 
              "user_id" =>   $auth_user->id,
              "user_name" => $auth_user->name,
              "profile_img" => $auth_user->profile_img,
              "reference_id" => $auth_user->reference_id,
              "type" => $role,
              "privileges" => $category_data,
              "badges" => $badges,
              "mic_list" => $mic_list->count() > 0 ? MicRoomResource::collection($mic_list) : [],
            ];

            //$chatroom->increment('online_users_count',1);

            //save user statue
            $auth_user->update([
                "room_exist_id" => $chatroom->id,
                "online_statue" => 1,
            ]); 

             broadcast(new GeneralSendEvent($data,'channel.'.$chatroom->id,"new.user.join","presence"))->toOthers();
        }
            
        return $this->helper->sendResponseWithSuccess(new ChatRoomResource($chatroom),trans('api.successfully_join_room'),true);
    }

    public function getRoomInfo($chatroom_id){

        $chatroom = ChatRoom::find($chatroom_id);
        return $this->helper->sendResponseWithSuccess($chatroom ? new ChatRoomResource($chatroom) : null,"Room info",true);
    }
    
    public function leaveChatRoom($chatroom_id)
    {
        $chatroom = ChatRoom::find($chatroom_id);
        $mic_list = $chatroom->mic_list;
        
        if(auth()->check()){
            
            $auth_user = Auth::user();
            $role = "guest";
            $members = $chatroom->chatroom_members->pluck('user_id');
            
            if(count($members) > 0){
                
                if($members->contains($auth_user->id))
                {
                   $member = ChatRoomMember::where('user_id',$auth_user->id)->first();
                   if($member){
                       $role = $member->type;
                   }
                   
                   //$member->delete();
                   $member->active=0;
                   $member->save();
                  // dd($member->active);
                }
            }

            $member = ChatRoomMember::where('user_id',$auth_user->id)->update(['active'=>0]);

            
            $has_mic = RoomMic::where('user_id',$auth_user->id)
                                ->where('chat_room_id',$chatroom->id)
                                ->get();
                                
            $mute = MuteUser::where('user_id',$auth_user->id)
                              ->where('chat_room_id',$chatroom->id)
                              ->first();
                              
            if(count($has_mic) > 0)
            {
                foreach($has_mic as $mic){
                    $mic->delete();
                }
            }
            
            // if($mute)
            // {
            //    $mute->delete();
            // }
            
            $data = [
               "user_id" =>   $auth_user->id,
               "chat_room_id" => $chatroom->id,
               "type" => $role,
               'event_name' => 'leave.room',
               "mic_list" => $mic_list->count() > 0 ? MicRoomResource::collection($mic_list) : [],
            ];

          
            //save user statue
            $auth_user->update([
                "room_exist_id" => null,
                "online_statue" => 0,
            ]); 
           
            
           event(new UpdateRoleEvent($data));

            // if($chatroom->online_users_count > 0){
            //     $chatroom->decrement('online_users_count',1);
            //  }
 
        }
            
        return $this->helper->sendResponseWithSuccess(new ChatRoomResource($chatroom),'successfully leave room',true);
    }


    public function updateOnlineStatue(Request $request,$chat_room_id)
    {
        $chat_room = ChatRoom::where('id',$chat_room_id)->first();
        
        if($chat_room) 
        {
            $chat_room->update([
                   'online_users_count' => $request->count,
            ]);
        }

        return $this->helper->sendResponseWithSuccess(null,'successfully update count',true);
    }
    
    public function leaveMic(Request $request,$chatroom_id)
    {
        $chatroom = ChatRoom::find($chatroom_id);
        $mic_id = $request->mic_id;
        
        if(auth()->check()){
            
            $auth_user = Auth::user();
            $role = "guest";
            $members = $chatroom->chatroom_members->pluck('user_id');
            
            if(count($members) > 0){
                if($members->contains($auth_user->id))
                {
                   $member = ChatRoomMember::where('user_id',$auth_user->id)->first();
                   if($member){
                       $role = $member->type;
                   }
                }
                
                
            }
            
            $has_mic = RoomMic::where('user_id',$auth_user->id)
                                ->where('chat_room_id',$chatroom->id)
                                ->where('mic_id',$mic_id)
                                ->first();
            if($has_mic)
            {
                $has_mic->delete();
            }
            
            $data = [
               "user_id" =>   $auth_user->id,
               "chat_room_id" => $chatroom->id,
               "type" => $role,
               'event_name' => 'leave.mic',
               
            ];
            
            event(new UpdateRoleEvent($data));
        }
            
        return $this->helper->sendResponseWithSuccess(new ChatRoomResource($chatroom),'successfully leave mic',true);
    }
    
    public function addUserToMember(Request $request)
    {
        $chat_room = $request->chat_room_id;
        $chatroom = ChatRoom::find($chat_room);
        
        $members = $chatroom->chatroom_members->pluck('user_id');
     
        $members = count($members) > 0 ? json_decode($members) : [];
        
        $user_id = $request->user_id;
             
        if(!in_array($user_id,$members))
        {
             
            $member = new ChatRoomMember();
            $member->user_id = $user_id;
            $member->chat_room_id = $chat_room;
            $member->type = "member";
            $member->save();
            //send event to channel 
            
            broadcast(new AddToMemberEvent($member));
            
            return $this->helper->sendResponseWithSuccess(null,'successfully add user to members',true);
        }
        else
        {
           return $this->helper->sendResponseWithSuccess(null,'user already in members list of this room',false); 
        }
        
    }
    
    //?send text message 
    public function sendEventMessage(Request $request,$chat_room_id)
    {
        $message = $request->message;
        $image = $request->image;
        $user = Auth::user();

        $member = ChatRoomMember::where('user_id',$user->id)
        ->where('chat_room_id',$chat_room_id)
        ->first();

        $privilleges = null;
        $category_data = null;
        $badges = [];
        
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

        if( $user->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$user->id)->whereHas('product',function($q){
            $q->where('market_category_id','6');
            })->get();

            if($user_products != null)
            {    
               
                if($user_products->count() > 0){

                    array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');
                }
            }
        }

        $image_path = null;

        if ($request->hasFile('image')) {

            $image_message = $request->file('image');
            $image_message_name = $image_message->getClientOriginalName();
            $file_name = 'chats/'.date("Y").'/'.date("m").'/'.$image_message_name;
            $s3 = Storage::disk('s3');
            $s3->put($file_name, file_get_contents($image_message));
            $image_path = $s3->url($file_name);
        }

        // if ($request->has('image')) {

        //     $ext = $request->extension ?? 'png';

        //     $base64String = base64_decode($request->image);

        //     $imageName = 'chats/'.date("Y").'/'.date("m").'/'.Str::random(30) . '.'.$ext;

        //     $p = Storage::disk('s3')->put('' . $imageName, $base64String);

        //     $image_path = Storage::disk('s3')->url($imageName);
        // }

        $data = [
           'chat_room_id' => $chat_room_id,
           'user_id' => $user->id,
           'role' => $member ? $member->type : 'guest',
           'refrence_id' => $user->reference_id,
           'user_name' => $user->name,
           'profile_img' => $user->profile_img,
           'message' => $message,
           "privileges" => $category_data,
           "badges" => $badges,
           'image' => $image_path,
           
        ];
        
        broadcast(new MessageEvent($data));
        
        return $this->helper->sendResponseWithSuccess($data,'successfully send message',true);  
    }
    
    public function sendGift(Request $request,$chat_room_id)
    {


        $gift_id = $request->gift_id;
        $data = [];
        $gift_count = $request->has('gift_count') ? $request->gift_count : 1 ;
        
        $gift = Gift::find($gift_id);
        
        $send_type = $request->type;
        $to_user = $request->user;
        
        $from_user = Auth::user();
       
        
        $gift_gold_total = 0;
        $gold_val = 0;
        
        $chat_room = ChatRoom::find($chat_room_id);

        $member = ChatRoomMember::where('user_id',$from_user->id)
        ->where('chat_room_id',$chat_room->id)
        ->first();


        $privilleges = null;
        $category_data = null;
        $badges = [];
        
        if($from_user->premium_category_user != null)
        {
            foreach($from_user->premium_category_user->premium_category->privileges as $p)
            {
                $name = $p->premium_privilege->getTranslation('name','en');

                $privilleges[$name] = new  UserPrivilegeResource($p);
            }

            $category_data = [
                "category_id" => $from_user->premium_category_user->premium_category->id,
                "category_name" => $from_user->premium_category_user->premium_category->name,
                "category_icon" => $from_user->premium_category_user->premium_category->badge,
                "data" => $privilleges
            ];
        }

        if($from_user->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$from_user->id)->whereHas('product',function($q){
            $q->where('market_category_id','6');
            })->get();

            if($user_products != null)
            {    
                if($user_products->count() > 0){

                    array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');
                }
            }
        }
        
       //broadcast(new PresenceChannelEvent(["gold_value" => $from_user->gold_value],'channel.'.$chat_room_id,"update.goldvalue"))->toOthers();

        
        // dd( $from_user->gold_value , $gift->gold_value*$gift_count );
        
        if( $from_user->gold_value <  $gift->gold_value*$gift_count )
        {
             return $this->helper->sendResponseWithSuccess(null,'cannot send this gifts',true);  
        }
        else{
            
            //only one user
            if( $request->has('user') && $send_type == 0 ){
                
                $old_gift = UserGift::where('from_id',$from_user->id)
                                    ->where('to_id',$request->user)
                                    ->where('gift_id',$gift->id)
                                    ->first();
                if($old_gift)
                {
                    $old_gift->increment('gift_count',$gift_count);
                }
                else{
                    
                    $giftCreated =  UserGift::create([
                        "from_id" => $from_user->id,
                        "to_id" => $request->user,
                        "gift_id" => $gift->id,
                        "gift_count" => $gift_count,
                        "chat_room_id" => $chat_room->id,
                    ]);
                }
                
                
                $user = User::find($request->user);
                
                 $gift_gold_total = $gift->gold_value*$gift_count;
                 $chat_room->increment('total_gold',$gift_gold_total);
                     
                $data = [
                   'chat_room_id' => $chat_room_id,
                   'room_reference_id' => $chat_room->reference_id,
                   'from_user' => [ 
                      "id" => $from_user->id,
                      'role' => $member ? $member->type : 'guest',
                      "name" => $from_user->name,
                      "profile_img" => $from_user->profile_img
                    ],
                   'to_user' => array([
                        "id" => $user->id,
                        "name" => $user->name,
                        "profile_img" => $user->profile_img,
                    ]),
                   'gift_id' => $gift->id,
                   'gift_count' => $gift_count,
                   'gift_img' =>  $gift->gift_img,
                   'gift_video' =>  $gift->gift_video,
                   'gift_gold' => $gift->gold_value,
                   'type' => 0,
                   'room_total_gold' => Util::number_format_short($chat_room->total_gold),
                   "privilleges" =>  $category_data,
                   "badges" => $badges,
                ];
                
                    
              
                    
                    
                     $user_gold_val = $user->gold_value;
                        
                     $user_gold_val +=  round($gift->gold_value*0.32)*$gift_count;
                    
                    $user->gold_value = $user_gold_val;
                    $user->save();
                    //send event to users array GiftSendEvent
                    broadcast(new GiftSendEvent($data));
                    
                    
                    broadcast(new PresenceChannelEvent(["gold_value" => $user->gold_value],'user.'.$user->id,"update.goldvalue"));
             
                
                
                
                 $total_val = $from_user->gold_value - ($gift_gold_total);
             
                 $gold_val = $total_val < 0 ? 0 : $total_val;
                 
               

            }
            
            //all on mic
            if( $send_type == 1)
            {
         
                 $users_on_mic = $request->users_on_mic;
                 
                 
                //  $users_on_mic = RoomMic::with('user')->where('user_id','<>',$from_user->id)->where('chat_room_id',$chat_room_id)->get();
                 $users_count = count($users_on_mic);
                 
                $to_users = [];
                 
                 
                 foreach($users_on_mic as $user){
                     
                         $user = User::find($user);
                     
                         $old_gift = UserGift::where('from_id',$from_user->id)
                                    ->where('to_id',$user->id)
                                    ->where('gift_id',$gift->id)
                                    ->first();
                                    
                        if($old_gift){
                            
                            $old_gift->increment('gift_count',$gift_count);
                        } 
                        else{
                             UserGift::create([
                                "from_id" => $from_user->id,
                                "to_id" => $user->id,
                                "gift_id" => $gift->id,
                                "gift_count" => $gift_count,
                                "chat_room_id" => $chat_room->id,
                             ]); 
                        
                        }
                     
                       
                        $to_users[] = [
                             "id" =>  $user->id,
                             "name" => $user->name,
                             "profile_img" => $user->profile_img,
                        ];
                        
                       $user_gold_val = $user->gold_value;
                        
                        $user_gold_val +=  round($gift->gold_value*0.32)*$gift_count;
                        
                        
                        $user->gold_value = $user_gold_val;
                        $user->save();
                        
                        // $user->user->update([
                        //   "gold_value" => $user_gold_val    
                        // ]);
                        
                       broadcast(new PresenceChannelEvent(["gold_value" => $user->gold_value],'user.'.$user->id,"update.goldvalue"));

                 }
                 
                 $gift_gold_total = ($gift->gold_value*$gift_count)*$users_count;
                 $chat_room->increment('total_gold',$gift_gold_total);
                 
                 
                $data = [
                   'chat_room_id' => $chat_room_id,
                   'room_reference_id' => $chat_room->reference_id,
                   'from_user' => [ 
                      "id" => $from_user->id,
                      'role' => $member ? $member->type : 'guest',
                      "name" => $from_user->name,
                      "profile_img" => $from_user->profile_img
                    ],
                   'to_user' => $to_users,
                   'gift_id' => $gift->id,
                   'gift_count' => $gift_count,
                   'gift_img' =>  $gift->gift_img,
                   'gift_video' =>  $gift->gift_video,
                   'gift_gold' => $gift->gold_value,
                   'type' => 1,
                   'room_total_gold' => Util::number_format_short($chat_room->total_gold),
                   "privilleges" =>  $category_data,
                   "badges" => $badges,
                ];
                
                //send event to users array GiftSendEvent
                broadcast(new GiftSendEvent($data));
                
              
                    
                 
                                 
                
                $total_val = $from_user->gold_value - ($gift_gold_total);
             
                $gold_val = $total_val < 0 ? 0 : $total_val;
                
                
                 
            }
            
            //all in room
            if( $send_type == 2 )
            {
                
                $to_users = [];
                
                 $chat_room = ChatRoom::find($chat_room_id);
                        
                        
                //ChatRoomMember::where('chat_room_id',$chat_room_id)
                 //->where('user_id','<>',$from_user->id)
                 //->get();        
                 
                 $users_in_room = $request->users_in_room;
                
        
                 $users_count = count($users_in_room);
                
                 
                 foreach($users_in_room as $user){
                     
                        $user = User::find($user);
                        
                        if($user){
                     
                            $old_gift = UserGift::where('from_id',$from_user->id)
                                        ->where('to_id',$user->id)
                                        ->where('gift_id',$gift->id)
                                        ->first();
                                        
                                        
                                        
                            if($old_gift){
                                
                                $old_gift->increment('gift_count',$gift_count);
                            } 
                            else{
                         
                                UserGift::create([
                                    "from_id" => $from_user->id,
                                    "to_id" => $user->id,
                                    "gift_id" => $gift->id,
                                    "gift_count" => $gift_count,
                                    "chat_room_id" => $chat_room->id,
                                ]); 
                            }
                            
                            array_push($to_users,[
                                 "id" =>  $user->id,
                                 "name" => $user->name,
                                 "profile_img" => $user->profile_img,
                            ]); 
                            
                            $user_gold_val = $user->gold_value;
                            
                            $user_gold_val +=  round($gift->gold_value*0.32)*$gift_count;
                            
                            
                            $user->gold_value = $user_gold_val;
                            $user->save();
                            
                            // $user->update([
                            //   "gold_value" => $user_gold_val    
                            // ]);
                            
                         broadcast(new PresenceChannelEvent(["gold_value" => $user->gold_value],'user.'.$user->id,"update.goldvalue"));

                        
                        }
                 }
                 
                 $gift_gold_total = ($gift->gold_value*$gift_count)*$users_count;
                 $chat_room->increment('total_gold',$gift_gold_total);
                 
                $data = [
                   'chat_room_id' => $chat_room_id,
                   'room_reference_id' => $chat_room->reference_id,
                   'from_user' => [ 
                      "id" => $from_user->id,
                      'role' => $member ? $member->type : 'guest',
                      "name" => $from_user->name,
                      "profile_img" => $from_user->profile_img
                    ],
                   'to_user' => $to_users,
                   'gift_id' => $gift->id,
                   'gift_count' => $gift_count,
                   'gift_img' =>  $gift->gift_img,
                   'gift_video' =>  $gift->gift_video,
                   'gift_gold' => $gift->gold_value,
                   'type' => 2,
                   'room_total_gold' => Util::number_format_short($chat_room->total_gold),
                   "privilleges" =>  $category_data,
                   "badges" => $badges,
                ];
                
                //send event to users array GiftSendEvent
                broadcast(new GiftSendEvent($data));
                
               
                
                 
                                 
                
                $total_val = $from_user->gold_value - ($gift_gold_total);
             
                $gold_val = $total_val < 0 ? 0 : $total_val;
                
                
            }
            
            if( $gift->gold_value >= 5000 )
            {
                broadcast(new GeneralSendEvent($data,'global.app','sent.gift','private'))->toOthers();
            }

            
            $from_user->gold_value = $gold_val;
            $from_user->save();

            broadcast(new PresenceChannelEvent(["gold_value" => $from_user->gold_value],'user.'.$from_user->id,"update.goldvalue"));
            
            $profile_level = ProfileLevel::where('user_id',$from_user->id)->first();
            $profile_level->increment('point_count',$gift_gold_total);
            
            return $this->helper->sendResponseWithSuccess(null,'successfully send gifts',true);  
        }
        
    }
    
    public function requestMic($chat_room_id)
    {
           $user = Auth::user(); 
           
          $data = [
               'room_id' => $chat_room_id,
               'user_id' => $user->id,
               'refrence_id' => $user->reference_id,
               'user_name' => $user->name,
               'profile_img' => $user->profile_img,
          ];
          
           broadcast(new RequestMicEvent($data));
        
        return $this->helper->sendResponseWithSuccess($data,'successfully send request mic',true);  
    }
    
    public function lockMic(Request $request,$chat_room_id)
    {
        $chat = ChatRoom::find($chat_room_id);
        
        if($chat){
            
              $user = Auth::user(); 
              $room_admin = $chat->chatroom_admins->pluck('user_id');
              
              if($room_admin->contains($user->id) || $chat->owner_id == $user->id){
                         //update mic statue    
                      $mic_statue = MicStatue::where('chat_room_id',$chat->id)
                                             ->where('mic_id',$request->mic_id)
                                             ->first();
                    
                      if($mic_statue)
                      {
                          $mic_statue->update([
                              "is_lock" => 1,
                          ]);
                      }
                      else{
                          $mic_statue = MicStatue::create([
                                "chat_room_id" => $chat->id,
                                "mic_id" => $request->mic_id,
                                "is_lock" => 1
                           ]);
                      }
                                             
                      
                      $data = [
                           'chat_room_id' => $chat_room_id,
                           'mic_id' => $request->has('mic_id') ? $request->mic_id : null, 
                           'status' => 1,
                           'event_name' => 'lock.mic'
                      ];
                      
                      
                      
                      //send lock event
                      broadcast(new UpdateMicEvent($data))->toOthers();
                      
                     return $this->helper->sendResponseWithSuccess(null,'send event lock mic successfully',true); 
                   
              }
              else{
                  return $this->helper->sendResponseWithSuccess(null,'you cannot lock this mic',false);   
              }
          
        }
        else{
             return $this->helper->sendResponseWithSuccess(null,'this room not found',false);  
        }
    }
    
    public function unLockMic(Request $request,$chat_room_id)
    {
        $chat = ChatRoom::find($chat_room_id);
        
        if($chat){
            
              $user = Auth::user(); 
              $room_admin = $chat->chatroom_admins->pluck('user_id');
              
              if($room_admin->contains($user->id) || $chat->owner_id == $user->id ){
                  
                      //update mic statue to 0
                      $mic_statue = MicStatue::where('chat_room_id',$chat->id)
                                             ->where('mic_id',$request->mic_id)
                                             ->first();
                      if($mic_statue)
                      {
                          
                              //remove mic statue from db
                              $mic_statue->delete();
                                  
                                         
                              $data = [
                                   'chat_room_id' => $chat_room_id,
                                   'mic_id' => $request->has('mic_id') ? $request->mic_id : null, 
                                   'status' => 0,
                                   'event_name' => 'unlock.mic'
                              ];
                              
                              //send lock event
                              broadcast(new UpdateMicEvent($data))->toOthers();
                              
                             return $this->helper->sendResponseWithSuccess(null,'send event unlock mic successfully',true); 
                      }
                      else{
                           return $this->helper->sendResponseWithSuccess(null,'this mic not locked',false);  
                      }
                   
              }
              else{
                  return $this->helper->sendResponseWithSuccess(null,'you cannot unlock this mic',false);   
              }
          
        }
        else{
             return $this->helper->sendResponseWithSuccess(null,'this room not found',false);  
        }
    }
    
    public function sendInvitationMic(Request $request,$chat_room_id)
    {
        
        $user_id = $request->user_id;
        $user = User::find($user_id);
        
          $data = [
               'chat_room_id' => $chat_room_id,
               'user_id' => $user->id,
               'reference_id' => $user->reference_id,
               'user_name' => $user->name,
               'profile_img' => $user->profile_img,
          ];
          
         broadcast(new InvitationMicRequest($data));
        
         return $this->helper->sendResponseWithSuccess($data,'successfully send Invitation request mic',true);  
    }


    public function sendInvitationMember(Request $request,$chat_room_id)
    {
        $user_id = $request->user_id;

        $user = User::find($user_id);
        $sender_user = Auth::user();
        
          $data = [
               'chat_room_id' => $chat_room_id,
               'user_id' => $user->id,
               'reference_id' => $user->reference_id,
               'user_name' => $user->name,
               'profile_img' => $user->profile_img,
               'sender' => $sender_user,
          ];
          
         broadcast(new InvitationMemberRequest($data));
        
         return $this->helper->sendResponseWithSuccess($data,'successfully send Invitation member',true);  
    }
    
    // public function acceptInvitationMic(Request $request,$chat_room_id)
    // {
    //     $user_id = $request->user_id;
   
        
    //     $user = User::find($user_id);

    //     $privilleges = [];
    //     $category_data = [];
    //     $badges = [];

    //     if($user->premium_category_user != null)
    //     {
    //         foreach($user->premium_category_user->premium_category->privileges as $p)
    //         {
    //             $name = $p->premium_privilege->getTranslation('name','en');

    //             $privilleges[$name] = new  UserPrivilegeResource($p);
    //         }

    //         $category_data = [
    //             "category_id" => $user->premium_category_user->premium_category->id,
    //             "category_name" => $user->premium_category_user->premium_category->name,
    //             "category_icon" => $user->premium_category_user->premium_category->badge,
    //             "data" => $privilleges
    //         ];
    //     }

    //     if( $user->user_products != null )
    //     {
    //         $user_products = UserProduct::where('user_id',$user->id)->whereHas('product',function($q){
    //         $q->where('market_category_id','6');
    //         })->get();

    //         if($user_products != null)
    //         {    
               
    //             if($user_products->count() > 0){

    //                 $arr = [];

    //                 array_push($arr,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');

    //                 $badges["urls"] = $arr;
    //             }
    //         }
    //     }

       

    //       $data = [
    //            'chat_room_id' => $chat_room_id,
    //            'user_id' => $user->id,
    //            'refrence_id' => $user->reference_id,
    //            'user_name' => $user->name,
    //            'type' => ChatRoomMember::where('user_id',$user->id)->where('chat_room_id',$chat_room_id)->first()->type,
    //            'profile_img' => $user->profile_img,
    //            'mic_id' => $request->has('mic_id') ? $request->mic_id : null, 
    //            'event_name' => 'accept.request.mic',
    //            "privileges" => $category_data,
    //            "badges" => $badges,
    //       ];
          
    //       //create row in mic room
    //       if($request->has('mic_id'))
    //       {
    //           $old_mic = RoomMic::where('user_id',$user->id)
    //                           ->where('chat_room_id',$chat_room_id)
    //                           ->first();
    //           if(!$old_mic){                
    //           $mic = RoomMic::create([
    //                  "user_id" => $user->id,
    //                  "chat_room_id" => $chat_room_id,
    //                  "mic_id" => $request->mic_id,
    //            ]);
    //           }
    //           else{
    //              $old_mic->update([
    //                  'mic_id' => $request->mic_id   
    //              ]); 
    //           }
    //       }
          
          
    //      broadcast(new AcceptInvitationMic($data));
        
    //      return $this->helper->sendResponseWithSuccess($data,'successfully accept Invitation request mic',true);  
    // }

    public function acceptInvitationMic(Request $request,$chat_room_id)
    {
        $user_id = $request->user_id;


        $user = User::find($user_id);

        $privilleges = null;
        $category_data = null;
        $badges = [];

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

        if( $user->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$user->id)->whereHas('product',function($q){
            $q->where('market_category_id','6');
            })->get();

            if($user_products != null)
            {

                if($user_products->count() > 0){

                    array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');
                }
            }
        }



        $data = [
            'chat_room_id' => $chat_room_id,
            'user_id' => $user->id,
            'refrence_id' => $user->reference_id,
            'user_name' => $user->name,
            'type' => ChatRoomMember::where('user_id',$user->id)->where('chat_room_id',$chat_room_id)->first()->type,
            'profile_img' => $user->profile_img,
            'mic_id' => $request->has('mic_id') ? $request->mic_id : null,
            'event_name' => 'accept.request.mic',
            "privileges" => $category_data,
            "badges" => $badges,
        ];

          //create row in mic room
          if($request->has('mic_id'))
          {
              $old_mic = RoomMic::where('user_id',$user->id)
                              ->where('chat_room_id',$chat_room_id)
                              ->first();
              if(!$old_mic){
              $mic = RoomMic::create([
                     "user_id" => $user->id,
                     "chat_room_id" => $chat_room_id,
                     "mic_id" => $request->mic_id,
               ]);
              }
              else{
                 $old_mic->update([
                     'mic_id' => $request->mic_id
                 ]);
              }
          }


         event(new AcceptInvitationMic($data));

         return $this->helper->sendResponseWithSuccess($data,'successfully accept Invitation request mic',true);
    }
    
    public function rejectInvitationMic(Request $request,$chat_room_id)
    {
        $user_id = $request->user_id;
        $user = User::find($user_id);
        
          $data = [
               'chat_room_id' => $chat_room_id,
               'user_id' => $user->id,
               'refrence_id' => $user->reference_id,
               'user_name' => $user->name,
               'profile_img' => $user->profile_img,
               'mic_id' => null,
               'event_name' => 'reject.request.mic',
               "privileges" => [],
               
          ];
          
         broadcast(new AcceptInvitationMic($data));
        
         return $this->helper->sendResponseWithSuccess($data,'reject Invitation request mic',true);  
    }
    
    public function updateRole(Request $request)
    {
        $chat_room = $request->chat_room_id;
        $user_id = $request->user_id;
        $role = $request->role;
        
        $member = ChatRoomMember::where('user_id',$user_id)
                                ->where('chat_room_id',$chat_room)
                                ->first();
        if($role == "member")
        {
            if($member)
            {
                $member->update([
                  "type" => "member",
                ]);
                
                
            }
            else{
                //guest to member
               $member  =  ChatRoomMember::create([
                        "chat_room_id" => $chat_room,
                        "user_id" => $user_id,
                        "type" => "member",
                   ]);
                   
            }
            $data = [
               "user_id" =>   $member->user_id,
               'refrence_id' => $member->user->reference_id,
               "chat_room_id" => $member->chat_room_id,
               "type" => "member",
               'event_name' => 'update.role'
            ];
            
            event(new UpdateRoleEvent($data));
            
             return $this->helper->sendResponseWithSuccess(null,'successfully add user to members',true);  
        }
        else if($role == "admin")
        {
            if($member)
            {
                $member->update([
                  "type" => "admin",
                ]);
                
            $data = [
               "user_id" =>   $member->user_id,
               'refrence_id' => $member->user->reference_id,
               "chat_room_id" => $member->chat_room_id,
               "type" => "admin",
               'event_name' => 'update.role'
            ];
            
            event(new UpdateRoleEvent($data));
                
                return $this->helper->sendResponseWithSuccess(null,'successfully add user to members as admin',true); 
            }
            else
            {
                return $this->helper->sendResponseWithSuccess(null,'faild add user to members as admin',false); 
            }
        }
        else{
            //role = "guest"
            if($member){
                
                $data = [
                   "user_id" =>   $member->user_id,
                   'refrence_id' => $member->user->reference_id,
                   "chat_room_id" => $member->chat_room_id,
                   "type" => "guest",
                   'event_name' => 'update.role'
                ];
                
                event(new UpdateRoleEvent($data));
                
                $member->update([
                   'type' => 'guest'    
                ]);
                
                 return $this->helper->sendResponseWithSuccess(null,'successfully set user as guest',true); 
            }
            else{
                 return $this->helper->sendResponseWithSuccess(null,'faild set user as guest',false); 
            }
        }
       
    }

    public function cancelMembership(Request $request)
    {
        $chat_room = $request->chat_room_id;
        $user_id = $request->user_id;
        $role = "guest";

        $member = ChatRoomMember::where('user_id',$user_id)
        ->where('chat_room_id',$chat_room)
        ->first();

        if($member)
        {
            $member->update([
                "type" => "guest",
              ]);

              $data = [
                "user_id" =>   $member->user_id,
                'refrence_id' => $member->user->reference_id,
                "chat_room_id" => $member->chat_room_id,
                "type" => "guest",
                'event_name' => 'update.role'
             ];
             
             event(new UpdateRoleEvent($data));
        }

        return $this->helper->sendResponseWithSuccess(null,trans('api.cancel_membership'),true);  

    }
    
    public function userProfileChat($chat_id,$user_id)
    {
        $chat_room = ChatRoom::find($chat_id);
        $user = User::find($user_id);
        $members = $chat_room->chatroom_members->pluck('user_id');
        
        if( $chat_room && $user && ( $members->contains($user->id) || $user->id == $chat_room->owner_id ) ){
            
           $role = "guest";
           $auth_user = Auth::user();
            
            if(count($members) > 0){
                
                if($members->contains($user->id))
                {
                   $member = ChatRoomMember::where('user_id',$user->id)->where('chat_room_id',$chat_id)->first();
                   if($member){
                       $role = $member->type;
                   }
                }
            }
        
           $old_friend = FriendRequest::where('is_accepted','1')
                                     ->whereIn('sender_id',[$auth_user->id,$user->id])
                                     ->WhereIn('reciever_id',[$auth_user->id,$user->id])
                                     ->first();
            
            $old_friend_request =  FriendRequest::where('is_accepted','0')
                                     ->whereIn('sender_id',[$auth_user->id])
                                     ->WhereIn('reciever_id',[$user->id])
                                     ->first();    


            $is_follow = FriendRequest::where('sender_id',$auth_user->id)
                        ->where('reciever_id',$user->id)
                        ->first() ? true : false;

             $send_friend_request =  FriendRequest::where('is_accepted','0')
             ->whereIn('sender_id',[$user->id])
             ->WhereIn('reciever_id',[$auth_user->id])
             ->first();                       
                                     
                                     
           $is_friend  =   $old_friend ? true : false;  
           
           $has_friend_request = $old_friend_request ? true : false;

           $privilleges = null;
           $category_data = null;
           $badges = [];
           $user_products = null;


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

           if($user->user_products != null )
           {
               $user_products = UserProduct::where('user_id',$user->id)->whereHas('product',function($q){
                  $q->where('market_category_id','6');
               })->get();

               if($user_products != null)
               {

                    if($user_products->count() > 0){

                        array_push($badges,'https://arablivebucket.s3.eu-north-1.amazonaws.com/id+badge.png');

                    }
                
               }
           }

           $chat = Chat::where('from_id',Auth::user()->id)->where('to_id',$user->id)->first();
           

           $data = DB::table('user_gifts')->where('from_id',$user->id)
           ->join('gifts','user_gifts.gift_id','=','gifts.id')
           ->select('from_id',DB::raw('sum(gifts.gold_value * user_gifts.gift_count) as total'))
           ->groupBy('from_id','chat_room_id')
           ->first();


        $data = [
          'user_id' => $user->id,
          'reference_id' => $user->reference_id,
          'user_name' => $user->name,
          'profile_img' => $user->profile_img,
          "conversation_id" => $chat ? $chat->id : null, 
          'role' => $role,
          'level' => $user->profile_level_value(),
          'is_friend' => $is_friend,
          'has_friend_request' => $has_friend_request,
          'friend_request_id' => $send_friend_request ? $send_friend_request->id : null,
          'send_friend_request' => $send_friend_request ? true : false,
          "privileges" => $category_data,
          "badges" => $badges,
          "support_received_val" => Util::number_format_short($user->gold_value),
          "support_sent_val" => $data ?  Util::number_format_short($data->total) : '0',
          "is_follow" => $auth_user->is_follow_boolean($user->id),
          "is_following" => $auth_user->is_following_boolean($user->id),
          "is_friend" => $auth_user->is_friend_boolean($user->id),
        ];
        
          return $this->helper->sendResponseWithSuccess($data,'user profile info',true); 
        }
        
        return $this->helper->sendResponseWithSuccess(null,'no profile info',false); 
    }
    
    public function membersList($chat_room_id)
    {
       $chat = ChatRoom::find($chat_room_id);
       $owner = ChatRoomMember::with('user')->where('chat_room_id',$chat->id)->where('type','=','owner');
       $admins = ChatRoomMember::with('user')->where('chat_room_id',$chat->id)->where('type','=','admin');
       $members = ChatRoomMember::with('user')->where('chat_room_id',$chat->id)->where('type','=','member');

       $r1 = $owner->union($admins);
       $r2 = $r1->union($members);

       $results =  $r2->paginate(20)->withQueryString();
       
       return $this->helper->sendResponseWithSuccess(["data" => RoomMemberResource::collection($results),"pagination" => new PaginationResource($results)],'',true);
    }
    
    public function removeMic(Request $request,$chat_room_id)
    {
        $chat = ChatRoom::find($chat_room_id);
        $user_id = $request->user_id;
        $user = User::find($user_id);
        $mic_id = $request->mic_id;
        
        if($chat)
        {
                 $data = [
                   'chat_room_id' => $chat->id,
                   'user_id' => $user->id,
                   'refrence_id' => $user->reference_id,
                   'user_name' => $user->name,
                   'profile_img' => $user->profile_img,
                   'mic_id' => $request->has('mic_id') ? $request->mic_id : null, 
                   'event_name' => 'remove.mic',
                   "privileges" => [],
                 
                ];
          
               $old_mic = RoomMic::where('user_id',$user_id)
                              ->where('chat_room_id',$chat_room_id)
                              ->where('mic_id',$mic_id)
                              ->first();
                              
               $old_mic->delete();        
           
              broadcast(new AcceptInvitationMic($data));  
              
              return $this->helper->sendResponseWithSuccess(null,'remove mic successfully',false); 
        }
        else{
                return $this->helper->sendResponseWithSuccess(null,'this chat not found',false); 
        }
    }
    
    public function fierUser(Request $request,$chat_room_id)
    {
        $chat = ChatRoom::find($chat_room_id);
        
        if($chat)
        {
            $auth_user = Auth::user();
            $admins = $chat->chatroom_admins()->pluck('user_id');
            
            if($admins->contains($auth_user->id) || $chat->owner_id == $auth_user->id)
            {
                //do fire user and send event 
                $user_id = $request->user_id;
                
                $user = User::find($user_id);
                
                $type = $request->type;
                
                $fier_user = RoomFiredUser::create([
                  "user_id" => $user_id,
                  "chat_room_id" => $chat->id,
                  "type" => $type
                ]);
                
                //send event
                $data = [
                   "user_id" =>  $user_id,
                   "refrence_id" => $user->reference_id,
                   "user_name" => $user->name,
                   "profile_img" => $user->profile_img
                ];
                
                broadcast(new GeneralSendEvent($data,'channel.'.$chat->id,"fier.user","presence"))->toOthers();
                
                return $this->helper->sendResponseWithSuccess(null,'successfully fierd user',true); 
            }
            
             return $this->helper->sendResponseWithSuccess(null,'cannot fierd this user',false); 
        }
        else{
             return $this->helper->sendResponseWithSuccess(null,'this room not found',false); 
        }
    }

    public function cancelFieredUser(Request $request,$chat_room_id)
    {
        $chat = ChatRoom::find($chat_room_id);

        if($chat)
        {
            $auth_user = Auth::user();
            $admins = $chat->chatroom_admins()->pluck('user_id');

            if($admins->contains($auth_user->id) || $chat->owner_id == $auth_user->id)
            {
                $user_id = $request->user_id;
                $user = User::find($user_id);

                $fier_user = RoomFiredUser::where('user_id',$user_id)
                            ->where('chat_room_id',$chat_room_id)
                            ->first();

                if($fier_user)
                {

                    $fier_user->delete();

                    //send event
                    $data = [
                        "user_id" =>  $user_id,
                        "refrence_id" => $user->reference_id,
                        "user_name" => $user->name,
                        "profile_img" => $user->profile_img
                    ];
                    
                    broadcast(new GeneralSendEvent($data,'channel.'.$chat->id,"cancel.fier.user","presence"))->toOthers();
                    
                }

                return $this->helper->sendResponseWithSuccess(null,'cancel fierd successfully',true);
            }
            else{
                return $this->helper->sendResponseWithSuccess(null,'cannot fierd this user',false);
            }

        }else{
            return $this->helper->sendResponseWithSuccess(null,'this room not found',false);
        }
    }

    
    public function fierUsersList($chat_id)
    {
         $chat = ChatRoom::find($chat_id);
         
        if($chat)
        {
            $fier_users =  $chat->user_fiers;
            return $this->helper->sendResponseWithSuccess(FierdUserResource::collection($fier_users),'fierd user list',true); 
        }
        else{
           return $this->helper->sendResponseWithSuccess(null,'this room not found',false); 
        }
    }
    
    public function muteUser(Request $request,$chat_id)
    {
        $chat = ChatRoom::find($chat_id);
        $auth_user = Auth::user(); 
        
        if($chat)
        {
            $admins = $chat->chatroom_admins()->pluck('user_id');
            
            if($admins->contains($auth_user->id) || $chat->owner_id == $auth_user->id)
            {
                //send event to mute this user in room
                $user = User::find($request->user_id);
                 
                $data = [
                   "user_id" =>  $request->user_id,
                   "refrence_id" => $user->reference_id,
                   "user_name" => $user->name,
                   "profile_img" => $user->profile_img,
                   "mute" => 1,
                ];
                
                 $user_mute = MuteUser::where('user_id',$request->user_id)
                                     ->where('chat_room_id',$chat->id)
                                     ->first();
               if(!$user_mute){                   
                
                    $user_mute = MuteUser::create([
                         "user_id" =>  $request->user_id,
                         "chat_room_id" => $chat->id,
                    ]);


                    $old_mic = RoomMic::where('user_id',$request->user_id)
                              ->where('chat_room_id',$chat->id)
                              ->first();
                    
                    if($old_mic){          
                              
                        $old_mic->delete();  

                    }
               }
                
                broadcast(new GeneralSendEvent($data,'channel.'.$chat->id,"mute.user","presence"))->toOthers();
                
                return $this->helper->sendResponseWithSuccess(null,'successfully mute user',true); 
            }
        }
        else{
           return $this->helper->sendResponseWithSuccess(null,'this room not found',false); 
        }
    }
    
    public function unMuteUser(Request $request,$chat_id)
    {
        $chat = ChatRoom::find($chat_id);
        $auth_user = Auth::user(); 
        
        if($chat)
        {
            $admins = $chat->chatroom_admins()->pluck('user_id');
            
            if($admins->contains($auth_user->id) || $chat->owner_id == $auth_user->id)
            {
                //send event to mute this user in room
                $user = User::find($request->user_id);
                 
                $data = [
                   "user_id" =>  $request->user_id,
                   "refrence_id" => $user->reference_id,
                   "user_name" => $user->name,
                   "profile_img" => $user->profile_img,
                   "mute" => 0,
                ];
                
                $user_mute = MuteUser::where('user_id',$request->user_id)
                                     ->where('chat_room_id',$chat->id)
                                     ->first();
                                     
                if($user_mute)
                {
                   $user_mute->delete(); 
                }
                
                broadcast(new GeneralSendEvent($data,'channel.'.$chat->id,"unmute.user","presence"))->toOthers();
                
                return $this->helper->sendResponseWithSuccess(null,'successfully unmute user',true); 
            }
        }
        else{
           return $this->helper->sendResponseWithSuccess(null,'this room not found',false); 
        }
    }
    
    public function outMicUser(Request $request,$chat_id)
    {
        $chat = ChatRoom::find($chat_id);
        $auth_user = Auth::user(); 
        
        if($chat)
        {
            $admins = $chat->chatroom_admins()->pluck('user_id');
            
            if( $admins->contains($auth_user->id) || $chat->owner_id == $auth_user->id )
            {
                $mic_room = RoomMic::where('user_id',$request->user_id)
                                    ->where('chat_room_id',$chat->id)
                                    ->where('mic_id',$request->mic_id)
                                    ->first();
                $mic_room->delete();
                
                $user = User::find($request->user_id);
                
                //send event
                 $data = [
                   "user_id" =>  $user->id,
                   "refrence_id" => $user->reference_id,
                   "user_name" => $user->name,
                   "profile_img" => $user->profile_img,
                   "mic_id" => $request->mic_id,
                ];
                
                broadcast(new GeneralSendEvent($data,'channel.'.$chat->id,"out.mic.user","presence"))->toOthers();
                
            }
            
        }
        else{
               return $this->helper->sendResponseWithSuccess(null,'this room not found',false); 
        }
    }
    
    public function shippingUnitsList()
    {
        $units = ShippingUnit::where('is_active',1)->orderBy('gold_value')->get();
        $setting = Setting::where('setting_key','Unit page banner')->first();
        $banner_data = $setting ? json_decode($setting->value,true) : null;

        return $this->helper->sendResponseWithSuccess([
            "data" => ShippingUnitResource::collection($units),
            "user_gold" => auth()->user()->gold_value,
            "banner" => $banner_data['active'] == 1 ? [
                "image" => env('AWS_PATH').$banner_data['banner_img'],
                "url" => $banner_data['url']
            ] : null,
        ],'shipping units List',true);

    }
    
    public function memberShipFees($chat_id)
    {
        $chat = ChatRoom::find($chat_id);
        $auth_user = Auth::user(); 
        
        if($chat)
        {
            $users = $chat->chatroom_members()->pluck('user_id');
            
            if($users->contains($auth_user->id))
            {
            
                if( $chat->membership_fee < $auth_user->gold_value )
                {
                    // update gold val
                    //  dd("checkkkk");
                    $auth_user->decrement('gold_value',$chat->membership_fee);
                    
                    // add to members list
                    
                    //guest to member
                    
                     $member =  ChatRoomMember::where('chat_room_id',$chat_id)->where('user_id',$auth_user->id)->first();
                    
                     $member->type = "member";
                     $member->save();
                       
              
                    $data = [
                      "user_id" =>   $member->user_id,
                      'refrence_id' => $member->user->reference_id,
                      "chat_room_id" => $member->chat_room_id,
                      "type" => "member",
                      'event_name' => 'fee.update.role'
                    ];
                    
                    event(new UpdateRoleEvent($data));
                    
                    return $this->helper->sendResponseWithSuccess(null,trans('api.successfully_fees'),true);
                    
                }
                else
                {
                    return $this->helper->sendResponseWithSuccess(null,'cannot spend membership fees',false); 
                }
            
            }
            else{
                  return $this->helper->sendResponseWithSuccess(null,'this user notfound',false); 
            }
        }
        else{
            return $this->helper->sendResponseWithSuccess(null,'this room not found',false); 
        }
    }
    
    public function checkFierd(Request $request)
    {
        $user_id = $request->user_id;
        $chatroom_id = $request->room_id;
        $is_fiered = false;
        
        $chat_room = ChatRoom::find($chatroom_id);
        
        $fiered_user  = $chat_room->user_fiers->where('user_id',$user_id)->first();
        
        if( $fiered_user->type == "temporary" )
        {
            if(Carbon::now()->subHours(2)->toDateTimeString() >= $fiered_user->created_at->toDateTimeString())
            {
                $is_fiered = false;
                $fiered_user->delete();
            }
        }
        
      
        
    }

    //?delete messages events from admin
    public function deleteMessagesEvent($chat_room_id)
    {

        $chat = ChatRoom::find($chat_room_id);

        if($chat){

                $user = Auth::user();
                $room_admin = $chat->chatroom_admins->pluck('user_id');

                if($room_admin->contains($user->id) || $chat->owner_id == $user->id){

                //?send event with delete message

                $data = [
                    "message" => "delete messages in room"
                ];

                broadcast(new GeneralSendEvent($data,'channel.'.$chat->id,"delete.messages","presence"))->toOthers();

                return $this->helper->sendResponseWithSuccess(null,'delete messages in room',true);
                }else{

                return $this->helper->sendResponseWithSuccess(null,'you do not have permission.',false);
                }


        }else{
            return $this->helper->sendResponseWithSuccess(null,'this room not found',false);
        }

    }
    
}
