<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class RoomFiredUser extends Model
{
    use HasFactory;

    protected $table = "room_fired_users";
    
    protected $fillable = [
        'user_id',
        'chat_room_id',
        'type',
    ];

   public function user()
   {
       return $this->belongsTo(User::class);
   }
   
   public function chat_room()
   {
       return $this->belongsTo(ChatRoom::class);
   }

}