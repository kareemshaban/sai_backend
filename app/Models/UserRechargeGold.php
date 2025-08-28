<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRechargeGold extends Model
{
    use HasFactory;
    
    protected $table = "user_recharge_golds";
    
    protected $fillable = [
        'user_id',
        'gold_value',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
