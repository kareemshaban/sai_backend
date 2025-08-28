<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    
    protected $table = "messages";
    
    protected $fillable = [
        'chat_id',
        'from_id',
        'to_id',
        'type',
        'statue',
        'message',
    ];

    public function chat()
    {
       return $this->belongsTo(Chat::class,'chat_id','id');
    }
    
}