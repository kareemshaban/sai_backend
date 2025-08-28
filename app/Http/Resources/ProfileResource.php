<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Classes\Zodiac;
use App\Classes\Util;
use App\Models\Post;
use App\Models\Reel;
use App\Models\UserProduct;
use App\Models\Chat;
use App\Models\BlockedUser;
use App\Models\FriendRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $zodiac = new Zodiac();
        $is_friend = false;
        $is_block = false;
        $has_friend_request = false;
        $chat_id = null;
        $privilleges = null;
        $category_data = null;
        $badges = [];
        
        if(auth()->check())
        {
           $auth_user = Auth::user();
           

           $is_follow = FriendRequest::where('sender_id',$auth_user->id)
                    ->where('reciever_id',$this->id)
                    ->first() ? true : false;
           
           $old_friend = FriendRequest::where('is_accepted','1')
                                     ->whereIn('sender_id',[$auth_user->id,$this->id])
                                     ->first();
            
            $old_friend_request =  FriendRequest::where('is_accepted','0')
                                     ->whereIn('sender_id',[$auth_user->id])
                                     ->WhereIn('reciever_id',[$this->id])
                                     ->first();                           
                                     
           $is_friend  =  $old_friend ? true : false;  
           
           $has_friend_request = $old_friend_request ? true : false;
           
           
           $chat_id = Chat::whereIn('from_id',[$auth_user->id,$this->id])
                           ->whereIn('to_id',[$auth_user->id,$this->id])
                           ->first();
                           
           $chat_id = $chat_id != null ? $chat_id->id : null;



           $block_list = BlockedUser::where('user_id',$auth_user->id)
                                    ->where('blocked_id',$this->id)
                                    ->first();
        
           $is_block = $block_list ? true : false;




           if($this->premium_category_user != null)
           {
               foreach($this->premium_category_user->premium_category->privileges as $p)
               {
                   $name = $p->premium_privilege->getTranslation('name','en');
   
                   $privilleges[$name] = new  UserPrivilegeResource($p);
               }

               $category_data = [
                   "category_id" => $this->premium_category_user->premium_category->id,
                   "category_name" =>$this->premium_category_user->premium_category->name,
                   "category_icon" => $this->premium_category_user->premium_category->badge,
                   "data" => $privilleges
               ];
           }

        if( $this->user_products != null )
        {
            $user_products = UserProduct::where('user_id',$this->id)->whereHas('product',function($q){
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

        $posts =  Post::where('user_id','=',$this->id);
     
        return [
            
              "id" => $this->id,
              "reference_id" => $this->reference_id,
              "gold_value" => $this->gold_value,
              "name" => $this->name,
              "profile_img" => $this->profile_img,
              "profile_cover" => $this->profile_cover,
              "gender" => $this->app_lang == "ar" ?  trans('api.'.$this->gender,[],'ar') : trans('api.'.$this->gender,[],'en'),
              "country" => new CountryResource($this->country),
              "age" => $this->age(),
              "profile_level" => $this->profile_level_value(),
              "profile_description" =>$this->profile_description,
              "app_lang" => $this->app_lang,
              "joined_days" => Carbon::now()->diffInDays($this->created_at),
              "zodiac" => $this->birth_date != null ? $zodiac->get($this->birth_date) : null,
              "birth_date" => $this->birth_date,
              "friends_count" => $this->friend_requests_count(),
              "followers" => $this->followers_count(),
              "followings" => $this->followings_count(),
              "chatroom_count" => 0,
              "visitors_count" => Util::number_format_short($this->user_views_count()),
              "pereferences" => count($this->user_pereferences) > 0 ? PereferenceResource::collection($this->user_pereferences) : [],
              "posts" =>  PostResource::collection(
                $posts->has('attachments')
                ->orWhere(function($q){
                    $q->whereNotNull('video');
                })
                ->where(function($q){
                    $q->where('user_id',$this->id);
                })
                ->withCount('likes')
                ->orderBy('id','desc')->get()
               ),
              "posts_count" => Reel::where('user_id',$this->id)->count(),
              "gifts" => [],
              "chat_id" => $chat_id,
              "is_friend" => $auth_user? $auth_user->is_friend_boolean($this->id):false,
              "is_follow" =>  $auth_user? $auth_user->is_follow_boolean($this->id):false,
              "is_following" =>  $auth_user ?$auth_user->is_following_boolean($this->id):false,

              "is_blocked" => $is_block,
              "has_friend_request" => $has_friend_request,
              "privileges" => $category_data,
              "badges" => $badges, 
              "phone"=>$this->phone,
              "email"=>$this->email,
              'profile'=>$this->profile_setting,
              'track'=>$this->track_setting,
              'comment'=>$this->comment_setting,
              'story'=>$this->story_setting, 

        ];
    }
}