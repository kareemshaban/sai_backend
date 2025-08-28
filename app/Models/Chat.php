<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Chat extends Model
{
    use HasFactory;
    
    protected $table = "chats";
    
    protected $fillable = [
        'from_id',
        'to_id',
        'deleted_from_sender',
        'deleted_from_reciever',
    ];
    
    
    public function from_user()
    {
       return $this->belongsTo(User::class,'from_id','id');
    }
    
    public function to_user()
    {
        return $this->belongsTo(User::class,'to_id','id'); 
    }
    
    public function las_messages()
    {
       return $this->hasMany(Message::class);
    }
  
    public function messages()
    {
       return $this->hasMany(Message::class)->where('statue','sent')->where('from_id','<>',Auth::user()->id)->where('to_id','=',Auth::user()->id);
    }
    
    public function messages_counter()
    {
      return $this->hasMany(Message::class)->where('statue','sent')->where('from_id','=',Auth::user()->id)->where('to_id','<>',Auth::user()->id);
    }
    
    public function sent_messages()
    {
         return $this->hasMany(Message::class)->where('statue','sent');  
    }
    
}