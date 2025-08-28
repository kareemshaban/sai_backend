<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class BalanceGamePlayer extends Model
{
    use HasFactory;

    protected $fillable = [
       'game_id',
       'user_id',
       'room_id',
       'game_round_id',
       'order_id'
    ];
    
  
}
