<?php

namespace App\Models\Market;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuantityOutProduct extends Model
{
    use HasFactory;
    protected $fillable = [
        'market_id','product_id','product_option_id'
    ];

    public function product()
    {
        return $this->belongsto(MarketProduct::class,'product_id','id');
    }
    public function product_option()
    {
        return $this->belongsto(ProductOption::class,'product_option_id','id');
    }

    public function market()
    {
        return $this->hasOne(Market::class,'id','market_id');
    }
}
