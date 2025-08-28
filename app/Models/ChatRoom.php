<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ChatRoom extends Model
{
    use HasFactory;
    protected $table = "chatrooms";
    
    protected $translatable = [
        'room_name'
    ];

    protected $fillable = [
        'reference_id',
        'owner_id',
        'maxusers',
        'room_image',
        'room_name',
        'general_notification_content',
        'tag_id',
        'room_level_id',
        'membership_fee',
        'microphones_count',
        'online_users_count',
        'total_gold',
    ];
    
    public function roomLevel()
    {
        return $this->belongsTo(RoomLevel::class);
    }

    public function generateReferenceID() {
        $number = mt_rand(1000000000, 9999999999);
        return $number;
    }
    
    public function chatroom_setting()
    {
        return $this->hasOne(ChatRoomSetting::class);
    }
    
    public function chatroom_members()
    {
        return $this->hasMany(ChatRoomMember::class);
    }
    
    public function chatroom_admins()
    {
        return $this->hasMany(ChatRoomMember::class)->where('type','admin');
    }
    
    public function members()
    {
        return $this->hasMany(ChatRoomMember::class)->where('type','member');
    }
    
    public function chat_tag()
    {
        return $this->belongsTo(Tag::class,'tag_id','id');
    }
    
    public function owner()
    {
        return $this->belongsTo(User::class,'owner_id','id');
    }
    
    public function mic_list()
    {
        return $this->hasMany(RoomMic::class);
    }
    
    public function mic_list_members()
    {
        $room_mics = RoomMic::where('chat_room_id',$this->id)->pluck('user_id');
        return ChatRoomMember::whereIn('user_id',$room_mics)->get;
    }
    
    public function mic_statues(){
        
        return $this->hasMany(MicStatue::class,'chat_room_id','id');  
    }
    
    public function user_fiers()
    {
        return $this->hasMany(RoomFiredUser::class);
    }
    
    public function mute_users()
    {
        return $this->hasMany(MuteUser::class);
    }
    
    public function user_gifts()
    {
        return $this->hasMany(UserGift::class);
    }

    public function chat_room_lock()
    {
        return $this->hasOne(ChatRoomLock::class);
    }


    protected function roomImage(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value == null ? null : env('AWS_PATH').$value,
        );
    }

}
