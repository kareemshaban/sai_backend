<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class RoomGame extends Model
{
    use HasFactory;

    protected $table = "room_games";
    
    protected $fillable = [
        'room_id',
        'game_id',
       
    ];
   
   public function chat_room()
   {
       return $this->belongsTo(ChatRoom::class);
   }

}