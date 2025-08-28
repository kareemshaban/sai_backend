<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGold extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'gold_count',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
