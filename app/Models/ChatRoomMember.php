<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoomMember extends Model
{
    use HasFactory;
    protected $table = "chatroom_members";
 

    protected $fillable = [
        'user_id',
        'chat_room_id',
        'type',
        'is_blocked'
    ];

    public function chatroom()
    {
        return $this->belongsTo(ChatRoom::class,'chat_room_id','id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id'); 
    }
}
