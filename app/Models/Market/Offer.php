<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'discount',
        'expired_at',
    ];

    public function product()
    {
        return $this->belongsTo(MarketProduct::class);
    }
}
