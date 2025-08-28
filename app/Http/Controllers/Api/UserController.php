<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProfileShowResource;
use App\Http\Resources\ChatRoomCardResource;
use App\Models\User;
use App\Models\Setting;
use App\Models\Page;
use App\Models\BlockedUser;
use App\Models\FriendRequest;
use App\Models\CommonQuestion;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ProfileVisitorCollectionResource;
use App\Http\Resources\ProfileVisitorResource;
use App\Http\Resources\ChatMemberCardResource;
use App\Http\Resources\BlockUserResource;
use App\Http\Resources\UserGiftResource;
use App\Http\Resources\PageResource;
use App\Http\Resources\PaginationResource;
use App\Http\Resources\QuestionResource;
use App\Http\Resources\OnlineUserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\FollowerResource;
use App\Http\Resources\FollowingResource;
use Pusher\Pusher;

class UserController extends Controller
{
    //
    protected HelperController $helper;
    protected Pusher $pusher;

    public function __construct(HelperController $helper,Pusher $pusher)
    {
        $this->helper = $helper;
        $this->pusher = $pusher;
    }
    
    public function getUserJoinRoom($user_id)
    {
       $user = User::where("reference_id",$user_id)->first();
       
       if($user){
          return $this->helper->sendResponse(new UserResource($user),'user info');
       }
       
        return $this->helper->sendResponseWithSuccess(null,'user not found',false);
    }

    public function getUsersList(Request $request){

        $user_ids = $request->ids ?? [];
        $users = User::whereIn('id',$user_ids)->get();
        return $this->helper->sendResponse( UserResource::collection($users),'user info');
    }
    
    public function profileVisitors()
    {   
        $user  = Auth::user();
        $visitors = $user->user_views();
        return $this->helper->sendResponse(new ProfileVisitorCollectionResource(ProfileVisitorResource::collection($visitors)),'all visitors');
    }
    
    public function viewUserProfile($user_id)
    {
        $auth_user = Auth::user();
        
        $user = User::find($user_id);
        
        if($user)
        {
            //check if is friend or not;
             if($user->profile_setting=="all"||($user->profile_setting=="private"&&($user->is_friend($auth_user->id)==1))){
                if($user->id != $auth_user->id)
                $user->user_view_profile($auth_user->id);
                
                return $this->helper->sendResponse(new ProfileResource($user),'user profile info');
           
            }
             
            //
            else{
                $data  = [
                 "error_msg" => trans('api.The profile is locked'),
                ];

                 $user->user_view_profile($auth_user->id);
                
                return $this->helper->sendResponse(new ProfileShowResource($user),'user profile info');
           
            //    return $this->helper->sendResponseWithSuccess($data,trans('api.The profile is locked'),true); 
            }
            
        }
        else{
            $data  = [
             "error_msg" => trans('api.user_profile_notfound'),
            ];
           return $this->helper->sendResponseWithSuccess($data,"user not found",true); 
        }
        
    }
    
    public function blockUser($user_id)
    {
        $user = User::find($user_id);
        $auth_user = Auth::user();
        
        $old_blocked = BlockedUser::where('user_id',$auth_user->id)
                                    ->where('blocked_id',$user->id)
                                    ->first();
        if($old_blocked)
        {
            return $this->helper->sendResponseWithSuccess(null,trans('api.old_blocked_user'),false); 
        }
        else{
            $blocked_user = BlockedUser::create([
                'user_id' => $auth_user->id,
                'blocked_id' => $user->id,
            ]);

            //delete friends 
            FriendRequest::whereIn('sender_id',[$auth_user->id,$user->id])
                        ->whereIn('reciever_id',[$auth_user->id,$user->id])
                        ->delete();
            
             
                                
           return $this->helper->sendResponseWithSuccess(null,trans('api.blocked_user_success'),true); 
        }
    }
    
    public function unBlockeUser($user_id)
    {
        $user = User::find($user_id);
        $auth_user = Auth::user();
        
         $old_blocked = BlockedUser::where('user_id',$auth_user->id)
                                ->where('blocked_id',$user->id)
                                ->first();
         if($old_blocked)
         {
             $old_blocked->delete();
             return $this->helper->sendResponseWithSuccess(null,trans('api.unblocked_user_success'),true); 
         }
         else{
              return $this->helper->sendResponseWithSuccess(null,trans('api.not_found_user'),false); 
         }
    }
    
    public function blockUsersList()
    {
       $auth_user = Auth::user();
       return $this->helper->sendResponse(BlockUserResource::collection($auth_user->blocked_users()),'blocked user list');
    }
    
    public function myRooms()
    {
       $auth_user = Auth::user();
       
       $chat_member_rooms = $auth_user->chat_members()->unique('chat_room_id');
       $chat_guests_rooms = $auth_user->chat_guests()->unique('chat_room_id');
       
       $data = [
              "myroom" =>   $auth_user->chat_owner() != null ? new ChatRoomCardResource($auth_user->chat_owner()) : null,
              "memberrooms" =>  $chat_member_rooms->count() > 0 ? ChatMemberCardResource::collection($chat_member_rooms) : [],
              "guestrooms" => $chat_guests_rooms->count() > 0 ? ChatMemberCardResource::collection($chat_guests_rooms) : [],
        ]; 
       
       return $this->helper->sendResponse($data,'my rooms');
    }
    
    public function myGifts()
    {
         $auth_user = Auth::user();
         
        $user_gifts = DB::table('user_gifts')
                     ->where('to_id',$auth_user->id)
                     ->paginate(10);         
                 
      return  $this->helper->sendResponse(["data" => UserGiftResource::collection($user_gifts), "pagination" => new PaginationResource($user_gifts) ],'my gifts list');
    }
    
    public function myGiftsV1()
    {
         $auth_user = Auth::user();
         
        $user_gifts = DB::table('user_gifts')
                 ->select('gift_id','to_id', DB::raw('count(*) as total'))
                 ->where('to_id',$auth_user->id)
                 ->groupBy('gift_id','to_id')
                 ->paginate(10);
                 
      return  $this->helper->sendResponse(["data" => UserGiftResource::collection($user_gifts), "pagination" => new PaginationResource($user_gifts) ],'my gifts list'); 
                 
    }
    
     public function getPage($id){
        
         $page = Page::find($id);
         return $this->helper->sendResponse(new PageResource($page),'service providers');
     }
     
     public function getCommonQuestion()
     {
         $common_questions = CommonQuestion::all();
         return $this->helper->sendResponse(QuestionResource::collection($common_questions),'frequently ask question');
     }
     
     
    public function updateFcmToken(Request $request){
        
        $user = Auth::user();
        $fcm_token = $request->fcm_token;
        
        $user->update([
            'fcm_token' => $request->fcm_token,
        ]);

        return $this->helper->sendResponse([],'update fcm token successfully');
    }


    public function setLangLocale(Request $request)
    {
          $lang = $request->lang;
          $user = Auth::user();
          $user->app_lang = $lang;
          $user->save();

          return $this->helper->sendResponse(null,'change app lang locale');
    }

    public function getAppInfo(){
        $setting=Setting::find(6);
        $data = [
                'noise_cancelation' => true,
                'noise_cancelation_type' => 0,
                "android_version" => '1.0.0',
                "ios_version" => '1.0.1',
                'android_url' => '',
                'ios_url' => '',
                'activate_redeem_golds' => 1,
                'vip'=>$setting->value,
        ];

        return $this->helper->sendResponse($data,'app info');
    }

    //?update track user in room
    public function updateUserSettings(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'track_user' => 'required|in:all,private,none',
        ]);

        if($validator->fails()){
            return $this->helper->sendError($validator->errors(),'validation errors', $code = 200);
        }

        $user = Auth::user();
        $user->track_setting = $request->track_user;
        $user->save();

        $data = [
            "track_user" => $user->track_setting,
        ];

        return $this->helper->sendResponse($data,'update user setting');
    }

    //?get updated user settings
    public function getUserSettings()
    {
        $user = Auth::user();
        $data = [
            "track_user" => $user->track_setting,
        ];
        return $this->helper->sendResponse($data,'update user setting');
    }

    //?get users online list
    // public function getUsersOnlineList()
    // {
    //     $auth_user = Auth::user();

    //     $friends = FriendRequest::where('sender_id',$auth_user->id)->pluck('reciever_id');


    //     $users_all = User::select('id','track_setting','room_exist_id')
    //     ->where('track_setting','all')
    //     ->where('room_exist_id','<>',null)
    //     ->pluck('id')->toArray();


    //     $users_private = User::select('id','track_setting','room_exist_id')
    //     ->where('track_setting','private')
    //     ->where('room_exist_id','<>',null)
    //     ->whereIn('id',$friends)
    //     ->pluck('id')->toArray();

    //     $users_check =  array_merge($users_all,$users_private);

    //     $users = User::where('room_exist_id','<>',null)
    //     ->whereIn('id',$users_check)
    //     ->where('id','<>',$auth_user->id)
    //     ->paginate(20);

    //     return $this->helper->sendResponseWithSuccess(["data" => OnlineUserResource::collection($users),"pagination" => new PaginationResource($users)],'',true);
    // }

    //?get users online list
    public function getUsersOnlineList()
    {
        $auth_user = Auth::user();

        $results = $this->pusher->get('/channels/presence-statistics.global/users');
        $results = array_column($results->users,'id');

        $friends = FriendRequest::where('sender_id',$auth_user->id)
        ->pluck('reciever_id');
        $follow_back  = FriendRequest::where('reciever_id',$auth_user->id)
        ->whereIn('sender_id',$friends)->pluck('sender_id');


        $followers = FriendRequest::where('sender_id',$auth_user->id)
        ->pluck('reciever_id')->toArray();

        // $follow_back_2 = FriendRequest::where('sender_id',$auth_user->id)
        // ->pluck('reciever_id')->toArray();
        // $arr = array_merge($followers,$follow_back_2);

        //only who follow me
        $users_all = User::select('id','track_setting','room_exist_id')
        ->where('track_setting','all')
        ->where('room_exist_id','<>',null)
        ->whereIn('id',$followers)
        ->pluck('id')->toArray();


        $users_private = User::select('id','track_setting','room_exist_id')
        ->where('track_setting','private')
        ->where('room_exist_id','<>',null)
        ->whereIn('id',$follow_back)
        ->pluck('id')->toArray();

        $users_check =  array_merge($users_all,$users_private);

        $users = User::where('room_exist_id','<>',null)
        ->whereIn('id',$users_check)
        ->where('id','<>',$auth_user->id);

        $results_users_online = $users->whereIn('id',$results)
        ->paginate(20);

        return $this->helper->sendResponseWithSuccess(["data" => OnlineUserResource::collection($results_users_online),"pagination" => new PaginationResource($results_users_online )],'',true);
    }

    public function updateExistingRoomOnline(Request $request,$user_id)
    {
        $user = User::where('id', $user_id)->first();
        $room_id = $request->room_id;

        if ($user) {
            $user->room_exist_id = $room_id;
            $user->save();
        }else{
              return $this->helper->sendResponseWithSuccess(null, trans('api.user not found'), false);
        }
    }

        //?get followers and followings
        public function getFollowers($user_id)
        {
            $user = User::where('id', $user_id)->first();
            if ($user) {
                $followers = FriendRequest::where('reciever_id', $user->id)
                    ->paginate(20);
    
    
                return  $this->helper->sendResponse([
                    "data" =>
                    FollowerResource::collection($followers),
                    "pagination" => new PaginationResource($followers)
                ], 'followers list');
            } else {
                return $this->helper->sendResponseWithSuccess(null, trans('api.user not found'), false);
            }
        }
    
        public function getFollowings($user_id)
        {
            $user = User::where('id', $user_id)->first();
            if ($user) {
                $followers = FriendRequest::where('sender_id', $user->id)
                    ->paginate(20);
                return  $this->helper->sendResponse([
                    "data" =>
                    FollowingResource::collection($followers),
                    "pagination" => new PaginationResource($followers)
                ], 'followers list');
            } else {
                return $this->helper->sendResponseWithSuccess(null, trans('api.user not found'), false);
            }
        }



     
}
