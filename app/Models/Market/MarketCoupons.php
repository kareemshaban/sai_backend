<?php

namespace App\Models\Market;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketCoupons extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'percent',
        'market_id',
        'expired_at',
    ];

    public function maket()
    {
        return $this->belongsTo(Market::class);
    }
}
