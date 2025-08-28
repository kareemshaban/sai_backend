<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MicStatue extends Model
{
    use HasFactory;
    
    protected $table = "mic_status";
    
    protected $fillable = [
        'chat_room_id',
        'mic_id',
        'is_lock',
    ];

    
    public function chat_room()
    {
        return $this->belongsTo(ChatRoom::class);
    }
    
  
}