<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable , HasRoles, HasTranslations;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $translatable = [
        'name'
    ];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'active',
        'type',
        'reference_id',
        'profile_level',
        'gold_value',
        'profile_img',
        'profile_cover',
        'profile_description',
        'gender',
        'birth_date',
        'country_id',
        'app_lang',
        'fcm_token',
        'fb_id',
        'room_exist_id',
        'online_statue',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    public function view()
    {
        return $this->hasMany(UserView::class);
    }
    
    public function user_views()
    {
        return UserView::where('profile_id',$this->id)->orderBy('created_at','desc')->paginate(20)->withQueryString();
    }
    
    public function user_views_count()
    {
      return UserView::where('profile_id',$this->id)->count();  
    }
    
    public function country()
    {
        return $this->belongsTo(Country::class,'country_id','id');
    }
    
    public function age()
    {
        return Carbon::parse($this->birth_date)->age;
    }
    
    public function profile_level()
    {
        return ProfileLevel::where('user_id',$this->id)->first();
    }
    
    public function profile_level_value()
    {
        $profile_level = $this->profile_level();
    
        $level_val = 1;
        $point_count = $profile_level->point_count != null ? $profile_level->point_count : 0;
        $levels = [1,2,3,4,5,6,7,8,9,10];
        
        
        //1000 to 10000
        
        if($point_count >= 10000)
        {
           $level_val = 10; 
        }
        else if($point_count <= 1000 )
        {
            $level_val = 1; 
        }
        else{
            $num = $point_count / 1000;
            $level_val = (int) round($num, 1);
        }
        
        return $level_val;
        
    }
    
    public function user_view_profile($visitor_id)
    {
        $old_view = UserView::where('profile_id',$this->id)
                              ->where('user_id',$visitor_id)
                              ->first();
                              
        if($old_view == null){
            
          $view = UserView::create([
            'user_id'  => $visitor_id,
            'profile_id' => $this->id
          ]); 
          
        }
    }
    
    public function user_pereferences()
    {
        return $this->hasMany(UserPereference::class);
    }
    
    public function blocked_users()
    {
        return BlockedUser::where('user_id',$this->id)->get();
    }
    
    public function friend_requests()
    {
        return FriendRequest::where('reciever_id',$this->id)->where('is_accepted',0)->paginate(10);
    }

public function is_friend($id)
{
    return FriendRequest::where(function ($query) use ($id) {
        $query->where('sender_id', $this->id)
              ->where('reciever_id', $id);
    })->where('is_accepted', 1)->exists() ? 1 : 0;
}
    public function is_follow($id)
    {
       if(FriendRequest::where('reciever_id',$this->id)->where('sender_id',$id)->first()) return 1;

        else return 0;
    }

     public function is_following($id)
    {
       if(FriendRequest::where('sender_id',$this->id)->where('reciever_id',$id)->first()) return 1;

        else return 0;
    }


    public function is_friend_boolean($id)
{
    return FriendRequest::where(function ($query) use ($id) {
        $query->where('sender_id', $this->id)
              ->where('reciever_id', $id);
    })->where('is_accepted', 1)->exists() ;
}
    public function is_follow_boolean($id)
    {
       if(FriendRequest::where('reciever_id',$this->id)->where('sender_id',$id)->first()) return true;

        else return false;
    }

     public function is_following_boolean($id)
    {
       if(FriendRequest::where('sender_id',$this->id)->where('reciever_id',$id)->first()) return true;

        else return false;
    }
    
    
    public function friends_list(){
        
       return FriendRequest::where('reciever_id',$this->id)->where('is_accepted',1)->paginate(10); 
    }
    
    public function chat_owner()
    {
       return ChatRoom::where('owner_id',$this->id)->withCount('chatroom_members')->first();
    }
    
    public function chat_members()
    {
        return  ChatRoomMember::with('chatroom')->where('type','member')->where('user_id',$this->id)->get();
    }
    
    public function chat_guests()
    {
          return  ChatRoomMember::with('chatroom')->where('type','guest')->where('user_id',$this->id)->get(); 
    }
    
    public function friend_requests_count()
{
    $id = $this->id;

    return FriendRequest::where(function ($query) use ($id) {
        $query->where('sender_id', $id);
    })
    ->where('is_accepted', 1)
    ->count();
}

    
    public function posts()
    {
       return $this->hasMany(Post::class,'user_id','id'); 
    }

    public function followers_count()
    {
        return FriendRequest::where('reciever_id','=',$this->id)->count();
    }

    public function followings_count()
    {
        return FriendRequest::where('sender_id','=',$this->id)->count();
    }
    
    public function user_gifts()
    {
        return $this->hasMany(UserGift::class,'to_id','id')->paginate(20);
    }
    
    public function user_products()
    {
        return $this->hasMany(UserProduct::class);
    }


    protected function profileImg(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }


    protected function profileCover(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }


    public function addChargeGolds($gold_value)
    {
        UserRechargeGold::create([
            'user_id' => $this->id,
            'gold_value' => $gold_value
        ]);
    }

    public function premium_category_user()
    {
        return $this->hasOne(PremiumCategoryUser::class,'user_id','id')->where('is_expired',0);
    }

    public function mentionedUsersInReel($reelId)
{
    return $this->hasManyThrough(
        User::class,    
        ReelMention::class, 
        'from_id',       
        'id',           
        'id',            
        'to_id'
    )->where('reel_mentions.reel_id', $reelId);
}

    
}
