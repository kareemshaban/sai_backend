<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ChatRoomLock extends Model
{
    use HasFactory;

    protected $fillable = [
       'chat_room_id',
       'lock_numbers',
    ];
    
    public function chatroom()
    {
        return $this->belongsTo(chatroom::class);
    }
  
}
