<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRoomLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'chatroom_id',
        'room_level_id',
    ];

    public function chatroom()
    {
        return $this->belongsTo(ChatRoom::class);
    }

    public function roomlevel()
    {
        return $this->belongsTo(RoomLevel::class);
    }
}
