<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MicRequest extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'requester_id',
        'is_accepted',
        'chat_room_id',
    ];
    
    public function requester()
    {
        return $this->belongsTo(User::class);
    }
    
    public function chat_room()
    {
        return $this->belongsTo(ChatRoom::class);
    }
    
  
}