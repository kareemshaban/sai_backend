<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGift extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'from_id',
        'to_id',
        'chat_room_id',
        'gift_id',
        'gift_count',
    ];
    
    public function gift()
    {
        return $this->belongsTo(Gift::class,'gift_id','id');
    }
    
    public function from_user()
    {
        return $this->belongsTo(User::class,'from_id','id');
    }
    
    public function to_user()
    {
         return $this->belongsTo(User::class,'to_id','id');
    }
    
    public function chatroom()
    {
        return $this->belongsTo(ChatRoom::class);
    }
}