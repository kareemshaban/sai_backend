<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatRoomSetting extends Model
{
    use HasFactory;
    protected $table = "chatroom_settings";
    
    protected $fillable = [
        'chat_room_id',
        'request_mic',
        'admin_lock_mic',
        'admin_request_mic',
        'guest_join_room',
        'background_id',
    ];

   public function background()
   {
       return $this->belongsTo(Product::class,'background_id','id');
   }

}