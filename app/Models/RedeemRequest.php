<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class RedeemRequest extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = "redeem_requests";

    public $casts = [
        "account_info" => 'json',
    ];

    protected $fillable = [
        'user_id',
        'redeem_value',
        'statue',
        'transfer_type',
        'account_info',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
