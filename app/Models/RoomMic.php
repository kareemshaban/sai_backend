<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomMic extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'chat_room_id',
        'mic_id',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function chatroom()
    {
        return $this->belongsTo(ChatRoom::class);
    }

}