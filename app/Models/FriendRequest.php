<?php

namespace App\Models;
use App\Observers\FollowingObserver;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FriendRequest extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'sender_id',
        'reciever_id',
        'is_accepted',
    ];
    
    public function sender()
    {
        return $this->belongsTo(User::class,'sender_id','id');
    }
    
    public function reciever()
    {
        return $this->belongsTo(User::class,'reciever_id','id');
    }

    public static function boot(){
        parent::boot();
        FriendRequest::observe(FollowingObserver::class);
    }
    
}
