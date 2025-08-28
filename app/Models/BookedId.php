<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookedId extends Model
{
    use HasFactory;
    protected $table = "booked_ids";

    protected $fillable = [
        'product_id',
        'user_id',
        'chat_room_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chatroom()
    {
        return $this->belongsTo(ChatRoom::class);
    }

}
